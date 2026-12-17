<?php declare(strict_types=1);

namespace app\modules\sections;

use InvalidArgumentException;
use RuntimeException;
use Yii;
use yii\web\UploadedFile;
use yii2\extensions\filepond\file\EncodedFile;
use yii2\extensions\filepond\file\FileSaver;
use yii2\extensions\filepond\file\ImageCropper;

/**
 * Stores uploaded section images under the web root and points the model at them,
 * the way {@see \app\helpers\OgImage} does for the page Open Graph image.
 */
class SectionImages
{
    /**
     * Processes and stores every upload present on the model and writes the resulting URLs
     * into the section attribute values, deleting the previously stored single image.
     * A missing upload leaves the stored values untouched.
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

                $url = self::store($model->imageUpload);
                if ($url === null) {
                    $model->addError('imageUpload', Yii::t('app', 'Failed to process or save the image.'));

                    return false;
                }

                $previous = $model->attributeValues[$attribute->handle] ?? null;
                $model->attributeValues[$attribute->handle] = $url;

                if (is_string($previous) && $previous !== '' && $previous !== $url) {
                    self::deleteStoredFile($previous);
                }
            } elseif ($attribute->kind === SectionAttribute::KIND_IMAGES && $model->imagesUpload !== []) {
                $urls = [];
                foreach ($model->imagesUpload as $file) {
                    $url = self::store($file);
                    if ($url === null) {
                        $model->addError('imagesUpload', Yii::t('app', 'Failed to process or save the image.'));

                        return false;
                    }
                    $urls[] = $url;
                }

                $model->attributeValues[$attribute->handle] = array_merge($model->listAttribute($attribute->handle), $urls);
            }
        }

        return true;
    }

    /**
     * Copies every image file referenced by the copy into new files owned by it,
     * so deleting either section later does not remove the files of the other.
     */
    public static function duplicateFiles(Section $copy): void
    {
        $type = SectionTypes::get((int) $copy->type);
        if ($type === null) {
            return;
        }

        foreach ($type->attributes as $attribute) {
            if ($attribute->kind === SectionAttribute::KIND_IMAGE) {
                $value = $copy->attributeValues[$attribute->handle] ?? null;
                if (is_string($value) && $value !== '') {
                    $copy->attributeValues[$attribute->handle] = self::copyStoredFile($value);
                }
            } elseif ($attribute->kind === SectionAttribute::KIND_IMAGES) {
                $copy->attributeValues[$attribute->handle] = array_map(self::copyStoredFile(...), $copy->listAttribute($attribute->handle));
            }
        }
    }

    /**
     * Deletes the image files referenced by the section attribute values.
     */
    public static function deleteFiles(Section $model): void
    {
        $type = SectionTypes::get((int) $model->type);
        if ($type === null) {
            return;
        }

        foreach ($type->attributes as $attribute) {
            if ($attribute->kind === SectionAttribute::KIND_IMAGE) {
                $value = $model->attributeValues[$attribute->handle] ?? null;
                if (is_string($value)) {
                    self::deleteStoredFile($value);
                }
            } elseif ($attribute->kind === SectionAttribute::KIND_IMAGES) {
                foreach ($model->listAttribute($attribute->handle) as $url) {
                    self::deleteStoredFile($url);
                }
            }
        }
    }

    /**
     * Crops and stores one uploaded file under the web root and returns its public URL,
     * or null when processing failed.
     */
    private static function store(UploadedFile $file): null|string
    {
        $limits = Yii::$app->params['uploads'];

        try {
            $encoded = EncodedFile::fromUploadedFiles([$file], null)[0];
            $cropper = new ImageCropper(
                maxPixels: $limits['maxPixels'],
                maxDimension: $limits['maxDimension'],
                maxInputBytes: $limits['maxInputBytes'],
            );
            $path = (new FileSaver('@webroot/uploads/sections'))->save($cropper->crop($encoded), 'section-' . bin2hex(random_bytes(8)));
        } catch (InvalidArgumentException | RuntimeException $exception) {
            Yii::error($exception, __METHOD__);

            return null;
        }

        return '/uploads/sections/' . basename($path);
    }

    /**
     * Copies one stored image into a new file and returns the copy's URL; on any failure
     * the original URL is returned unchanged.
     */
    private static function copyStoredFile(string $url): string
    {
        $old = Yii::getAlias('@webroot' . $url);
        $directory = realpath(Yii::getAlias('@webroot/uploads/sections'));
        $real = realpath($old);

        if ($directory === false || $real === false || !is_file($real) || !str_starts_with($real, $directory)) {
            return $url;
        }

        $extension = pathinfo($real, PATHINFO_EXTENSION);
        $name = 'section-' . bin2hex(random_bytes(8)) . ($extension === '' ? '' : '.' . $extension);
        $target = $directory . DIRECTORY_SEPARATOR . $name;

        if (!@copy($real, $target)) {
            Yii::error('Failed to copy the section image: ' . $old, __METHOD__);

            return $url;
        }

        return '/uploads/sections/' . $name;
    }

    /**
     * Unlinks one stored image file, but only inside the section uploads directory.
     */
    private static function deleteStoredFile(string $url): void
    {
        $old = Yii::getAlias('@webroot' . $url);

        if (is_file($old) && str_starts_with(realpath($old) ?: '', realpath(Yii::getAlias('@webroot/uploads/sections')) ?: '')) {
            @unlink($old);
        }
    }
}
