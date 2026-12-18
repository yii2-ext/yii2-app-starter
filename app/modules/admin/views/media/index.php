<?php declare(strict_types=1);

use app\modules\media\Media;
use app\modules\media\PreviewService;
use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii2\extensions\filepond\FilePond;

/** @var yii\web\View $this */
/** @var app\modules\admin\models\MediaSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = Yii::t('app', 'Media library');
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Admin'), 'url' => ['/admin']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="admin-page-head">
    <div>
        <div class="admin-kicker"><?= Html::encode(Yii::t('app', 'Management · Content')) ?></div>
        <h1 class="admin-title"><?= Html::encode($this->title) ?></h1>
        <p class="admin-lead"><?= Html::encode(Yii::t('app', 'Content files with their previews and attachments.')) ?></p>
    </div>
</div>

<div class="card mb-3">
    <div class="card-body">
        <?php $form = ActiveForm::begin(['action' => ['upload'], 'options' => ['enctype' => 'multipart/form-data']]); ?>
        <?= FilePond::widget([
            'name' => 'media-file',
            'multiple' => true,
            'acceptedFileTypes' => ['image/jpeg', 'image/png', 'image/webp', 'image/gif'],
            'maxFileSize' => '2MB',
            'crop' => true,
            'cropInputName' => 'media-file_crop',
        ]) ?>
        <div class="mt-2">
            <?= Html::submitButton(Yii::t('app', 'Upload files'), ['class' => 'btn btn-primary']) ?>
        </div>
        <?php ActiveForm::end(); ?>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'filterModel' => $searchModel,
            'tableOptions' => ['class' => 'table align-middle'],
            'columns' => [
                [
                    'label' => Yii::t('app', 'Preview'),
                    'format' => 'raw',
                    'value' => static function (Media $model): string {
                        $preview = PreviewService::url($model);

                        if ($preview === '') {
                            return Html::tag('i', '', ['class' => 'bi bi-file-earmark fs-4 text-secondary']);
                        }

                        return Html::img($preview, [
                            'alt' => $model->name,
                            'class' => 'border rounded',
                            'style' => 'max-width:96px;max-height:64px;object-fit:cover',
                        ]);
                    },
                ],
                'name',
                ['attribute' => 'mime_type', 'label' => Yii::t('app', 'MIME type')],
                ['attribute' => 'size', 'label' => Yii::t('app', 'Size'), 'format' => 'size'],
                [
                    'label' => Yii::t('app', 'Dimensions'),
                    'format' => 'raw',
                    'value' => static function (Media $model): string {
                        return $model->width === null || $model->height === null ? '' : $model->width . ' × ' . $model->height;
                    },
                ],
                ['attribute' => 'use_count', 'label' => Yii::t('app', 'Uses')],
                ['attribute' => 'created_at', 'format' => 'datetime'],
                [
                    'class' => ActionColumn::class,
                    'template' => '{update} {delete}',
                    'buttons' => [
                        'update' => function ($url, $model) {
                            return Html::a(
                                Html::tag('i', '', ['class' => 'bi bi-pencil']),
                                ['/admin/media/update', 'id' => $model->id],
                                ['class' => 'btn btn-sm btn-outline-secondary', 'title' => Yii::t('app', 'Update')]
                            );
                        },
                        'delete' => function ($url, $model) {
                            return Html::a(
                                Html::tag('i', '', ['class' => 'bi bi-trash']),
                                ['/admin/media/delete', 'id' => $model->id],
                                [
                                    'class' => 'btn btn-sm btn-outline-danger',
                                    'title' => Yii::t('app', 'Delete'),
                                    'data' => ['confirm' => Yii::t('app', 'Delete this file?'), 'method' => 'post'],
                                ]
                            );
                        },
                    ],
                ],
            ],
        ]) ?>
    </div>
</div>
