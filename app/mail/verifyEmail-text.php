<?php

/** @var yii\web\View $this */
/** @var app\modules\user\models\User $user */
/** @var string $token */

$link = Yii::$app->urlManager->createAbsoluteUrl(['/user/signup/confirm', 'token' => $token]);
?>
<?= Yii::t('app', 'Hello, {username}!', ['username' => $user->username]) ?>

<?= Yii::t('app', 'Follow the link below to confirm the email address and activate the account:') ?>

<?= $link ?>

<?= Yii::t('app', 'If you did not sign up, ignore this letter.') ?>
