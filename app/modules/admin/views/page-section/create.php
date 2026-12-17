<?php declare(strict_types=1);

use app\modules\admin\models\Page;
use app\modules\sections\Section;
use app\modules\sections\SectionTypes;
use yii\bootstrap5\Html;

/** @var yii\web\View $this */
/** @var Section $model */
/** @var Page $page */
/** @var bool $chooseType */

$this->title = Yii::t('app', 'New section');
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
        <?php if ($chooseType): ?>
            <p class="text-body-secondary"><?= Html::encode(Yii::t('app', 'Choose the section type to add.')) ?></p>
            <div class="d-flex flex-wrap gap-2">
                <?php foreach (SectionTypes::all() as $type): ?>
                    <?php if ($type->isVisible()): ?>
                        <?= Html::a(Yii::t('app', $type->label), ['create', 'page_id' => $page->id, 'type' => $type->type], ['class' => 'btn btn-outline-primary']) ?>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <?= $this->render('_form', ['model' => $model, 'isCreate' => true]) ?>
        <?php endif; ?>
    </div>
</div>
