<?php declare(strict_types=1);

namespace app\modules\media;

use Imagine\Gd\Imagine;
use Imagine\Image\Box;
use Throwable;
use Yii;

/**
 * The lazy ~480px previews of the library images: the first display of a file
 * generates the preview next to the original, every later display serves the
 * cached file. Rendering calls {@see url()} per displayed file; there is no
 * explicit route and no cron.
 */
class PreviewService
{
    public const int WIDTH = 480;

    /**
     * The preview URL of the file for the admin surfaces, generating the preview
     * file on the first call. Returns '' for files without a displayable image
     * or a public URL; degrades to the original URL when generation fails, so a
     * broken preview never breaks the screen.
     */
    public static function url(Media $media): string
    {
        $original = $media->url();

        if ($original === '' || !str_starts_with($media->mime_type, 'image/')) {
            return '';
        }

        $width = $media->width;
        $height = $media->height;

        if ($width === null || $height === null || $width <= self::WIDTH) {
            return $original;
        }

        $preview = self::previewPath($media);

        if ($preview === null) {
            return $original;
        }

        // The name derives from the immutable original file name, so a cached
        // preview can never go stale; an original file whose own name ends in
        // -480 owns the candidate path, and a preview is never written over it.
        if (Media::find()->where(['path' => $preview])->exists()) {
            return $original;
        }

        $previewFile = Yii::getAlias($preview);

        if (!is_file($previewFile)) {
            try {
                // A gif decodes to its first frame, so an animated gif gets a still preview.
                $imagine = new Imagine();
                $imagine->open(Yii::getAlias($media->path))
                    ->thumbnail(new Box(self::WIDTH, (int) round(self::WIDTH * $height / $width)))
                    ->save($previewFile);
            } catch (Throwable $exception) {
                Yii::error($exception, __METHOD__);

                return $original;
            }
        }

        return substr($preview, strlen('@webroot'));
    }

    /**
     * The alias-qualified path of the cached preview: the original file name with
     * `-480` before its extension, in the same directory. Null when the path
     * carries no extension to anchor the suffix. The deletion flow unlinks the
     * cached preview through this path.
     */
    public static function previewPath(Media $media): null|string
    {
        $position = strrpos($media->path, '.');

        if ($position === false) {
            return null;
        }

        return substr($media->path, 0, $position) . '-' . self::WIDTH . substr($media->path, $position);
    }
}