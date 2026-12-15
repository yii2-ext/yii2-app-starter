<?php declare(strict_types=1);

use app\modules\guestbook\models\Guestbook;
use yii\bootstrap5\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var Guestbook $model */

$this->title = 'Обращение №' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Админка', 'url' => ['/admin']];
$this->params['breadcrumbs'][] = ['label' => 'Обращения', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="guestbook-view">
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h1 class="h3 mb-0"><?= Html::encode($this->title) ?></h1>
        <div>
            <?= Html::a('Изменить', ['update', 'id' => $model->id], ['class' => 'btn btn-success']) ?>
            <?= Html::a('Удалить', ['delete', 'id' => $model->id], [
                'class' => 'btn btn-danger',
                'data' => ['confirm' => 'Удалить обращение?', 'method' => 'post'],
            ]) ?>
        </div>
    </div>

    <?= DetailView::widget([
        'model' => $model,
        'template' => "<tr>\n<th style=\"width: 200px;\">{label}</th>\n<td>{value}</td>\n</tr>",
        'attributes' => [
            'id',
            'name',
            'email:email',
            'message:html',
            'time',
            [
                'attribute' => 'file',
                'format' => 'raw',
                'value' => $model->file !== null
                    ? Html::a('Скачать файл', ['/guest-book/download', 'id' => $model->id], ['class' => 'btn btn-sm btn-outline-primary'])
                    : null,
            ],
            'created_at:datetime',
            'updated_at:datetime',
        ],
    ]) ?>
</div>