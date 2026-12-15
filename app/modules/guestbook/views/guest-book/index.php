<?php declare(strict_types=1);

use yii\helpers\Url;
use yii\helpers\Html;
use yii\grid\GridView;
use yii\grid\ActionColumn;
use yii\grid\SerialColumn;
use app\modules\guestbook\models\Guestbook;


/** @var yii\web\View $this */
/** @var app\modules\guestbook\models\GuestbookSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */



$this->title = 'Обращения';
$this->params['breadcrumbs'][] = 'Результаты';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="guestbook-index">
    <h1><?= Html::encode($this->title) ?></h1>

    <?php // GridView - Kartik
    
    $columns = [
        [
            'class' => 'yii\grid\SerialColumn',
            'header' => '№'
         
        ],
        'name',
        'email:email',
        'message:html',
        'created_at:datetime',
        'updated_at:datetime',
        [ # Actions with buttons
            'class' => ActionColumn::class,
            'template' => '
            <div class="btn-group-vertical" role="group" >
             {view} {update} {delete}
             </div>
             '
            ,
            'buttons' => [
                'view' => function ($url, $model) {
                    return Html::a('Просмотр', $url, ['class' => 'btn btn-primary']);
                },
                'update' => function ($url, $model) {
                    return Html::a('Изменить', $url, ['class' => 'btn btn-success']);
                },
                'delete' => function ($url, $model) {
                    return Html::a('Удалить', $url, ['class' => 'btn btn-danger']);
                },

            ],
            'urlCreator' => function ($action, Guestbook $model, $key, $index, $column) {
                return Url::toRoute([$action, 'id' => $model->id]);
            }
        ],
    ];

    echo GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => $columns,
 

    ]); ?>


</div>