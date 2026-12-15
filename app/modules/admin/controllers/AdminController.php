<?php declare(strict_types=1);

namespace app\modules\admin\controllers;

use app\modules\user\models\User;
use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;

/**
 * Base controller for the admin panel: renders the two-column admin layout and
 * allows only authenticated users with the admin role.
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
                        'roles' => ['@'],
                        'matchCallback' => function (): bool {
                            $user = Yii::$app->user;

                            return !$user->isGuest && $user->identity instanceof User && $user->identity->hasRole(User::ROLE_ADMIN);
                        },
                    ],
                ],
            ],
        ];
    }
}