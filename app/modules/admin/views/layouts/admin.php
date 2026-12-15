<?php declare(strict_types=1);

/** @var yii\web\View $this */
/** @var string $content */

use app\assets\AppAsset;
use app\modules\user\models\User;
use app\widgets\Alert;
use yii\bootstrap5\Html;
use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;

AppAsset::register($this);

$this->registerCsrfMetaTags();
$this->registerMetaTag(['charset' => Yii::$app->charset], 'charset');
$this->registerMetaTag(['name' => 'viewport', 'content' => 'width=device-width, initial-scale=1, shrink-to-fit=no']);
$this->registerMetaTag(['name' => 'robots', 'content' => 'noindex, nofollow']);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>" class="h-100">
<head>
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>
</head>
<body class="bg-light">
<?php $this->beginBody() ?>

<?php
NavBar::begin([
    'brandLabel' => Html::tag('i', '', ['class' => 'bi bi-shield-lock me-1']) . Yii::$app->name,
    'brandUrl' => ['/admin'],
    'options' => ['class' => 'navbar-expand-md navbar-dark bg-dark fixed-top'],
]);
echo Nav::widget([
    'options' => ['class' => 'navbar-nav ms-auto'],
    'items' => [
        ['label' => 'На сайт', 'url' => Yii::$app->homeUrl],
        [
            'label' => 'Выход (' . (Yii::$app->user->identity instanceof User ? Yii::$app->user->identity->username : '') . ')',
            'url' => ['/user/default/logout'],
            'linkOptions' => ['data-method' => 'post'],
        ],
    ],
]);
NavBar::end();
?>

<div class="container-fluid" style="padding-top: 64px;">
    <div class="row g-0">
        <nav class="col-md-3 col-lg-2 d-md-block bg-white border-end sidebar p-3">
            <?= Nav::widget([
                'options' => ['class' => 'nav-pills flex-column'],
                'items' => [
                    [
                        'label' => Html::tag('i', '', ['class' => 'bi bi-file-earmark-text me-2']) . 'Страницы',
                        'url' => ['/admin/page/index'],
                        'encode' => false,
                    ],
                    [
                        'label' => Html::tag('i', '', ['class' => 'bi bi-inbox me-2']) . 'Обращения',
                        'url' => ['/admin/guestbook/index'],
                        'encode' => false,
                    ],
                ],
            ]) ?>
        </nav>
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-3" role="main">
            <?= Alert::widget() ?>
            <?= $content ?>
        </main>
    </div>
</div>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>