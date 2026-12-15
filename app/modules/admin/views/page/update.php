<?php declare(strict_types=1);

use app\modules\admin\models\Page;
use yii\bootstrap5\Html;

/** @var yii\web\View $this */
/** @var Page $model */

$this->title = 'Правка страницы';
$this->params['breadcrumbs'][] = ['label' => 'Админка', 'url' => ['/admin']];
$this->params['breadcrumbs'][] = ['label' => 'Страницы', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="page-update">
    <h1 class="h3 mb-3"><?= Html::encode($this->title) ?></h1>
    <?= $this->render('_form', ['model' => $model]) ?>
</div>