<?php declare(strict_types=1);

use yii\bootstrap5\Html;

/** @var yii\web\View $this */
/** @var app\modules\admin\models\Page $model */

$this->title = Yii::t('app', 'Edit page');
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Admin'), 'url' => ['/admin']];
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Pages'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="admin-page-head">
    <div>
        <div class="admin-kicker"><?= Html::encode(Yii::t('app', 'Management · Content')) ?></div>
        <h1 class="admin-title"><?= Html::encode($this->title) ?></h1>
    </div>
    <div class="d-flex gap-2">
        <?= Html::a(Yii::t('app', 'Sections'), ['page-section/index', 'page_id' => $model->id], ['class' => 'btn btn-outline-secondary']) ?>
        <?= Html::a(Yii::t('app', 'Back to list'), ['index'], ['class' => 'btn btn-outline-secondary']) ?>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <?= $this->render('_form', ['model' => $model]) ?>
    </div>
</div>