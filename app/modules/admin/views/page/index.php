<?php declare(strict_types=1);

use yii\bootstrap5\Html;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\grid\SerialColumn;

/** @var yii\web\View $this */
/** @var ZakharovAndrew\pages\models\PagesSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Страницы';
$this->params['breadcrumbs'][] = ['label' => 'Админка', 'url' => ['/admin']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="admin-page-head">
    <div>
        <div class="admin-kicker">Управление · Контент</div>
        <h1 class="admin-title">Страницы</h1>
        <p class="admin-lead">Страницы сайта в том виде, в котором их видит посетитель.</p>
    </div>
    <div><?= Html::a('<i class="bi bi-plus-lg me-1"></i>Добавить', ['create'], ['class' => 'btn btn-primary']) ?></div>
</div>

<div class="card">
    <div class="card-body">
        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'filterModel' => $searchModel,
            'tableOptions' => ['class' => 'table align-middle'],
            'columns' => [
                ['class' => SerialColumn::class, 'header' => '№'],
                'title',
                'url',
                'create_at:datetime',
                [
                    'class' => ActionColumn::class,
                    'template' => '{view} {update} {delete}',
                    'buttons' => [
                        'view' => function ($url, $model) {
                            return Html::a(
                                Html::tag('i', '', ['class' => 'bi bi-eye']),
                                ['/pages/default/view', 'url' => $model->url],
                                ['class' => 'btn btn-sm btn-outline-secondary', 'title' => 'Открыть на сайте']
                            );
                        },
                        'update' => function ($url, $model) {
                            return Html::a(
                                Html::tag('i', '', ['class' => 'bi bi-pencil']),
                                ['/admin/page/update', 'id' => $model->id],
                                ['class' => 'btn btn-sm btn-outline-secondary', 'title' => 'Изменить']
                            );
                        },
                        'delete' => function ($url, $model) {
                            return Html::a(
                                Html::tag('i', '', ['class' => 'bi bi-trash']),
                                ['/admin/page/delete', 'id' => $model->id],
                                [
                                    'class' => 'btn btn-sm btn-outline-danger',
                                    'title' => 'Удалить',
                                    'data' => ['confirm' => 'Удалить страницу?', 'method' => 'post'],
                                ]
                            );
                        },
                    ],
                ],
            ],
        ]) ?>
    </div>
</div>