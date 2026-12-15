<?php

/** @var yii\web\View $this */
/** @var app\modules\user\models\User $user */
/** @var string $token */

$link = Yii::$app->urlManager->createAbsoluteUrl(['/user/password-reset/reset', 'token' => $token]);
?>
<?= Yii::t('app', 'Hello, {username}!', ['username' => $user->username]) ?>

<?= Yii::t('app', 'Follow the link below to choose a new password:') ?>

<?= $link ?>

<?= Yii::t('app', 'If you did not ask for a password reset, ignore this letter.') ?>
