<?php

declare(strict_types=1);

namespace app\modules\user;

use yii\base\Module as BaseModule;

/**
 * User module: accounts, authentication (login/logout), signup and password reset.
 *
 * Console commands live in `app\modules\user\commands`; set `controllerNamespace` to it in the console config.
 */
class Module extends BaseModule
{
    /**
     * @var string Namespace that Yii searches for the module's controllers.
     */
    public $controllerNamespace = 'app\modules\user\controllers';

    /**
     * @var bool Whether the public signup route is available. Off by default, the application config turns it on.
     */
    public bool $enableRegistration = false;
}
