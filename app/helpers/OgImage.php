<?php declare(strict_types=1);

namespace app\helpers;

use app\modules\admin\models\Page;
use app\modules\media\MediaStore;
use app\modules\user\models\User;
use Yii;
use yii\web\UploadedFile;

/**
 * Stores an uploaded Open Graph image for a page in the media library and points
 * the model at it. Shared by the admin and the front-end page forms so both
 * behave identically.
 */
class OgImage
{
    /**
     * Crops and stores {@see Page::$ogImageUpload} in the media library and writes the
     * media id to {@see Page::$og_image}. A missing upload leaves the column untouched.
     */
    public static function apply(Page $model): bool
    {
        if (!$model->ogImageUpload instanceof UploadedFile) {
            return true;
        }

        $identity = Yii::$app->user->identity;

        $media = MediaStore::store(
            $model->ogImageUpload,
            $model->ogImageCrop,
            $identity instanceof User ? $identity->id : null,
        );

        if ($media === null) {
            $model->addError('ogImageUpload', Yii::t('app', 'Failed to process or save the image.'));

            return false;
        }

        $model->og_image = (string) $media->id;

        return true;
    }
}
