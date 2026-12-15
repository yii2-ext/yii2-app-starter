<?php

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */

/** @var \app\modules\user\models\LoginForm $model */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

$this->title = Yii::t('app', 'Login');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="site-login">
    <h1><?= Html::encode($this->title) ?></h1>

    <p><?= Yii::t('app', 'Please fill out the following fields to login:') ?></p>

    <div class="row">
        <div class="col-lg-5">

            <?php $form = ActiveForm::begin([
                'id' => 'login-form',
                'fieldConfig' => [
                    'template' => "{label}\n{input}\n{error}",
                    'labelOptions' => ['class' => 'col-lg-1 col-form-label mr-lg-3'],
                    'inputOptions' => ['class' => 'col-lg-3 form-control'],
                    'errorOptions' => ['class' => 'col-lg-7 invalid-feedback'],
                ],
            ]); ?>

            <?php if ($model->hasErrors()) : ?>
                <div class="alert alert-danger" role="alert" tabindex="-1" autofocus>
                    <?= Html::ul($model->getErrorSummary(false), ['class' => 'mb-0']) ?>
                </div>
            <?php endif; ?>

            <?= $form->field($model, 'username')->textInput([
                'autocomplete' => 'username',
                'autofocus' => !$model->hasErrors(),
            ]) ?>

            <?= $form->field($model, 'password')->passwordInput(['autocomplete' => 'current-password']) ?>

            <?= $form->field($model, 'rememberMe')->checkbox([
                'label' => Yii::t('app', 'Remember Me'),
            ], true) ?>

            <div class="form-group">
                <div>
                    <?= Html::submitButton(Yii::t('app', 'Login'), ['class' => 'btn btn-primary', 'name' => 'login-button']) ?>
                </div>
            </div>

            <?php ActiveForm::end(); ?>

            <?php $userModule = Yii::$app->getModule('user'); ?>
            <?php $registrationEnabled = $userModule instanceof \app\modules\user\Module && $userModule->enableRegistration; ?>

            <div class="mt-3">
                <?= Html::a(Yii::t('app', 'Forgot your password?'), ['/user/password-reset/request']) ?>
                <?php if ($registrationEnabled) : ?>
                    <br>
                    <?= Html::a(Yii::t('app', 'Signup'), ['/user/signup/index']) ?>
                <?php endif; ?>
            </div>

        </div>
    </div>
</div>