<?php declare(strict_types=1);

namespace app\modules\guestbook;

use yii\base\Module as BaseModule;

/**
 * Guest book feature module: the public submission form and the read/update/
 * delete screens for the entries visitors leave.
 */
class Module extends BaseModule
{
    /**
     * @var string Namespace that Yii searches for the module's controllers.
     */
    public $controllerNamespace = 'app\modules\guestbook\controllers';
}