<?php declare(strict_types=1);

use app\modules\guestbook\models\Guestbook;
use yii\bootstrap5\Html;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\grid\SerialColumn;

/** @var yii\web\View $this */
/** @var app\modules\guestbook\models\GuestbookSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = Yii::t('app', 'Applications');
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Admin'), 'url' => ['/admin']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="admin-page-head">
    <div>
        <div class="admin-kicker"><?= Html::encode(Yii::t('app', 'Management · Applications')) ?></div>
        <h1 class="admin-title"><?= Html::encode($this->title) ?></h1>
        <p class="admin-lead"><?= Html::encode(Yii::t('app', 'Messages left by visitors of the online reception.')) ?></p>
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
                                ['class' => 'btn btn-sm btn-outline-secondary', 'title' => Yii::t('app', 'View')]
                            );
                        },
                        'update' => function ($url, $model) {
                            return Html::a(
                                Html::tag('i', '', ['class' => 'bi bi-pencil']),
                                ['/admin/guestbook/update', 'id' => $model->id],
                                ['class' => 'btn btn-sm btn-outline-secondary', 'title' => Yii::t('app', 'Update')]
                            );
                        },
                        'delete' => function ($url, $model) {
                            return Html::a(
                                Html::tag('i', '', ['class' => 'bi bi-trash']),
                                ['/admin/guestbook/delete', 'id' => $model->id],
                                [
                                    'class' => 'btn btn-sm btn-outline-danger',
                                    'title' => Yii::t('app', 'Delete'),
                                    'data' => ['confirm' => Yii::t('app', 'Delete this application?'), 'method' => 'post'],
                                ]
                            );
                        },
                    ],
                ],
            ],
        ]) ?>
    </div>
</div>