<?php declare(strict_types=1);

use app\modules\admin\models\Page;
use app\modules\sections\Section;
use app\modules\sections\SectionTypes;
use yii\bootstrap5\Html;
use yii\data\ArrayDataProvider;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var Page $page */
/** @var list<Section> $sections */
/** @var ArrayDataProvider $dataProvider */

$this->title = Yii::t('app', 'Page sections');
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Admin'), 'url' => ['/admin']];
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Pages'), 'url' => ['/admin/page/index']];
$this->params['breadcrumbs'][] = $this->title;

$count = count($sections);
?>

<div class="admin-page-head">
    <div>
        <div class="admin-kicker"><?= Html::encode(Yii::t('app', 'Management · Content')) ?></div>
        <h1 class="admin-title"><?= Html::encode($this->title) ?>: <?= Html::encode($page->title) ?></h1>
        <p class="admin-lead"><a href="<?= Html::encode(Url::to(['/pages/default/view', 'url' => $page->url])) ?>"><?= Html::encode(Yii::t('app', 'Back to page')) ?></a></p>
    </div>
    <div><?= Html::a('<i class="bi bi-plus-lg me-1"></i>' . Html::encode(Yii::t('app', 'Add section')), ['create', 'page_id' => $page->id], ['class' => 'btn btn-success']) ?></div>
</div>

<div class="card">
    <div class="card-body">
        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'tableOptions' => ['class' => 'table align-middle'],
            'emptyText' => Html::encode(Yii::t('app', 'No sections yet.')),
            'columns' => [
                'position',
                [
                    'attribute' => 'type',
                    'label' => Yii::t('app', 'Type'),
                    'value' => static fn (Section $model): string => Yii::t('app', (string) SectionTypes::get((int) $model->type)?->label),
                ],
                'name',
                [
                    'attribute' => 'status',
                    'label' => Yii::t('app', 'Status'),
                    'format' => 'raw',
                    'value' => static fn (Section $model): string => (int) $model->status === Section::STATUS_PUBLISHED
                        ? Html::tag('span', Html::encode(Yii::t('app', 'Published')), ['class' => 'badge bg-success'])
                        : Html::tag('span', Html::encode(Yii::t('app', 'Draft')), ['class' => 'badge bg-secondary']),
                ],
                [
                    'class' => ActionColumn::class,
                    'template' => '{update} {duplicate} {status} {delete} {move-up} {move-down}',
                    'buttons' => [
                        'update' => static fn ($url, $model): string => Html::a(
                            Html::tag('i', '', ['class' => 'bi bi-pencil']),
                            ['update', 'id' => $model->id, 'page_id' => $model->page_id],
                            ['class' => 'btn btn-sm btn-outline-secondary', 'title' => Yii::t('app', 'Update')],
                        ),
                        'duplicate' => static fn ($url, $model): string => Html::a(
                            Html::tag('i', '', ['class' => 'bi bi-copy']),
                            ['duplicate', 'id' => $model->id, 'page_id' => $model->page_id],
                            ['class' => 'btn btn-sm btn-outline-secondary', 'title' => Yii::t('app', 'Duplicate'), 'data' => ['method' => 'post']],
                        ),
                        'status' => static function ($url, $model): string {
                            $published = (int) $model->status === Section::STATUS_PUBLISHED;

                            return Html::a(
                                Html::tag('i', '', ['class' => $published ? 'bi bi-eye' : 'bi bi-eye-slash']),
                                ['toggle-status', 'id' => $model->id, 'page_id' => $model->page_id],
                                [
                                    'class' => 'btn btn-sm btn-outline-secondary',
                                    'title' => Yii::t('app', $published ? 'Unpublish' : 'Publish'),
                                    'data' => ['method' => 'post'],
                                ],
                            );
                        },
                        'delete' => static fn ($url, $model): string => Html::a(
                            Html::tag('i', '', ['class' => 'bi bi-trash']),
                            ['delete', 'id' => $model->id, 'page_id' => $model->page_id],
                            [
                                'class' => 'btn btn-sm btn-outline-danger',
                                'title' => Yii::t('app', 'Delete'),
                                'data' => ['confirm' => Yii::t('app', 'Delete this section?'), 'method' => 'post'],
                            ],
                        ),
                        'move-up' => static function ($url, $model, $key) use ($count): string {
                            if ((int) $key === 0) {
                                return Html::tag('span', Html::tag('i', '', ['class' => 'bi bi-arrow-up']), [
                                    'class' => 'btn btn-sm btn-outline-secondary disabled',
                                    'title' => Yii::t('app', 'Move up'),
                                ]);
                            }

                            return Html::a(
                                Html::tag('i', '', ['class' => 'bi bi-arrow-up']),
                                ['move-up', 'id' => $model->id, 'page_id' => $model->page_id],
                                ['class' => 'btn btn-sm btn-outline-secondary', 'title' => Yii::t('app', 'Move up'), 'data' => ['method' => 'post']],
                            );
                        },
                        'move-down' => static function ($url, $model, $key) use ($count): string {
                            if ((int) $key === $count - 1) {
                                return Html::tag('span', Html::tag('i', '', ['class' => 'bi bi-arrow-down']), [
                                    'class' => 'btn btn-sm btn-outline-secondary disabled',
                                    'title' => Yii::t('app', 'Move down'),
                                ]);
                            }

                            return Html::a(
                                Html::tag('i', '', ['class' => 'bi bi-arrow-down']),
                                ['move-down', 'id' => $model->id, 'page_id' => $model->page_id],
                                ['class' => 'btn btn-sm btn-outline-secondary', 'title' => Yii::t('app', 'Move down'), 'data' => ['method' => 'post']],
                            );
                        },
                    ],
                ],
            ],
        ]) ?>
    </div>
</div>
