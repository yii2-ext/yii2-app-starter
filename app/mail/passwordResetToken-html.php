<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\modules\user\models\User $user */
/** @var string $token */

$link = Yii::$app->urlManager->createAbsoluteUrl(['/user/password-reset/reset', 'token' => $token]);
?>
<div class="password-reset">
    <p><?= Html::encode(Yii::t('app', 'Hello, {username}!', ['username' => $user->username])) ?></p>

    <p><?= Html::encode(Yii::t('app', 'Follow the link below to choose a new password:')) ?></p>

    <p><?= Html::a(Html::encode($link), $link) ?></p>

    <p><?= Html::encode(Yii::t('app', 'If you did not ask for a password reset, ignore this letter.')) ?></p>
</div>
