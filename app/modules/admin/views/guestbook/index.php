<?php declare(strict_types=1);

use app\modules\guestbook\models\Guestbook;
use yii\bootstrap5\Html;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\grid\SerialColumn;

/** @var yii\web\View $this */
/** @var app\modules\guestbook\models\GuestbookSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Обращения';
$this->params['breadcrumbs'][] = ['label' => 'Админка', 'url' => ['/admin']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="admin-page-head">
    <div>
        <div class="admin-kicker">Управление · Обращения</div>
        <h1 class="admin-title">Обращения</h1>
        <p class="admin-lead">Сообщения, оставленные посетителями в интернет-приемной.</p>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'filterModel' => $searchModel,
            'tableOptions' => ['class' => 'table align-middle'],
            'columns' => [
                ['class' => SerialColumn::class, 'header' => '№'],
                'name',
                'email:email',
                [
                    'attribute' => 'message',
                    'format' => 'raw',
                    'value' => static fn (Guestbook $m): string => Html::encode(mb_strimwidth((string) $m->message, 0, 60, '…')),
                ],
                'created_at:datetime',
                [
                    'class' => ActionColumn::class,
                    'template' => '{view} {update} {delete}',
                    'buttons' => [
                        'view' => function ($url, $model) {
                            return Html::a(
                                Html::tag('i', '', ['class' => 'bi bi-eye']),
                                ['/admin/guestbook/view', 'id' => $model->id],
                                ['class' => 'btn btn-sm btn-outline-secondary', 'title' => 'Просмотр']
                            );
                        },
                        'update' => function ($url, $model) {
                            return Html::a(
                                Html::tag('i', '', ['class' => 'bi bi-pencil']),
                                ['/admin/guestbook/update', 'id' => $model->id],
                                ['class' => 'btn btn-sm btn-outline-secondary', 'title' => 'Изменить']
                            );
                        },
                        'delete' => function ($url, $model) {
                            return Html::a(
                                Html::tag('i', '', ['class' => 'bi bi-trash']),
                                ['/admin/guestbook/delete', 'id' => $model->id],
                                [
                                    'class' => 'btn btn-sm btn-outline-danger',
                                    'title' => 'Удалить',
                                    'data' => ['confirm' => 'Удалить обращение?', 'method' => 'post'],
                                ]
                            );
                        },
                    ],
                ],
            ],
        ]) ?>
    </div>
</div>