<?php declare(strict_types=1);

use app\modules\guestbook\models\Guestbook;
use yii\bootstrap5\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var Guestbook $model */

$this->title = Yii::t('app', 'Application №{id}', ['id' => $model->id]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Admin'), 'url' => ['/admin']];
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Applications'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="admin-page-head">
    <div>
        <div class="admin-kicker"><?= Html::encode(Yii::t('app', 'Management · Applications')) ?></div>
        <h1 class="admin-title"><?= Html::encode($this->title) ?></h1>
    </div>
    <div class="d-flex gap-2">
        <?= Html::a(Yii::t('app', 'Update'), ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a(Yii::t('app', 'Delete'), ['delete', 'id' => $model->id], [
            'class' => 'btn btn-outline-danger',
            'data' => ['confirm' => Yii::t('app', 'Delete this application?'), 'method' => 'post'],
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
                        ? Html::a(Yii::t('app', 'Download file'), ['/guest-book/download', 'id' => $model->id], ['class' => 'btn btn-sm btn-outline-secondary'])
                        : null,
                ],
                'created_at:datetime',
                'updated_at:datetime',
            ],
        ]) ?>
    </div>
</div>