<?php

declare(strict_types=1);

namespace app\modules\user;

use yii\base\Module as BaseModule;

/**
 * User module: accounts and authentication (login/logout).
 *
 * Console commands live in `app\modules\user\commands`; set `controllerNamespace` to it in the console config.
 */
class Module extends BaseModule
{
    /**
     * @var string Namespace that Yii searches for the module's controllers.
     */
    public $controllerNamespace = 'app\modules\user\controllers';
}
