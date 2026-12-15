<?php

/** @var yii\web\View $this */

use yii\bootstrap5\Html;

$this->title = Yii::t('app', 'Application accepted');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="user-signup-sent">
    <h1><?= Html::encode($this->title) ?></h1>

    <div class="alert alert-info" role="alert">
        <?= Yii::t('app', 'We have sent a confirmation link to the address. Follow it to activate the account.') ?>
    </div>

    <p>
        <?= Yii::t('app', 'If the letter does not arrive, check the spam folder.') ?>
    </p>

    <p>
        <?= Html::a(Yii::t('app', 'Back to login'), ['/user/default/login']) ?>
    </p>
</div>
