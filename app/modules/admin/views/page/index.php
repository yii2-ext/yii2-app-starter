<?php declare(strict_types=1);

use yii\bootstrap5\Html;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\grid\SerialColumn;

/** @var yii\web\View $this */
/** @var ZakharovAndrew\pages\models\PagesSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = Yii::t('app', 'Pages');
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Admin'), 'url' => ['/admin']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="admin-page-head">
    <div>
        <div class="admin-kicker"><?= Html::encode(Yii::t('app', 'Management · Content')) ?></div>
        <h1 class="admin-title"><?= Html::encode($this->title) ?></h1>
        <p class="admin-lead"><?= Html::encode(Yii::t('app', 'Site pages as visitors see them.')) ?></p>
    </div>
    <div><?= Html::a('<i class="bi bi-plus-lg me-1"></i>' . Html::encode(Yii::t('app', 'Add')), ['create'], ['class' => 'btn btn-primary']) ?></div>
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
                                ['class' => 'btn btn-sm btn-outline-secondary', 'title' => Yii::t('app', 'Open on the site')]
                            );
                        },
                        'update' => function ($url, $model) {
                            return Html::a(
                                Html::tag('i', '', ['class' => 'bi bi-pencil']),
                                ['/admin/page/update', 'id' => $model->id],
                                ['class' => 'btn btn-sm btn-outline-secondary', 'title' => Yii::t('app', 'Update')]
                            );
                        },
                        'delete' => function ($url, $model) {
                            return Html::a(
                                Html::tag('i', '', ['class' => 'bi bi-trash']),
                                ['/admin/page/delete', 'id' => $model->id],
                                [
                                    'class' => 'btn btn-sm btn-outline-danger',
                                    'title' => Yii::t('app', 'Delete'),
                                    'data' => ['confirm' => Yii::t('app', 'Delete this page?'), 'method' => 'post'],
                                ]
                            );
                        },
                    ],
                ],
            ],
        ]) ?>
    </div>
</div>