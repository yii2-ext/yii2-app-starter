<?php declare(strict_types=1);

use yii\helpers\Html;
use yii\bootstrap5\ActiveForm;
use yii\web\JsExpression;
use yii2\extensions\filepond\FilePond;
use yii2\extensions\timepicker\TimePicker;


/** @var yii\web\View $this */
/** @var app\models\db\Guestbook $model */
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
        'options' => ['placeholder' => 'ЧЧ:ММ (08:00–18:00)'],
        'addon' => '<i class="bi bi-clock" aria-hidden="true"></i>',
        'pluginOptions' => [
            'showSeconds' => false,
            'showMeridian' => false,
            'upArrowStyle' => 'bi bi-chevron-up',
            'downArrowStyle' => 'bi bi-chevron-down',
        ],
        // The plugin has no time range option, so times outside the working hours snap back to the closest bound.
        'pluginEvents' => [
            'changeTime.timepicker' => new JsExpression(<<<'JS'
                function (event) {
                    var time = event.time;
                    if (!time || typeof time.hours !== 'number') {
                        return;
                    }
                    if (time.hours < 8) {
                        jQuery(this).timepicker('setTime', '08:00:00');
                    } else if (time.hours > 18 || (time.hours === 18 && time.minutes > 0)) {
                        jQuery(this).timepicker('setTime', '18:00:00');
                    }
                }
                JS),
        ],
    ]) ?>

    <?= $form->field($model, 'fileUpload')->widget(FilePond::class, [
        'maxFiles' => 1,
        'maxFileSize' => '5MiB',
    ]) ?>

    <div class="form-group">
        <?= Html::submitButton('Отправить', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
