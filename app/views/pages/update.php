<?php declare(strict_types=1);

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\modules\admin\models\Page $model */

$this->title = Yii::t('app', 'Update page: {title}', ['title' => $model->title]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Pages'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->title, 'url' => ['view', 'url' => $model->url]];
?>
<div class="pages-update">
    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', ['model' => $model]) ?>
</div>