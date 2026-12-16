<?php declare(strict_types=1);

use yii\bootstrap5\Html;

/** @var yii\web\View $this */
/** @var app\modules\guestbook\models\Guestbook $model */

$this->title = Yii::t('app', 'Edit application №{id}', ['id' => $model->id]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Admin'), 'url' => ['/admin']];
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Applications'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="admin-page-head">
    <div>
        <div class="admin-kicker"><?= Html::encode(Yii::t('app', 'Management · Applications')) ?></div>
        <h1 class="admin-title"><?= Html::encode($this->title) ?></h1>
    </div>
    <div><?= Html::a(Yii::t('app', 'Back to list'), ['index'], ['class' => 'btn btn-outline-secondary']) ?></div>
</div>

<div class="card">
    <div class="card-body">
        <?= $this->render('_form', ['model' => $model]) ?>
    </div>
</div>