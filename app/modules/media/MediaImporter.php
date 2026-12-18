<?php declare(strict_types=1);

namespace app\modules\media;

use app\modules\sections\Section;
use app\modules\sections\SectionAttribute;
use app\modules\sections\SectionTypes;
use RuntimeException;
use Throwable;
use Yii;
use yii\helpers\FileHelper;
use ZakharovAndrew\pages\models\Pages;

/**
 * Imports the files already on disk into the media library: registers every file
 * as a `media` row, attaches the section and page references that point at the
 * files, and rewrites those URL values to media-id strings. The import never
 * writes, moves or deletes a file; each pass is idempotent, so a second run
 * leaves the database and the files unchanged.
 */
class MediaImporter
{
    /**
     * The directories scanned for files to register; a missing directory is
     * skipped, not an error.
     */
    private const array SCAN_DIRECTORIES = [
        '@webroot/uploads/og',
        '@webroot/uploads/sections',
        '@app/storage/uploads',
    ];

    /**
     * Runs the three import passes inside one transaction, so a dry run rolls
     * every write back and a failed write rolls the whole import back.
     *
     * @return array{
     *     files: array{scanned: int, created: int},
     *     sections: array{assets: int, rewritten: int, missing: list<string>},
     *     pages: array{assets: int, rewritten: int, missing: list<string>}
     * } The per-pass counters and the references skipped as missing files
     *
     * @throws Throwable when a write fails
     */
    public function import(bool $dryRun): array
    {
        $transaction = Yii::$app->db->beginTransaction();

        try {
            $summary = [
                'files' => $this->registerFiles(),
                'sections' => $this->importSectionReferences(),
                'pages' => $this->importPageReferences(),
            ];

            if ($dryRun) {
                $transaction->rollBack();
            } else {
                $transaction->commit();
            }

            return $summary;
        } catch (Throwable $exception) {
            $transaction->rollBack();

            throw $exception;
        }
    }

    /**
     * Pass 1: registers every file of the scan directories that has no `media`
     * row yet, except the cached previews of files the library already knows.
     * Guestbook attachments get a row and nothing else; their files stay
     * outside the web root and are served by the guestbook download action.
     *
     * @return array{scanned: int, created: int}
     */
    private function registerFiles(): array
    {
        $registered = Media::find()->select('path')->column();
        $scanned = 0;
        $created = 0;

        foreach (self::SCAN_DIRECTORIES as $directory) {
            $absolute = Yii::getAlias($directory);

            if (!is_dir($absolute)) {
                continue;
            }

            foreach (scandir($absolute) ?: [] as $entry) {
                $file = $absolute . '/' . $entry;

                if (!is_file($file)) {
                    continue;
                }

                $scanned++;
                $path = $directory . '/' . $entry;

                if ($this->isCachedPreview($directory, $entry, $registered)) {
                    continue;
                }

                if (in_array($path, $registered, true)) {
                    continue;
                }

                $media = new Media();
                $media->path = $path;
                $media->name = $entry;
                $media->mime_type = FileHelper::getMimeType($file) ?? '';
                $size = filesize($file);
                $media->size = $size === false ? 0 : $size;
                $dimensions = @getimagesize($file);
                $media->width = $dimensions === false ? null : $dimensions[0];
                $media->height = $dimensions === false ? null : $dimensions[1];
                $media->use_count = 0;

                if (!$media->save(false)) {
                    throw new RuntimeException('The media record could not be saved.');
                }

                $registered[] = $path;
                $created++;
            }
        }

        return ['scanned' => $scanned, 'created' => $created];
    }

    /**
     * True when the entry is the cached preview of an original the library
     * knows: PreviewService names the derivative `-480` next to the original,
     * and the original path already has a `media` row. The preview is cache,
     * not a library file; registering it would list cache artifacts in the
     * grid and make the preview guard serve originals instead of previews.
     *
     * @param list<string> $registered alias-qualified paths that already have a row
     */
    private function isCachedPreview(string $directory, string $entry, array $registered): bool
    {
        $marker = '-' . PreviewService::WIDTH . '.';
        $position = strrpos($entry, $marker);

        if ($position === false) {
            return false;
        }

        $base = substr($entry, 0, $position);
        $extension = substr($entry, $position + strlen($marker));

        return in_array($directory . '/' . $base . '.' . $extension, $registered, true);
    }

    /**
     * Pass 2: attaches every section image reference to its `media` row. A
     * reference that is still a URL string is rewritten to the media-id
     * string; a reference that is already a media id is attached as-is, so a
     * mixed gallery keeps the rows of values the import does not touch. A
     * reference whose file is missing stays a URL and is reported.
     *
     * @return array{assets: int, rewritten: int, missing: list<string>}
     */
    private function importSectionReferences(): array
    {
        $assets = 0;
        $rewritten = 0;
        $missing = [];

        foreach (Section::find()->all() as $section) {
            $type = SectionTypes::get((int) $section->type);

            if ($type === null || $section->id === null) {
                continue;
            }

            $refs = [];
            $sectionRewritten = 0;

            foreach ($type->attributes as $attribute) {
                if ($attribute->kind === SectionAttribute::KIND_IMAGE) {
                    $value = $section->textAttribute($attribute->handle);

                    if (Media::isMediaId($value)) {
                        // A value that is already a media id is attached as-is, so the
                        // destructive diff keeps the rows the picker already manages.
                        $refs[] = ['media_id' => (int) $value, 'attribute' => $attribute->handle, 'position' => 0];
                        continue;
                    }

                    if (!str_starts_with($value, '/uploads/')) {
                        continue;
                    }

                    $mediaId = $this->mediaIdForUrl($value);

                    if ($mediaId === null) {
                        $missing[] = $value;
                        continue;
                    }

                    $refs[] = ['media_id' => $mediaId, 'attribute' => $attribute->handle, 'position' => 0];
                    $section->attributeValues[$attribute->handle] = (string) $mediaId;
                    $sectionRewritten++;
                } elseif ($attribute->kind === SectionAttribute::KIND_IMAGES) {
                    $values = $section->attributeValues[$attribute->handle] ?? null;

                    if (!is_array($values)) {
                        continue;
                    }

                    foreach ($values as $index => $value) {
                        if (!is_string($value)) {
                            continue;
                        }

                        if (Media::isMediaId($value)) {
                            // A value that is already a media id is attached as-is, so the
                            // destructive diff keeps the rows the picker already manages.
                            $refs[] = ['media_id' => (int) $value, 'attribute' => $attribute->handle, 'position' => $index];
                            continue;
                        }

                        if (!str_starts_with($value, '/uploads/')) {
                            continue;
                        }

                        $mediaId = $this->mediaIdForUrl($value);

                        if ($mediaId === null) {
                            $missing[] = $value;
                            continue;
                        }

                        $refs[] = ['media_id' => $mediaId, 'attribute' => $attribute->handle, 'position' => $index];
                        $values[$index] = (string) $mediaId;
                        $sectionRewritten++;
                    }

                    $section->attributeValues[$attribute->handle] = $values;
                }
            }

            if ($refs !== []) {
                $assets += $this->syncAndCount(MediaAsset::OWNER_SECTION, (int) $section->id, $refs);
            }

            if ($sectionRewritten > 0 && !$section->save(false)) {
                throw new RuntimeException('The section could not be saved.');
            }

            $rewritten += $sectionRewritten;
        }

        return ['assets' => $assets, 'rewritten' => $rewritten, 'missing' => $missing];
    }

    /**
     * Pass 3: attaches every page OG reference that is still a URL string to its
     * `media` row and rewrites `og_image` to the media-id string. A reference
     * whose file is missing stays a URL and is reported.
     *
     * @return array{assets: int, rewritten: int, missing: list<string>}
     */
    private function importPageReferences(): array
    {
        $assets = 0;
        $rewritten = 0;
        $missing = [];

        foreach (Pages::find()->all() as $page) {
            $value = $page->og_image;

            if (!is_string($value) || !str_starts_with($value, '/uploads/')) {
                continue;
            }

            $mediaId = $this->mediaIdForUrl($value);

            if ($mediaId === null) {
                $missing[] = $value;
                continue;
            }

            $assets += $this->syncAndCount(MediaAsset::OWNER_PAGE, (int) $page->id, [
                ['media_id' => $mediaId, 'attribute' => 'og_image', 'position' => 0],
            ]);

            $page->og_image = (string) $mediaId;

            if (!$page->save(false)) {
                throw new RuntimeException('The page could not be saved.');
            }

            $rewritten++;
        }

        return ['assets' => $assets, 'rewritten' => $rewritten, 'missing' => $missing];
    }

    /**
     * The id of the `media` row stored at the web-root path a `/uploads/...`
     * URL names, or null when no row has that path.
     */
    private function mediaIdForUrl(string $url): null|int
    {
        $media = Media::find()->where(['path' => '@webroot' . $url])->one();

        return $media === null ? null : (int) $media->id;
    }

    /**
     * Runs the owner sync and returns the number of attachment rows it created.
     *
     * @param list<array{media_id: int, attribute: string, position: int}> $refs
     */
    private function syncAndCount(string $owner, int $ownerId, array $refs): int
    {
        $condition = ['owner' => $owner, 'owner_id' => $ownerId];
        $before = MediaAsset::find()->where($condition)->count();

        MediaSync::syncOwner($owner, $ownerId, $refs);

        return MediaAsset::find()->where($condition)->count() - $before;
    }
}
