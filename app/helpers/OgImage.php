<?php declare(strict_types=1);

namespace app\helpers;

use app\modules\admin\models\Page;
use InvalidArgumentException;
use RuntimeException;
use Yii;
use yii\web\UploadedFile;
use yii2\extensions\filepond\file\EncodedFile;
use yii2\extensions\filepond\file\FileSaver;
use yii2\extensions\filepond\file\ImageCropper;

/**
 * Stores an uploaded Open Graph image for a page and points the model at it.
 * Shared by the admin and the front-end page forms so both behave identically.
 */
class OgImage
{
    /**
     * Crops and stores {@see Page::$ogImageUpload} under the web root and writes the resulting URL to
     * {@see Page::$og_image}, removing the previously stored file. A missing upload leaves the column
     * untouched.
     */
    public static function apply(Page $model): bool
    {
        if (!$model->ogImageUpload instanceof UploadedFile) {
            return true;
        }

        $limits = Yii::$app->params['uploads'];

        try {
            $file = EncodedFile::fromUploadedFiles([$model->ogImageUpload], $model->ogImageCrop)[0];
            $cropper = new ImageCropper(
                maxPixels: $limits['maxPixels'],
                maxDimension: $limits['maxDimension'],
                maxInputBytes: $limits['maxInputBytes'],
            );
            $path = (new FileSaver('@webroot/uploads/og'))->save($cropper->crop($file), 'og-' . bin2hex(random_bytes(8)));
        } catch (InvalidArgumentException | RuntimeException $exception) {
            Yii::error($exception, __METHOD__);
            $model->addError('ogImageUpload', Yii::t('app', 'Failed to process or save the image.'));

            return false;
        }

        $previous = $model->og_image;
        $model->og_image = '/uploads/og/' . basename($path);

        if (is_string($previous) && $previous !== '' && $previous !== $model->og_image) {
            $old = Yii::getAlias('@webroot' . $previous);

            if (is_file($old) && str_starts_with(realpath($old) ?: '', realpath(Yii::getAlias('@webroot/uploads/og')) ?: '')) {
                @unlink($old);
            }
        }

        return true;
    }
}