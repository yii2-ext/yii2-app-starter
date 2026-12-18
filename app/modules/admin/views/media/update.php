<?php declare(strict_types=1);

use app\modules\media\Media;
use app\modules\media\MediaAsset;
use app\modules\media\PreviewService;
use app\modules\user\models\User;
use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

/** @var yii\web\View $this */
/** @var Media $media */
/** @var MediaAsset[] $assets */

$preview = PreviewService::url($media);
$creator = $media->created_by === null ? null : User::findOne($media->created_by);
$dimensions = $media->width === null || $media->height === null ? '—' : $media->width . ' × ' . $media->height;
?>

<?php $this->title = Yii::t('app', 'File'); ?>
<?php $this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Admin'), 'url' => ['/admin']]; ?>
<?php $this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Media library'), 'url' => ['index']]; ?>
<?php $this->params['breadcrumbs'][] = $this->title; ?>

<div class="admin-page-head">
    <div>
        <div class="admin-kicker"><?= Html::encode(Yii::t('app', 'Management · Content')) ?></div>
        <h1 class="admin-title"><?= Html::encode($media->name) ?></h1>
    </div>
</div>

<?php $form = ActiveForm::begin(['action' => ['update', 'id' => $media->id]]); ?>

<div class="card mb-3">
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-3">
                <?php if ($preview !== ''): ?>
                    <?= Html::img($preview, [
                        'alt' => $media->name,
                        'class' => 'img-fluid border rounded',
                    ]) ?>
                <?php else: ?>
                    <?= Html::tag('i', '', ['class' => 'bi bi-file-earmark fs-1 text-secondary']) ?>
                <?php endif; ?>
            </div>
            <div class="col-md-9">
                <dl class="row mb-0">
                    <dt class="col-sm-4"><?= Html::encode(Yii::t('app', 'Original name')) ?></dt>
                    <dd class="col-sm-8"><?= Html::encode($media->name) ?></dd>
                    <dt class="col-sm-4"><?= Html::encode(Yii::t('app', 'MIME type')) ?></dt>
                    <dd class="col-sm-8"><?= Html::encode($media->mime_type) ?></dd>
                    <dt class="col-sm-4"><?= Html::encode(Yii::t('app', 'Size')) ?></dt>
                    <dd class="col-sm-8"><?= Html::encode(Yii::$app->formatter->asSize($media->size)) ?></dd>
                    <dt class="col-sm-4"><?= Html::encode(Yii::t('app', 'Dimensions')) ?></dt>
                    <dd class="col-sm-8"><?= Html::encode($dimensions) ?></dd>
                    <dt class="col-sm-4"><?= Html::encode(Yii::t('app', 'Path')) ?></dt>
                    <dd class="col-sm-8"><?= Html::encode($media->path) ?></dd>
                    <dt class="col-sm-4"><?= Html::encode(Yii::t('app', 'Uses')) ?></dt>
                    <dd class="col-sm-8"><?= (int) $media->use_count ?></dd>
                    <dt class="col-sm-4"><?= Html::encode(Yii::t('app', 'Uploaded')) ?></dt>
                    <dd class="col-sm-8"><?= Html::encode(Yii::$app->formatter->asDatetime($media->created_at)) ?></dd>
                    <dt class="col-sm-4"><?= Html::encode(Yii::t('app', 'Created by')) ?></dt>
                    <dd class="col-sm-8"><?= Html::encode($creator === null ? '—' : $creator->username) ?></dd>
                </dl>
            </div>
        </div>
        <?php if ($media->use_count > 0): ?>
            <div class="alert alert-info mt-3 mb-0" role="alert">
                <?= Html::encode(Yii::t('app', 'The file is still in use and cannot be deleted.')) ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <h2 class="h5 mb-3"><?= Html::encode(Yii::t('app', 'Attachments')) ?></h2>
        <?php if ($assets === []): ?>
            <p class="text-body-secondary mb-0"><?= Html::encode(Yii::t('app', 'Not attached to any content.')) ?></p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                    <tr>
                        <th><?= Html::encode(Yii::t('app', 'Owner')) ?></th>
                        <th><?= Html::encode(Yii::t('app', 'ID')) ?></th>
                        <th><?= Html::encode(Yii::t('app', 'Attribute')) ?></th>
                        <th><?= Html::encode(Yii::t('app', 'Position')) ?></th>
                        <th><?= Html::encode(Yii::t('app', 'Alt text')) ?></th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($assets as $asset): ?>
                        <tr>
                            <td><?= Html::encode($asset->owner) ?></td>
                            <td><?= (int) $asset->owner_id ?></td>
                            <td><?= Html::encode($asset->attribute) ?></td>
                            <td><?= (int) $asset->position ?></td>
                            <td style="min-width: 240px;">
                                <?= Html::textInput("MediaAsset[$asset->id][alt]", $asset->alt, ['class' => 'form-control', 'maxlength' => 255]) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
        <div class="mt-3">
            <?= Html::submitButton(Yii::t('app', 'Save'), ['class' => 'btn btn-primary']) ?>
        </div>
    </div>
</div>

<?php ActiveForm::end(); ?>
