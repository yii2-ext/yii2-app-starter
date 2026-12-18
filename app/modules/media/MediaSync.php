<?php declare(strict_types=1);

namespace app\modules\media;

use app\modules\sections\Section;
use app\modules\sections\SectionAttribute;
use app\modules\sections\SectionTypes;
use RuntimeException;
use Throwable;
use Yii;
use ZakharovAndrew\pages\models\Pages;

/**
 * The single write path for `media_asset` rows: it diffs an owner's attachments
 * against the media ids the owner holds and adjusts the `use_count` counters of
 * the files inside the same transaction. Removing references never touches the
 * files themselves.
 */
class MediaSync
{
    /**
     * Reconciles one owner's attachments with the media ids it holds: inserts the
     * missing rows, removes the gone ones, and keeps the alt text of the
     * survivors untouched. Ids that name no `media` row are skipped.
     *
     * @param list<array{media_id: int, attribute: string, position: int}> $refs
     */
    public static function syncOwner(string $owner, int $ownerId, array $refs): void
    {
        $existing = [];
        foreach (MediaAsset::findAll(['owner' => $owner, 'owner_id' => $ownerId]) as $asset) {
            $existing[self::key((int) $asset->media_id, (string) $asset->attribute, (int) $asset->position)] = $asset;
        }

        $wanted = [];
        foreach ($refs as $ref) {
            $wanted[self::key((int) $ref['media_id'], (string) $ref['attribute'], (int) $ref['position'])] = $ref;
        }

        $mediaIds = array_values(array_unique(array_map(static fn (array $ref): int => (int) $ref['media_id'], $refs)));
        $known = [];
        foreach (Media::findAll(['id' => $mediaIds]) as $media) {
            $known[(int) $media->id] = true;
        }

        $transaction = Yii::$app->db->beginTransaction();

        try {
            $kept = [];

            foreach ($wanted as $key => $ref) {
                $mediaId = (int) $ref['media_id'];
                if (!isset($known[$mediaId]) || isset($kept[$key])) {
                    continue;
                }
                $kept[$key] = true;

                if (!isset($existing[$key])) {
                    $asset = new MediaAsset();
                    $asset->owner = $owner;
                    $asset->owner_id = $ownerId;
                    $asset->media_id = $mediaId;
                    $asset->attribute = (string) $ref['attribute'];
                    $asset->position = (int) $ref['position'];
                    $asset->alt = '';

                    if (!$asset->save(false)) {
                        throw new RuntimeException('The media attachment could not be saved.');
                    }

                    Media::updateAllCounters(['use_count' => 1], ['id' => $mediaId]);
                }
            }

            foreach ($existing as $key => $asset) {
                if (isset($kept[$key])) {
                    continue;
                }

                if (!$asset->delete()) {
                    throw new RuntimeException('The media attachment could not be deleted.');
                }

                Media::updateAllCounters(['use_count' => -1], ['id' => $asset->media_id]);
            }

            $transaction->commit();
        } catch (Throwable $exception) {
            $transaction->rollBack();

            throw $exception;
        }
    }

    /**
     * Removes one owner's attachment rows and decrements the counters of the
     * files they pointed at. The files remain in the library.
     */
    public static function removeOwner(string $owner, int $ownerId): void
    {
        $transaction = Yii::$app->db->beginTransaction();

        try {
            foreach (MediaAsset::findAll(['owner' => $owner, 'owner_id' => $ownerId]) as $asset) {
                if (!$asset->delete()) {
                    throw new RuntimeException('The media attachment could not be deleted.');
                }

                Media::updateAllCounters(['use_count' => -1], ['id' => $asset->media_id]);
            }

            $transaction->commit();
        } catch (Throwable $exception) {
            $transaction->rollBack();

            throw $exception;
        }
    }

    /**
     * Reconciles a section's attachments with the media ids its attribute values
     * hold. Legacy URL values carry no id yet and are skipped until the import
     * rewrites them.
     */
    public static function syncSection(Section $section): void
    {
        $type = SectionTypes::get((int) $section->type);
        if ($type === null || $section->id === null) {
            return;
        }

        $refs = [];

        foreach ($type->attributes as $attribute) {
            if ($attribute->kind === SectionAttribute::KIND_IMAGE) {
                $value = $section->textAttribute($attribute->handle);
                if (self::isMediaId($value)) {
                    $refs[] = ['media_id' => (int) $value, 'attribute' => $attribute->handle, 'position' => 0];
                }
            } elseif ($attribute->kind === SectionAttribute::KIND_IMAGES) {
                foreach ($section->listAttribute($attribute->handle) as $position => $value) {
                    if (self::isMediaId($value)) {
                        $refs[] = ['media_id' => (int) $value, 'attribute' => $attribute->handle, 'position' => $position];
                    }
                }
            }
        }

        self::syncOwner(MediaAsset::OWNER_SECTION, (int) $section->id, $refs);
    }

    /**
     * Reconciles a page's OG attachment with the media id its `og_image` holds.
     */
    public static function syncPage(Pages $page): void
    {
        $refs = [];

        $value = $page->og_image;
        if (is_string($value) && self::isMediaId($value)) {
            $refs[] = ['media_id' => (int) $value, 'attribute' => 'og_image', 'position' => 0];
        }

        self::syncOwner(MediaAsset::OWNER_PAGE, (int) $page->id, $refs);
    }

    private static function isMediaId(string $value): bool
    {
        return preg_match('/^\d+$/', $value) === 1;
    }

    private static function key(int $mediaId, string $attribute, int $position): string
    {
        return $mediaId . '|' . $attribute . '|' . $position;
    }
}