<?php declare(strict_types=1);

/** @var yii\web\View $this */
/** @var ZakharovAndrew\pages\models\Pages $model */

use app\modules\media\Media;
use app\modules\user\models\User;
use yii\bootstrap5\Html;
use ZakharovAndrew\pages\Module;

$this->title = !empty($model->meta_title) ? $model->meta_title : $model->title;

if (!empty($model->meta_description)) {
    $this->registerMetaTag(['name' => 'description', 'content' => $model->meta_description]);
}
if (!empty($model->meta_keywords)) {
    $this->registerMetaTag(['name' => 'keywords', 'content' => $model->meta_keywords]);
}
$this->registerMetaTag(['name' => 'og:title', 'content' => $this->title]);
$this->registerMetaTag(['name' => 'og:type', 'content' => 'article']);

$ogImage = Media::resolve($model->og_image, preview: false);
if ($ogImage !== '') {
    $this->registerMetaTag([
        'name' => 'og:image',
        'content' => str_starts_with($ogImage, '/')
            ? Yii::$app->request->getHostInfo() . $ogImage
            : $ogImage,
    ]);
}

Yii::$app->view->registerLinkTag([
    'rel' => 'canonical',
    'href' => Yii::$app->urlManager->createAbsoluteUrl(['/pages/default/view', 'url' => $model->url]),
]);
?>
<div class="page">
    <?php if (Yii::$app->getModule('pages')->showTitle) { ?>
        <h1><?= Html::encode($this->title) ?></h1>
    <?php } ?>

    <?= \app\modules\sections\SectionRenderer::widget([
        'pageId' => $model->id,
        'fallback' => $model->content,
    ]) ?>
</div>
<?php if (Yii::$app->user->can(User::ROLE_ADMIN)) { ?>
    <p>
        <?= Html::a(Module::t('Edit'), ['update', 'id' => $model->id], ['class' => 'btn btn-success']) ?>
    </p>
<?php } ?>
