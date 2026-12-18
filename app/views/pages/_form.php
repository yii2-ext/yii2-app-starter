<?php declare(strict_types=1);

use app\modules\media\MediaPicker;
use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

/** @var yii\web\View $this */
/** @var app\modules\admin\models\Page $model */

$this->registerJsFile('https://cdn.ckeditor.com/ckeditor5/41.1.0/classic/ckeditor.js');
$this->registerJs(
    <<<'JS'
ClassicEditor
    .create(document.querySelector('#pages-content'))
    .catch((error) => {
        console.error(error);
    });
JS,
    yii\web\View::POS_READY,
);
?>

<div class="pages-form">
    <?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]); ?>

    <div class="row">
        <div class="col-md-8">
            <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>

            <?= $form->field($model, 'url')->textInput(['maxlength' => true]) ?>

            <?= $form->field($model, 'content')->textarea(['rows' => 15]) ?>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-primary text-white"><?= Html::encode(Yii::t('app', 'SEO')) ?></div>
                <div class="card-body">
                    <?= $form->field($model, 'meta_title')->textInput(['maxlength' => true])
                        ->hint(Yii::t('app', 'Title for search engines (50-60 characters)')) ?>

                    <?= $form->field($model, 'meta_description')->textarea(['rows' => 3])
                        ->hint(Yii::t('app', 'Page description for search engines (150-160 characters)')) ?>

                    <?= $form->field($model, 'meta_keywords')->textInput(['maxlength' => true])
                        ->hint(Yii::t('app', 'Comma-separated keywords')) ?>

                    <hr>

                    <h5><?= Html::encode(Yii::t('app', 'Social Media (OpenGraph)')) ?></h5>

                    <?= $form->field($model, 'og_title')->textInput(['maxlength' => true])
                        ->hint(Yii::t('app', 'Title for social networks')) ?>

                    <?= $form->field($model, 'og_description')->textarea(['rows' => 3])
                        ->hint(Yii::t('app', 'Description for social networks')) ?>

                    <?= $form->field($model, 'ogImageUpload')
                        ->label(false)
                        ->widget(MediaPicker::class, [
                            'label' => Yii::t('app', 'Social media image (OpenGraph)'),
                            'selectionName' => Html::getInputName($model, 'og_image'),
                            'selection' => is_string($model->og_image) ? [$model->og_image] : [],
                            'multiple' => false,
                            'acceptedFileTypes' => ['image/jpeg', 'image/png', 'image/webp', 'image/gif'],
                            'maxFileSize' => '2MB',
                            'crop' => true,
                            'cropAspectRatio' => '1.91:1',
                            'cropper' => ['aspectRatios' => ['1.91:1', '1:1', '16:9']],
                            'cropInputName' => Html::getInputName($model, 'ogImageCrop'),
                        ]) ?>
                </div>
            </div>
        </div>
    </div>

    <div class="form-group mt-3">
        <?= Html::submitButton(Yii::t('app', 'Save'), ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>