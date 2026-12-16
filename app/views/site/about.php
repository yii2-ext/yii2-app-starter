<?php

/** @var yii\web\View $this */

use yii\helpers\Html;

$this->title = Yii::t('app', 'About the site');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="site-about">
    <h1><?= Html::encode($this->title) ?></h1>

    <p class="md-5">
       
        В целях реализации Федерального закона от 02.05.2006 № 59-ФЗ «О
порядке рассмотрения обращений граждан Российской Федерации» и
согласно разделу 11 приказа №01-03/1222 от 15.08.2023 'Об утверждении
Инструкции по работе с обращениями граждан в КФУ 
    </p>
 

    <div class="jumbotron text-center bg-transparent mt-5 mb-5">
        <h1 class="display-4"><?= Html::encode($this->title) ?></h1>

        <p class="lead">Пример приложения на Yii2.</p>
        <p class="lead">Гостевая книга(CRUD) - для отправки сообщений в приемную организации.</p>

        <hr />
        <p><a class="btn btn-primary" href="https://github.com/yii2-ext/yii2-app-starter">Repo Github</a> 
         <a class="btn btn-secondary" href="https://sg43.ru"><?= Html::encode(Yii::t('app', 'Developer')) ?></a></p>
    </div>
</div>
