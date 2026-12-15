<?php

/** @var yii\web\View $this */

/** @var \app\modules\user\models\PasswordResetForm $model */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

$this->title = Yii::t('app', 'New password');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="user-password-reset">
    <h1><?= Html::encode($this->title) ?></h1>

    <p><?= Yii::t('app', 'Choose a new password for the account.') ?></p>

    <div class="row">
        <div class="col-lg-5">

            <?php $form = ActiveForm::begin([
                'id' => 'password-reset-form',
            ]); ?>

            <?php if ($model->hasErrors()) : ?>
                <div class="alert alert-danger" role="alert" tabindex="-1" autofocus>
                    <?= Html::ul($model->getErrorSummary(false), ['class' => 'mb-0']) ?>
                </div>
            <?php endif; ?>

            <?= $form->field($model, 'password')->passwordInput([
                'autocomplete' => 'new-password',
                'autofocus' => !$model->hasErrors(),
            ]) ?>

            <?= $form->field($model, 'passwordConfirm')->passwordInput([
                'autocomplete' => 'new-password',
            ]) ?>

            <div class="form-group">
                <?= Html::submitButton(Yii::t('app', 'Save the password'), ['class' => 'btn btn-primary']) ?>
            </div>

            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>
