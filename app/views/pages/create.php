<?php declare(strict_types=1);

use yii\helpers\Html;
use ZakharovAndrew\pages\Module;

/** @var yii\web\View $this */
/** @var app\modules\admin\models\Page $model */

$this->title = Module::t('Create page');
$this->params['breadcrumbs'][] = ['label' => Module::t('Pages'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="pages-create">
    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', ['model' => $model]) ?>
</div>