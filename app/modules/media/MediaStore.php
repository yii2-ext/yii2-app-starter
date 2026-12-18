<?php declare(strict_types=1);

namespace app\modules\media;

use InvalidArgumentException;
use RuntimeException;
use Yii;
use yii\helpers\FileHelper;
use yii\web\UploadedFile;
use yii2\extensions\filepond\file\EncodedFile;
use yii2\extensions\filepond\file\FileSaver;
use yii2\extensions\filepond\file\ImageCropper;

/**
 * Stores one uploaded file into the media library: enforces the upload limits
 * and the mime allow-list, writes the file into a hash-sharded directory under
 * the web root under a collision-free name, and registers the `media` row.
 */
class MediaStore
{
    private const array ALLOWED_MIMES = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];

    /**
     * Stores one upload and returns its `media` row, or null after logging the
     * failure; the caller turns the null into a field error on the attribute it
     * reports against.
     */
    public static function store(UploadedFile $file, string|null $cropJson, int|null $createdBy): null|Media
    {
        try {
            $encoded = EncodedFile::fromUploadedFiles([$file], $cropJson)[0];

            return self::storeEncoded($encoded, Yii::$app->params['uploads'], $createdBy);
        } catch (InvalidArgumentException | RuntimeException $exception) {
            Yii::error($exception, __METHOD__);

            return null;
        }
    }

    /**
     * Stores a batch of uploads from one FilePond input: the crop states are
     * decoded in one pass, so they pair with the uploads by position, and each
     * file then goes through the single-file pipeline. A crop input that does
     * not match the uploads fails the whole batch; a single file that cannot be
     * stored only counts as failed and the rest are still stored.
     *
     * @param list<UploadedFile> $files
     * @return array{stored: list<Media>, failed: int}
     * @throws InvalidArgumentException when the crop input does not match the uploads
     */
    public static function storeAll(array $files, string|null $cropJson, int|null $createdBy): array
    {
        $encodedFiles = EncodedFile::fromUploadedFiles($files, $cropJson);
        $limits = Yii::$app->params['uploads'];
        $stored = [];
        $failed = 0;

        foreach ($encodedFiles as $encoded) {
            try {
                $stored[] = self::storeEncoded($encoded, $limits, $createdBy);
            } catch (InvalidArgumentException | RuntimeException $exception) {
                $failed++;
                Yii::error($exception, __METHOD__);
            }
        }

        return ['stored' => $stored, 'failed' => $failed];
    }

    /**
     * Runs the storage pipeline on one decoded upload: limits, mime allow-list,
     * crop, sharded save, and the `media` row.
     *
     * @param array<string, mixed> $limits
     * @throws InvalidArgumentException when the processing limits are not positive
     * @throws RuntimeException when a limit is exceeded or the row cannot be saved
     */
    private static function storeEncoded(EncodedFile $encoded, array $limits, int|null $createdBy): Media
    {
        self::assertLimits($encoded, $limits);

        if (!in_array($encoded->getMimeType(), self::ALLOWED_MIMES, true)) {
            throw new RuntimeException('The file type is not an accepted image type.');
        }

        $cropped = (new ImageCropper(
            maxPixels: $limits['maxPixels'],
            maxDimension: $limits['maxDimension'],
            maxInputBytes: $limits['maxInputBytes'],
        ))->crop($encoded);

        $path = self::saveSharded($cropped);
        $storedPath = Yii::getAlias($path);

        $media = new Media();
        $media->path = $path;
        $media->name = $cropped->name;
        $media->mime_type = $cropped->getMimeType();
        $media->size = $cropped->getSize();
        $dimensions = @getimagesize($storedPath);
        $media->width = $dimensions === false ? null : $dimensions[0];
        $media->height = $dimensions === false ? null : $dimensions[1];
        $media->created_by = $createdBy;
        $media->use_count = 0;

        if (!$media->save(false)) {
            throw new RuntimeException('The media record could not be saved.');
        }

        return $media;
    }

    /**
     * Writes the file into a two-level hash shard of the uploads directory under
     * a collision-free name and returns its alias-qualified storage path. The
     * vendor FileSaver overwrites a taken name, so the candidate is probed first:
     * `-1`, `-2`, ... up to `-99`, and the upload fails when all are taken.
     *
     * @throws RuntimeException when every candidate name is taken
     */
    private static function saveSharded(EncodedFile $file): string
    {
        $baseName = 'media-' . bin2hex(random_bytes(8));
        $extension = self::extensionFor($file);
        $shard = substr($baseName, -16);
        $directory = '@webroot/uploads/media/' . substr($shard, 0, 2) . '/' . substr($shard, 2, 2);

        for ($suffix = 0; $suffix <= 99; $suffix++) {
            $candidate = $suffix === 0 ? $baseName : $baseName . '-' . $suffix;
            $relative = $directory . '/' . $candidate . ($extension === '' ? '' : '.' . $extension);

            if (!file_exists(Yii::getAlias($relative))) {
                (new FileSaver(Yii::getAlias($directory)))->save($file, $candidate);

                return $relative;
            }
        }

        throw new RuntimeException('No free file name is left for the upload.');
    }

    /**
     * The extension FileSaver gives the stored file: the client extension when it
     * is registered for the detected type, the preferred extension of that type
     * otherwise. Mirrors FileSaver::extension() so the collision probe checks the
     * path the write will take; the store's mime allow-list keeps every type on
     * a registered extension.
     */
    private static function extensionFor(EncodedFile $file): string
    {
        $mimeType = $file->getMimeType();
        $extensions = FileHelper::getExtensionsByMimeType($mimeType);

        if (in_array($file->getExtension(), $extensions, true)) {
            return $file->getExtension();
        }

        $extension = ['image/jpeg' => 'jpg'][$mimeType] ?? $extensions[0] ?? null;

        return is_string($extension) ? $extension : '';
    }

    /**
     * Enforces the `params['uploads']` limits on the upload: byte size, then the
     * header dimensions against the axis and pixel caps. Mirrors
     * ImageCropper::assertSourceLimits, which the cropper applies only when a
     * crop state is present, so the store cannot rely on it.
     *
     * @param array<string, mixed> $limits
     *
     * @throws RuntimeException when a limit is exceeded or the header cannot be parsed
     */
    private static function assertLimits(EncodedFile $file, array $limits): void
    {
        if ($file->getSize() > $limits['maxInputBytes']) {
            throw new RuntimeException('The file exceeds the upload byte limit.');
        }

        $dimensions = @getimagesizefromstring($file->getData());

        if ($dimensions === false) {
            throw new RuntimeException('The file is not a readable image.');
        }

        [$width, $height] = $dimensions;

        if ($width < 1 || $height < 1 || $width > $limits['maxDimension'] || $height > $limits['maxDimension']) {
            throw new RuntimeException('The image exceeds the upload dimension limit.');
        }

        if ($width > intdiv($limits['maxPixels'], $height)) {
            throw new RuntimeException('The image exceeds the upload pixel limit.');
        }
    }
}