<?php

/** @var yii\web\View $this */

/** @var \app\modules\user\models\PasswordResetRequestForm $model */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

$this->title = Yii::t('app', 'Password reset');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="user-password-reset-request">
    <h1><?= Html::encode($this->title) ?></h1>

    <p><?= Yii::t('app', 'Enter the email address of the account and we will send a password reset link.') ?></p>

    <div class="row">
        <div class="col-lg-5">

            <?php $form = ActiveForm::begin([
                'id' => 'password-reset-request-form',
            ]); ?>

            <?= $form->field($model, 'email')->input('email', [
                'autocomplete' => 'email',
                'autofocus' => true,
            ]) ?>

            <div class="form-group">
                <?= Html::submitButton(Yii::t('app', 'Send the link'), ['class' => 'btn btn-primary']) ?>
            </div>

            <?php ActiveForm::end(); ?>

            <p class="mt-3">
                <?= Html::a(Yii::t('app', 'Back to login'), ['/user/default/login']) ?>
            </p>
        </div>
    </div>
</div>
