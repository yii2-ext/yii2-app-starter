<?php declare(strict_types=1);

namespace app\modules\admin\controllers;

use yii\filters\AccessControl;
use yii\web\Controller;

/**
 * Base controller for the admin panel: renders the two-column admin layout and
 * allows only users holding the RBAC `admin` role.
 */
class AdminController extends Controller
{
    /**
     * @var string The admin layout with the sidebar and the content column.
     */
    public $layout = 'admin';

    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['admin'],
                    ],
                ],
            ],
        ];
    }
}