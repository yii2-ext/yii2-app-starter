<?php declare(strict_types=1);

namespace app\modules\media\assets;

use yii\bootstrap5\BootstrapPluginAsset;
use yii\web\AssetBundle;

/**
 * The MediaPicker's chip and modal-grid styles and its selection behaviour.
 */
class MediaPickerAsset extends AssetBundle
{
    public $sourcePath = __DIR__;
    public $css = [
        'media-picker.css',
    ];
    public $js = [
        'media-picker.js',
    ];
    public $depends = [
        BootstrapPluginAsset::class,
    ];
}