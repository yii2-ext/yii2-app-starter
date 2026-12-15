<?php declare(strict_types=1);

use yii\bootstrap5\Html;

/** @var yii\web\View $this */
/** @var app\modules\guestbook\models\Guestbook $model */

$this->title = 'Правка обращения №' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Админка', 'url' => ['/admin']];
$this->params['breadcrumbs'][] = ['label' => 'Обращения', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="admin-page-head">
    <div>
        <div class="admin-kicker">Управление · Обращения</div>
        <h1 class="admin-title">Правка обращения №<?= $model->id ?></h1>
    </div>
    <div><?= Html::a('К списку', ['index'], ['class' => 'btn btn-outline-secondary']) ?></div>
</div>

<div class="card">
    <div class="card-body">
        <?= $this->render('_form', ['model' => $model]) ?>
    </div>
</div>