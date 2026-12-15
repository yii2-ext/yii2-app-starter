<?php declare(strict_types=1);

use app\modules\admin\models\Page;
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

<div class="page-index">
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h1 class="h3 mb-0"><?= Html::encode($this->title) ?></h1>
        <?= Html::a('Добавить', ['create'], ['class' => 'btn btn-success']) ?>
    </div>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'tableOptions' => ['class' => 'table table-striped align-middle'],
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
                            ['class' => 'btn btn-sm btn-outline-success', 'title' => 'Изменить']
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