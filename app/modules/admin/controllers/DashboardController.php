<?php declare(strict_types=1);

namespace app\modules\admin\controllers;

use app\modules\guestbook\models\Guestbook;
use app\modules\user\models\User;
use Yii;
use ZakharovAndrew\pages\models\Pages;

/**
 * Dashboard of the admin panel: statistics cards, a chart of applications
 * by month, and the latest applications table. Rendered with the widgets
 * of the `yii2-ext/ui` package.
 */
class DashboardController extends AdminController
{
    /**
     * Number of months shown on the chart, including the current one.
     */
    private const int CHART_MONTHS = 6;

    /**
     * Number of rows in the "latest applications" table.
     */
    private const int RECENT_LIMIT = 5;

    public function actionIndex(): string
    {
        $monthStart = (int) strtotime('first day of this month');

        $timestamps = array_map(intval(...), Guestbook::find()->select('created_at')->column());

        $byMonth = [];
        foreach ($timestamps as $timestamp) {
            $key = date('Y-m', $timestamp);
            $byMonth[$key] = ($byMonth[$key] ?? 0) + 1;
        }

        $labels = [];
        $monthly = [];
        for ($i = self::CHART_MONTHS - 1; $i >= 0; $i--) {
            $start = (int) strtotime('-' . $i . ' months', $monthStart);
            $labels[] = date('m/y', $start);
            $monthly[] = $byMonth[date('Y-m', $start)] ?? 0;
        }

        $thisMonth = $monthly[self::CHART_MONTHS - 1];
        $previousMonth = $monthly[self::CHART_MONTHS - 2];

        return $this->render('index', [
            'totalApplications' => count($timestamps),
            'thisMonth' => $thisMonth,
            'monthTrend' => $previousMonth > 0
                ? [
                    'type' => $thisMonth >= $previousMonth ? 'success' : 'danger',
                    'value' => (string) abs($thisMonth - $previousMonth),
                ]
                : null,
            'pagesCount' => Pages::find()->count(),
            'usersCount' => User::find()->count(),
            'chartLabels' => $labels,
            'chartMonthly' => $monthly,
            'recentApplications' => $this->recentApplications(),
        ]);
    }

    /**
     * @return list<array{name: string, email: string, created: string}>
     */
    private function recentApplications(): array
    {
        $models = Guestbook::find()
            ->orderBy(['created_at' => SORT_DESC])
            ->limit(self::RECENT_LIMIT)
            ->all();

        $formatter = Yii::$app->formatter;

        return array_map(
            static fn (Guestbook $model): array => [
                'name' => (string) $model->name,
                'email' => $model->email,
                'created' => $formatter->asDatetime($model->created_at, 'medium'),
            ],
            $models,
        );
    }
}