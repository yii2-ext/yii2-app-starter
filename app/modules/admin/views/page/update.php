<?php declare(strict_types=1);

use yii\bootstrap5\Html;

/** @var yii\web\View $this */
/** @var app\modules\admin\models\Page $model */

$this->title = 'Правка страницы';
$this->params['breadcrumbs'][] = ['label' => 'Админка', 'url' => ['/admin']];
$this->params['breadcrumbs'][] = ['label' => 'Страницы', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="admin-page-head">
    <div>
        <div class="admin-kicker">Управление · Контент</div>
        <h1 class="admin-title">Правка страницы</h1>
    </div>
    <div><?= Html::a('К списку', ['index'], ['class' => 'btn btn-outline-secondary']) ?></div>
</div>

<div class="card">
    <div class="card-body">
        <?= $this->render('_form', ['model' => $model]) ?>
    </div>
</div>