<?php declare(strict_types=1);

use app\modules\sections\Section;
use app\modules\sections\SectionAttribute;
use app\modules\sections\SectionTypes;
use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;
use yii2\extensions\filepond\FilePond;

/** @var yii\web\View $this */
/** @var Section $model */
/** @var bool $isCreate */

$type = SectionTypes::get((int) $model->type);
?>

<div class="page-form">
    <?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]); ?>

    <div class="mb-3">
        <span class="form-label d-block"><?= Html::encode(Yii::t('app', 'Type')) ?></span>
        <div class="form-control-plaintext"><?= Html::encode($type === null ? '' : Yii::t('app', $type->label)) ?></div>
    </div>
    <?php if ($isCreate): ?>
        <?= $form->field($model, 'type')->hiddenInput()->label(false) ?>
    <?php endif; ?>

    <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>

    <?php if ($type === null || !$type->hides('content')): ?>
        <?= $form->field($model, 'content')->textarea(['rows' => 12]) ?>
    <?php endif; ?>

    <?= $form->field($model, 'slug')->textInput(['maxlength' => true]) ?>

    <?php if ($type !== null): ?>
        <?php foreach ($type->attributes as $attribute): ?>
            <?php
            if (!$attribute->isVisible($model->attributeValues)) {
                continue;
            }

            $fieldName = "attributeValues[$attribute->handle]";
            $errorSource = static fn (): string => $model->getFirstError($fieldName) ?? '';
            $attributeLabel = Yii::t('app', $attribute->label);
            ?>

            <?php if ($attribute->kind === SectionAttribute::KIND_IMAGE): ?>
                <?php $current = $model->textAttribute($attribute->handle); ?>
                <?php if ($current !== ''): ?>
                    <div class="mb-3">
                        <div class="text-body-secondary small mb-1"><?= Html::encode(Yii::t('app', 'Current image')) ?></div>
                        <?= Html::img($current, [
                            'alt' => $attributeLabel,
                            'class' => 'border rounded',
                            'style' => 'max-width:240px;max-height:132px;object-fit:cover',
                        ]) ?>
                    </div>
                <?php endif; ?>
                <?= $form->field($model, 'imageUpload')
                    ->label($attributeLabel)
                    ->widget(FilePond::class, [
                        'acceptedFileTypes' => ['image/jpeg', 'image/png', 'image/webp'],
                        'maxFileSize' => '2MB',
                    ]) ?>
            <?php elseif ($attribute->kind === SectionAttribute::KIND_IMAGES): ?>
                <?php $currentImages = $model->listAttribute($attribute->handle); ?>
                <?php if ($currentImages !== []): ?>
                    <div class="mb-3 d-flex gap-2 flex-wrap">
                        <?php foreach ($currentImages as $current): ?>
                            <?= Html::img($current, [
                                'alt' => $attributeLabel,
                                'class' => 'border rounded',
                                'style' => 'max-width:160px;max-height:96px;object-fit:cover',
                            ]) ?>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                <?= $form->field($model, 'imagesUpload')
                    ->label($attributeLabel)
                    ->widget(FilePond::class, [
                        'acceptedFileTypes' => ['image/jpeg', 'image/png', 'image/webp'],
                        'maxFileSize' => '2MB',
                        'multiple' => true,
                    ]) ?>
            <?php else: ?>
                <?= $form->field($model, $fieldName)
                    ->label($attributeLabel)
                    ->textInput()
                    ->error(['errorSource' => $errorSource]) ?>
            <?php endif; ?>
        <?php endforeach; ?>
    <?php endif; ?>

    <div class="mt-3">
        <?= Html::submitButton(Yii::t('app', 'Save'), ['class' => 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>
