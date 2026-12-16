<?php declare(strict_types=1);

use app\modules\admin\models\Page;
use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;
use yii2\extensions\filepond\FilePond;

/** @var yii\web\View $this */
/** @var Page $model */
/** @var yii\widgets\ActiveForm $form */

$ogImage = $model->og_image !== null && $model->og_image !== '' ? $model->og_image : null;
?>

<div class="page-form">
    <?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]); ?>

    <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>
    <?= $form->field($model, 'url')->textInput(['maxlength' => true, 'placeholder' => 'оставьте пустым для авто из заголовка']) ?>
    <?= $form->field($model, 'content')->textarea(['rows' => 12]) ?>

    <button class="btn btn-link px-0" type="button" data-bs-toggle="collapse" data-bs-target="#page-seo"
            aria-expanded="false" aria-controls="page-seo">
        <?= Html::tag('i', '', ['class' => 'bi bi-sliders2 me-1']) ?>Meta / OG поля
    </button>
    <div class="collapse" id="page-seo">
        <div class="card card-body mb-3">
            <?= $form->field($model, 'meta_title')->textInput(['maxlength' => 200]) ?>
            <?= $form->field($model, 'meta_description')->textInput(['maxlength' => 200]) ?>
            <?= $form->field($model, 'meta_keywords')->textInput(['maxlength' => 255]) ?>
            <?= $form->field($model, 'og_title')->textInput(['maxlength' => 200]) ?>
            <?= $form->field($model, 'og_description')->textInput(['maxlength' => 200]) ?>
            <?php if ($ogImage !== null): ?>
                <div class="mb-3">
                    <div class="text-body-secondary small mb-1">Текущее изображение</div>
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

    <div class="mt-3">
        <?= Html::submitButton('Сохранить', ['class' => 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>