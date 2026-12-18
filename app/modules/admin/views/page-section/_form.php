<?php declare(strict_types=1);

use app\modules\media\MediaPicker;
use app\modules\sections\Section;
use app\modules\sections\SectionAttribute;
use app\modules\sections\SectionTypes;
use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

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
            $pickerName = Html::getInputName($model, $fieldName);
            $errorSource = static fn (): string => $model->getFirstError($fieldName) ?? '';
            $attributeLabel = Yii::t('app', $attribute->label);
            ?>

            <?php if ($attribute->kind === SectionAttribute::KIND_IMAGE): ?>
                <?php $current = $model->textAttribute($attribute->handle); ?>
                <?= $form->field($model, 'imageUpload')
                    ->label(false)
                    ->widget(MediaPicker::class, [
                        'label' => $attributeLabel,
                        'selectionName' => $pickerName,
                        'selection' => $current === '' ? [] : [$current],
                        'multiple' => false,
                        'acceptedFileTypes' => ['image/jpeg', 'image/png', 'image/webp', 'image/gif'],
                        'maxFileSize' => '2MB',
                        'crop' => true,
                        'cropInputName' => Html::getInputName($model, 'imageUploadCrop'),
                    ]) ?>
            <?php elseif ($attribute->kind === SectionAttribute::KIND_IMAGES): ?>
                <?= $form->field($model, 'imagesUpload')
                    ->label(false)
                    ->widget(MediaPicker::class, [
                        'label' => $attributeLabel,
                        'selectionName' => $pickerName,
                        'selection' => $model->listAttribute($attribute->handle),
                        'multiple' => true,
                        'acceptedFileTypes' => ['image/jpeg', 'image/png', 'image/webp', 'image/gif'],
                        'maxFileSize' => '2MB',
                        'crop' => true,
                        'cropInputName' => Html::getInputName($model, 'imagesUploadCrop'),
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
