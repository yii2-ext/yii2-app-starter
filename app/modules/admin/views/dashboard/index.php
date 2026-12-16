<?php declare(strict_types=1);

use app\modules\guestbook\models\Guestbook;
use yii\bootstrap5\Html;
use yii2\ext\ui\widgets\Chart;
use yii2\ext\ui\widgets\StatCard;
use yii2\ext\ui\widgets\data\DataTable;

/** @var yii\web\View $this */
/** @var int $totalApplications */
/** @var int $thisMonth */
/** @var array{type: string, value: string}|null $monthTrend */
/** @var int $pagesCount */
/** @var int $usersCount */
/** @var list<string> $chartLabels */
/** @var list<int> $chartMonthly */
/** @var list<array{name: string, email: string, created: string}> $recentApplications */

$this->title = Yii::t('app', 'Dashboard');
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Admin'), 'url' => ['/admin']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="admin-page-head">
    <div>
        <div class="admin-kicker"><?= Html::encode(Yii::t('app', 'Management · Overview')) ?></div>
        <h1 class="admin-title"><?= Html::encode($this->title) ?></h1>
        <p class="admin-lead"><?= Html::encode(Yii::t('app', 'Activity of the online reception at a glance.')) ?></p>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
        <?= StatCard::widget([
            'title' => Yii::t('app', 'Applications'),
            'value' => $totalApplications,
            'icon' => '<i class="bi bi-inbox"></i>',
            'iconBg' => 'primary',
        ]) ?>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <?= StatCard::widget([
            'title' => Yii::t('app', 'New this month'),
            'value' => $thisMonth,
            'icon' => '<i class="bi bi-calendar-event"></i>',
            'iconBg' => 'success',
            'trend' => $monthTrend === null ? null : 'up',
            'trendType' => $monthTrend['type'] ?? 'success',
            'trendValue' => $monthTrend['value'] ?? null,
        ]) ?>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <?= StatCard::widget([
            'title' => Yii::t('app', 'Pages'),
            'value' => $pagesCount,
            'icon' => '<i class="bi bi-file-earmark-text"></i>',
            'iconBg' => 'info',
        ]) ?>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <?= StatCard::widget([
            'title' => Yii::t('app', 'Users'),
            'value' => $usersCount,
            'icon' => '<i class="bi bi-people"></i>',
            'iconBg' => 'warning',
        ]) ?>
    </div>
</div>

<div class="row g-3">
    <div class="col-12 col-xl-7">
        <div class="card h-100">
            <div class="card-body">
                <h2 class="card-title mb-3"><?= Html::encode(Yii::t('app', 'Applications by month')) ?></h2>
                <?= Chart::widget([
                    'type' => 'bar',
                    'height' => '280px',
                    'data' => [
                        'labels' => $chartLabels,
                        'datasets' => [
                            [
                                'label' => Yii::t('app', 'Applications'),
                                'data' => $chartMonthly,
                                'backgroundColor' => '#0d6efd',
                                'borderRadius' => 4,
                            ],
                        ],
                    ],
                    'chartOptions' => [
                        'plugins' => ['legend' => ['display' => false]],
                        'scales' => [
                            'y' => ['beginAtZero' => true, 'ticks' => ['precision' => 0]],
                        ],
                    ],
                ]) ?>
            </div>
        </div>
    </div>
    <div class="col-12 col-xl-5">
        <div class="card h-100">
            <div class="card-body">
                <h2 class="card-title mb-3"><?= Html::encode(Yii::t('app', 'Latest applications')) ?></h2>
                <?= DataTable::widget([
                    'bordered' => false,
                    'columns' => [
                        ['label' => Yii::t('app', 'Name'), 'attribute' => 'name'],
                        ['label' => Yii::t('app', 'Email'), 'attribute' => 'email'],
                        ['label' => Yii::t('app', 'Created At'), 'attribute' => 'created'],
                    ],
                    'dataProvider' => $recentApplications,
                    'emptyText' => Yii::t('app', 'No applications yet.'),
                    'small' => true,
                ]) ?>
            </div>
        </div>
    </div>
</div>