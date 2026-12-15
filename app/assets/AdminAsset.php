<?php declare(strict_types=1);

namespace app\assets;

use yii\web\AssetBundle;

/**
 * Styles of the admin panel shell: dark sidebar, topbar and card content.
 */
class AdminAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';
    public $css = [
        'css/admin.css',
    ];
    public $depends = [
        AppAsset::class,
    ];
}