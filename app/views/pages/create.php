<?php declare(strict_types=1);

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\modules\admin\models\Page $model */

$this->title = Yii::t('app', 'Create page');
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Pages'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="pages-create">
    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', ['model' => $model]) ?>
</div>