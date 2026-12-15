<?php declare(strict_types=1);

namespace app\modules\admin;

use yii\base\Module as BaseModule;

/**
 * Administrative area: a two-column Bootstrap 5 panel (sidebar plus content) for
 * managing the existing content (pages) and guest book entries.
 *
 * All actions are restricted to the admin role by {@see controllers\AdminController}.
 */
class Module extends BaseModule
{
    /**
     * @var string Namespace that Yii searches for the module's controllers.
     */
    public $controllerNamespace = 'app\modules\admin\controllers';
}