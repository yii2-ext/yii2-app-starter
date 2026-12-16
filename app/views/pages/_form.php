<?php declare(strict_types=1);

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;
use yii2\extensions\filepond\FilePond;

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

$ogImage = $model->og_image !== null && $model->og_image !== '' ? $model->og_image : null;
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

                    <?php if ($ogImage !== null): ?>
                        <div class="mb-3">
                            <div class="text-body-secondary small mb-1"><?= Html::encode(Yii::t('app', 'Current image')) ?></div>
                            <?= Html::img($ogImage, [
                                'alt' => basename((string) $ogImage),
                                'class' => 'border rounded',
                                'style' => 'max-width:240px;max-height:132px;object-fit:cover',
                            ]) ?>
                        </div>
                    <?php endif; ?>
                    <?= $form->field($model, 'ogImageUpload')->widget(FilePond::class, [
                        'acceptedFileTypes' => ['image/jpeg', 'image/png', 'image/webp'],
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