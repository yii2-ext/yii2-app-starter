<?php

/** @var yii\web\View $this */

/** @var \app\modules\user\models\SignupForm $model */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

$this->title = Yii::t('app', 'Signup');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="user-signup">
    <h1><?= Html::encode($this->title) ?></h1>

    <p><?= Yii::t('app', 'Fill out the following fields to sign up:') ?></p>

    <div class="row">
        <div class="col-lg-5">

            <?php $form = ActiveForm::begin([
                'id' => 'signup-form',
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

            <?= $form->field($model, 'email')->input('email', [
                'autocomplete' => 'email',
            ]) ?>

            <?= $form->field($model, 'password')->passwordInput([
                'autocomplete' => 'new-password',
            ]) ?>

            <?= $form->field($model, 'passwordConfirm')->passwordInput([
                'autocomplete' => 'new-password',
            ]) ?>

            <div class="form-group">
                <?= Html::submitButton(Yii::t('app', 'Signup'), ['class' => 'btn btn-primary']) ?>
            </div>

            <?php ActiveForm::end(); ?>

            <p class="mt-3">
                <?= Html::a(Yii::t('app', 'Already have an account? Log in'), ['/user/default/login']) ?>
            </p>
        </div>
    </div>
</div>
