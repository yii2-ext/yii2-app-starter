<?php declare(strict_types=1);

use app\modules\media\Media;
use app\modules\media\PreviewService;
use yii\bootstrap5\Html;

/** @var yii\web\View $this */
/** @var list<Media> $media */

$filterLabel = Yii::t('app', 'Filter by name');
?>
<input
    type="search"
    class="form-control media-picker-filter mb-2"
    placeholder="<?= Html::encode($filterLabel) ?>"
    aria-label="<?= Html::encode($filterLabel) ?>"
>
<?php if ($media === []): ?>
    <p class="text-body-secondary mb-0"><?= Html::encode(Yii::t('app', 'No files yet.')) ?></p>
<?php else: ?>
    <div class="media-picker-grid">
        <?php foreach ($media as $item): ?>
            <?php $preview = PreviewService::url($item); ?>
            <button
                type="button"
                class="media-picker-item"
                data-media-id="<?= Html::encode((string) $item->id) ?>"
                data-media-name="<?= Html::encode($item->name) ?>"
                data-media-preview="<?= Html::encode($preview) ?>"
                data-label-select="<?= Html::encode(Yii::t('app', 'Select')) ?>"
                data-label-selected="<?= Html::encode(Yii::t('app', 'Selected')) ?>"
                aria-pressed="false"
            >
                <?php if ($preview !== ''): ?>
                    <?= Html::img($preview, ['alt' => $item->name, 'class' => 'media-picker-thumb']) ?>
                <?php else: ?>
                    <i class="bi bi-file-earmark media-picker-icon" aria-hidden="true"></i>
                <?php endif; ?>
                <span class="media-picker-item-name"><?= Html::encode($item->name) ?></span>
                <span class="media-picker-item-state"><?= Html::encode(Yii::t('app', 'Select')) ?></span>
            </button>
        <?php endforeach; ?>
    </div>
<?php endif; ?>