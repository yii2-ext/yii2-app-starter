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

<div class="admin-page-head">
    <div>
        <div class="admin-kicker">Управление · Обращения</div>
        <h1 class="admin-title">Обращение №<?= $model->id ?></h1>
    </div>
    <div class="d-flex gap-2">
        <?= Html::a('Изменить', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Удалить', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-outline-danger',
            'data' => ['confirm' => 'Удалить обращение?', 'method' => 'post'],
        ]) ?>
    </div>
</div>

<div class="card">
    <div class="card-body">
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
                        ? Html::a('Скачать файл', ['/guest-book/download', 'id' => $model->id], ['class' => 'btn btn-sm btn-outline-secondary'])
                        : null,
                ],
                'created_at:datetime',
                'updated_at:datetime',
            ],
        ]) ?>
    </div>
</div>