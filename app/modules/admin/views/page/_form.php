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

    <ul class="nav nav-pills mb-3 gap-3" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="page-tab-main" type="button" role="tab"
                    data-bs-toggle="pill" data-bs-target="#page-pane-main"
                    aria-controls="page-pane-main" aria-selected="true">
                <?= Html::tag('i', '', ['class' => 'bi bi-file-earmark-text me-1']) ?><?= Html::encode(Yii::t('app', 'Basic fields')) ?>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="page-tab-seo" type="button" role="tab"
                    data-bs-toggle="pill" data-bs-target="#page-pane-seo"
                    aria-controls="page-pane-seo" aria-selected="false">
                <?= Html::tag('i', '', ['class' => 'bi bi-sliders2 me-1']) ?><?= Html::encode(Yii::t('app', 'Meta / OG fields')) ?>
            </button>
        </li>
        <?php if (!$model->isNewRecord): ?>
            <li class="nav-item">
                <?= Html::a(
                    Html::tag('i', '', ['class' => 'bi bi-card-list me-1']) . Html::encode(Yii::t('app', 'Sections')),
                    ['page-section/index', 'page_id' => $model->id],
                    ['class' => 'nav-link'],
                ) ?>
            </li>
        <?php endif; ?>
    </ul>

    <div class="tab-content">
        <div class="tab-pane fade show active" id="page-pane-main" role="tabpanel" aria-labelledby="page-tab-main">
            <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>
            <?= $form->field($model, 'url')->textInput(['maxlength' => true, 'placeholder' => Yii::t('app', 'Leave empty to auto-generate from the title')]) ?>
            <?= $form->field($model, 'content')->textarea(['rows' => 12]) ?>
        </div>
        <div class="tab-pane fade" id="page-pane-seo" role="tabpanel" aria-labelledby="page-tab-seo">
            <?= $form->field($model, 'meta_title')->textInput(['maxlength' => 200]) ?>
            <?= $form->field($model, 'meta_description')->textInput(['maxlength' => 200]) ?>
            <?= $form->field($model, 'meta_keywords')->textInput(['maxlength' => 255]) ?>
            <?= $form->field($model, 'og_title')->textInput(['maxlength' => 200]) ?>
            <?= $form->field($model, 'og_description')->textInput(['maxlength' => 200]) ?>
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

    <div class="mt-3">
        <?= Html::submitButton(Yii::t('app', 'Save'), ['class' => 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>