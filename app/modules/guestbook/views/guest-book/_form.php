<?php declare(strict_types=1);

use yii\helpers\Html;
use yii\bootstrap5\ActiveForm;
use yii2\extensions\filepond\FilePond;
use yii2\extensions\timepicker\TimePicker;


/** @var yii\web\View $this */
/** @var app\modules\guestbook\models\Guestbook $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="guestbook-form">

    <?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]); ?>

    <?= $form->field(
        $model,
        'name',
        ['enableClientValidation' => false]
    )
        ->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'email')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'message')->textarea([
        'rows' => 6,


    ]) ?>

    <?= $form->field($model, 'time')->widget(TimePicker::class, [
        'options' => ['placeholder' => Yii::t('app', 'HH:MM (08:00–18:00)')],
        'addon' => '<i class="bi bi-clock" aria-hidden="true"></i>',
        'pluginOptions' => [
            'showSeconds' => false,
            'showMeridian' => false,
            // Inclusive working-hours limits; the model regex stays the server-side guard.
            'minTime' => '08:00',
            'maxTime' => '18:00',
            'upArrowStyle' => 'bi bi-chevron-up',
            'downArrowStyle' => 'bi bi-chevron-down',
        ],
    ]) ?>

    <?= $form->field($model, 'fileUpload')->widget(FilePond::class, [
        'maxFiles' => 1,
        'maxFileSize' => '5MiB',
    ]) ?>

    <div class="form-group">
        <?= Html::submitButton(Yii::t('app', 'Send'), ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
