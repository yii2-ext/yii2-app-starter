<?php declare(strict_types=1);

use app\modules\admin\models\Page;
use app\modules\sections\Section;
use yii\bootstrap5\Html;

/** @var yii\web\View $this */
/** @var Section $model */
/** @var Page $page */

$this->title = Yii::t('app', 'Edit section');
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Admin'), 'url' => ['/admin']];
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Pages'), 'url' => ['/admin/page/index']];
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Page sections'), 'url' => ['index', 'page_id' => $page->id]];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="admin-page-head">
    <div>
        <div class="admin-kicker"><?= Html::encode(Yii::t('app', 'Management · Content')) ?></div>
        <h1 class="admin-title"><?= Html::encode($this->title) ?></h1>
    </div>
    <div><?= Html::a(Yii::t('app', 'Back to list'), ['index', 'page_id' => $page->id], ['class' => 'btn btn-outline-secondary']) ?></div>
</div>

<div class="card">
    <div class="card-body">
        <?= $this->render('_form', ['model' => $model, 'isCreate' => false]) ?>
    </div>
</div>
