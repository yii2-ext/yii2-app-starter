<?php declare(strict_types=1);

namespace app\modules\media;

use yii\base\Module as BaseModule;

/**
 * The media library: the file and attachment tables, the upload store, the lazy
 * previews, the picker widget and the import command. The admin screen of the
 * library lives in the admin module, like the other panel screens.
 */
class Module extends BaseModule
{
    /**
     * @var string Namespace that Yii searches for the module's controllers.
     */
    public $controllerNamespace = 'app\modules\media\controllers';
}