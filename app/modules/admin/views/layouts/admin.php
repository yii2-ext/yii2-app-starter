<?php declare(strict_types=1);

/** @var yii\web\View $this */
/** @var string $content */

use app\assets\AdminAsset;
use app\modules\user\models\User;
use app\widgets\Alert;
use yii\bootstrap5\Html;

AdminAsset::register($this);

$this->registerCsrfMetaTags();
$this->registerMetaTag(['name' => 'robots', 'content' => 'noindex, nofollow']);

$identity = Yii::$app->user->identity;
$controllerId = Yii::$app->controller->id;
$isRbac = str_starts_with(Yii::$app->controller->module->uniqueId, 'admin/rbac');
$crumbs = $this->params['breadcrumbs'] ?? [];
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>" class="h-100" data-filepond-crop-label="<?= Html::encode(Yii::t('app', 'Cropped')) ?>">
<head>
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>
</head>
<body class="admin-layout h-100">
<?php $this->beginBody() ?>

<div class="d-lg-flex h-100">
    <aside id="adminSidebar" class="admin-sidebar offcanvas-lg offcanvas-start" tabindex="-1" aria-labelledby="adminSidebarLabel">
        <div class="offcanvas-header d-lg-none">
            <div class="admin-brand border-0 p-0">
                <span class="admin-brand-tile"><i class="bi bi-shield-lock"></i></span>
                <span>
                    <span class="admin-brand-name" id="adminSidebarLabel"><?= Html::encode(Yii::$app->name) ?></span>
                    <span class="admin-brand-sub"><?= Html::encode(Yii::t('app', 'Control panel')) ?></span>
                </span>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="<?= Html::encode(Yii::t('app', 'Close')) ?>"></button>
        </div>
        <div class="offcanvas-body d-flex flex-column p-0">
            <div class="admin-brand d-none d-lg-flex">
                <span class="admin-brand-tile"><i class="bi bi-shield-lock"></i></span>
                <span>
                    <span class="admin-brand-name"><?= Html::encode(Yii::$app->name) ?></span>
                    <span class="admin-brand-sub"><?= Html::encode(Yii::t('app', 'Control panel')) ?></span>
                </span>
            </div>
            <nav class="admin-nav flex-grow-1" aria-label="<?= Html::encode(Yii::t('app', 'Panel sections')) ?>">
                <a href="/admin/dashboard" class="<?= $controllerId === 'dashboard' ? 'active' : '' ?>"<?= $controllerId === 'dashboard' ? ' aria-current="page"' : '' ?>>
                    <i class="bi bi-speedometer2"></i><?= Html::encode(Yii::t('app', 'Dashboard')) ?>
                </a>
                <div class="admin-nav-label"><?= Html::encode(Yii::t('app', 'Management')) ?></div>
                <a href="/admin/page/index" class="<?= $controllerId === 'page' ? 'active' : '' ?>"<?= $controllerId === 'page' ? ' aria-current="page"' : '' ?>>
                    <i class="bi bi-file-earmark-text"></i><?= Html::encode(Yii::t('app', 'Pages')) ?>
                </a>
                <?php if (Yii::$app->user->can('media.manage')): ?>
                    <a href="/admin/media/index" class="<?= $controllerId === 'media' ? 'active' : '' ?>"<?= $controllerId === 'media' ? ' aria-current="page"' : '' ?>>
                        <i class="bi bi-images"></i><?= Html::encode(Yii::t('app', 'Media library')) ?>
                    </a>
                <?php endif; ?>
                <a href="/admin/guestbook/index" class="<?= $controllerId === 'guestbook' ? 'active' : '' ?>"<?= $controllerId === 'guestbook' ? ' aria-current="page"' : '' ?>>
                    <i class="bi bi-inbox"></i><?= Html::encode(Yii::t('app', 'Applications')) ?>
                </a>
                <?php if (Yii::$app->user->can('rbac.manage')): ?>
                    <div class="admin-nav-label"><?= Html::encode(Yii::t('app', 'Access')) ?></div>
                    <a href="/admin/rbac/role/index" class="<?= $isRbac && $controllerId === 'role' ? 'active' : '' ?>"<?= $isRbac && $controllerId === 'role' ? ' aria-current="page"' : '' ?>>
                        <i class="bi bi-person-badge"></i><?= Html::encode(Yii::t('app', 'Roles')) ?>
                    </a>
                    <a href="/admin/rbac/permission/index" class="<?= $isRbac && $controllerId === 'permission' ? 'active' : '' ?>"<?= $isRbac && $controllerId === 'permission' ? ' aria-current="page"' : '' ?>>
                        <i class="bi bi-key"></i><?= Html::encode(Yii::t('app', 'Permissions')) ?>
                    </a>
                    <a href="/admin/rbac/assignment/index" class="<?= $isRbac && $controllerId === 'assignment' ? 'active' : '' ?>"<?= $isRbac && $controllerId === 'assignment' ? ' aria-current="page"' : '' ?>>
                        <i class="bi bi-person-gear"></i><?= Html::encode(Yii::t('app', 'Assignments')) ?>
                    </a>
                <?php endif; ?>
            </nav>
        </div>
    </aside>

    <div class="admin-main flex-grow-1">
        <header class="admin-topbar">
            <div class="d-flex align-items-center gap-2 min-w-0">
                <button class="btn btn-light d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#adminSidebar" aria-label="<?= Html::encode(Yii::t('app', 'Menu')) ?>">
                    <i class="bi bi-list"></i>
                </button>
                <nav class="admin-crumbs text-truncate" aria-label="<?= Html::encode(Yii::t('app', 'Breadcrumbs')) ?>">
                    <?php foreach ($crumbs as $i => $crumb): ?>
                        <?php
                        $label = is_array($crumb) ? (string) ($crumb['label'] ?? '') : (string) $crumb;
                        $url = is_array($crumb) ? ($crumb['url'] ?? null) : null;
                        ?>
                        <?php if ($i > 0): ?><span class="admin-crumbs-sep">/</span><?php endif; ?>
                        <?php if ($i === count($crumbs) - 1 || $url === null): ?>
                            <span class="admin-crumbs-current"><?= Html::encode($label) ?></span>
                        <?php else: ?>
                            <a href="<?= Html::encode(\yii\helpers\Url::to($url)) ?>"><?= Html::encode($label) ?></a>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </nav>
            </div>
            <div class="dropdown">
                <button class="btn btn-link p-0 border-0 text-decoration-none d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <span class="admin-avatar"><?= Html::encode(mb_strtoupper(mb_substr($identity instanceof User ? $identity->username : '?', 0, 1))) ?></span>
                    <span class="d-none d-sm-inline text-body"><?= Html::encode($identity instanceof User ? $identity->username : '') ?></span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                    <li><a class="dropdown-item" href="<?= Html::encode(Yii::$app->homeUrl) ?>"><i class="bi bi-box-arrow-up-right me-2"></i><?= Html::encode(Yii::t('app', 'Go to the site')) ?></a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><?= Html::a('<i class="bi bi-box-arrow-right me-2"></i>' . Html::encode(Yii::t('app', 'Logout')), ['/user/default/logout'], ['class' => 'dropdown-item', 'data-method' => 'post']) ?></li>
                </ul>
            </div>
        </header>

        <main class="admin-content" role="main">
            <?= Alert::widget() ?>
            <?= $content ?>
        </main>
    </div>
</div>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>