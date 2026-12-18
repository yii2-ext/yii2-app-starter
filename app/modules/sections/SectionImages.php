<?php declare(strict_types=1);

namespace app\modules\sections;

use app\modules\media\Media;
use app\modules\media\MediaStore;
use app\modules\user\models\User;
use InvalidArgumentException;
use RuntimeException;
use Yii;
use yii\web\UploadedFile;

/**
 * Stores uploaded section images in the media library and points the model at
 * them, the way {@see \app\helpers\OgImage} does for the page Open Graph image.
 */
class SectionImages
{
    /**
     * Processes and stores every upload present on the model, applying the crop
     * states the picker posted, and writes the resulting media ids into the
     * section attribute values. A missing upload leaves the stored values
     * untouched.
     */
    public static function apply(Section $model): bool
    {
        $type = SectionTypes::get((int) $model->type);
        if ($type === null) {
            return true;
        }

        foreach ($type->attributes as $attribute) {
            if ($attribute->kind === SectionAttribute::KIND_IMAGE) {
                if (!$model->imageUpload instanceof UploadedFile) {
                    continue;
                }

                $media = MediaStore::store($model->imageUpload, $model->imageUploadCrop, self::creatorId());
                if ($media === null) {
                    $model->addError('imageUpload', Yii::t('app', 'Failed to process or save the image.'));

                    return false;
                }

                $model->attributeValues[$attribute->handle] = (string) $media->id;
            } elseif ($attribute->kind === SectionAttribute::KIND_IMAGES && $model->imagesUpload !== []) {
                $ids = self::storeGallery($model);
                if ($ids === null) {
                    return false;
                }

                $model->attributeValues[$attribute->handle] = array_merge($model->listAttribute($attribute->handle), $ids);
            }
        }

        return true;
    }

    /**
     * Stores the gallery uploads with their posted crop states and returns the
     * new media ids, or null after adding the field error.
     *
     * @return list<string>|null
     */
    private static function storeGallery(Section $model): null|array
    {
        try {
            $result = MediaStore::storeAll($model->imagesUpload, $model->imagesUploadCrop, self::creatorId());
        } catch (InvalidArgumentException | RuntimeException $exception) {
            Yii::error($exception, __METHOD__);
            $result = ['stored' => [], 'failed' => count($model->imagesUpload)];
        }

        if ($result['failed'] > 0) {
            $model->addError('imagesUpload', Yii::t('app', 'Failed to process or save the image.'));

            return null;
        }

        return array_map(static fn (Media $media): string => (string) $media->id, $result['stored']);
    }

    private static function creatorId(): null|int
    {
        $identity = Yii::$app->user->identity;

        return $identity instanceof User ? $identity->id : null;
    }
}
