<?php declare(strict_types=1);

namespace app\modules\sections;

use yii\base\Module as BaseModule;

/**
 * Public renderer and registry of the typed content sections of pages. The admin
 * editor of the sections lives in the admin module.
 */
class Module extends BaseModule
{
    /**
     * @var string Namespace that Yii searches for the module's controllers.
     */
    public $controllerNamespace = 'app\modules\sections\controllers';
}
