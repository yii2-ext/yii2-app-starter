<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\modules\user\models\User $user */
/** @var string $token */

$link = Yii::$app->urlManager->createAbsoluteUrl(['/user/signup/confirm', 'token' => $token]);
?>
<div class="verify-email">
    <p><?= Html::encode(Yii::t('app', 'Hello, {username}!', ['username' => $user->username])) ?></p>

    <p><?= Html::encode(Yii::t('app', 'Follow the link below to confirm the email address and activate the account:')) ?></p>

    <p><?= Html::a(Html::encode($link), $link) ?></p>

    <p><?= Html::encode(Yii::t('app', 'If you did not sign up, ignore this letter.')) ?></p>
</div>
