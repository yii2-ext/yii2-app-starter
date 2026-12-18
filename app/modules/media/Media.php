<?php declare(strict_types=1);

namespace app\modules\media;

use Yii;
use yii\db\ActiveRecord;

/**
 * One physical file of the media library: where it is stored, what it is, and
 * how many content attachments point at it.
 *
 * @property int $id
 * @property string $path Alias-qualified storage path, e.g. `@webroot/uploads/media/ab/cd/media-....jpg`
 * @property string $name The original file name at upload time
 * @property string $mime_type Content-sniffed MIME type
 * @property int $size Byte size of the file
 * @property int|null $width Image width in pixels, null for non-images
 * @property int|null $height Image height in pixels, null for non-images
 * @property int|null $created_by Id of the user who uploaded the file, null for imports
 * @property int $created_at Unix timestamp of the upload
 * @property int $use_count Number of current `media_asset` attachments
 */
class Media extends ActiveRecord
{
    /**
     * @var array<int, Media|null> Per-request memo of the id-to-row lookups; the grid
     * and the section views resolve many ids per request.
     */
    private static array $byId = [];

    public static function tableName(): string
    {
        return '{{%media}}';
    }

    public function rules(): array
    {
        return [
            [['path', 'name', 'mime_type'], 'required'],
            [['path', 'name'], 'string', 'max' => 255],
            [['mime_type'], 'string', 'max' => 100],
            [['size', 'width', 'height', 'created_by', 'created_at', 'use_count'], 'integer'],
            [['path'], 'unique'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'path' => Yii::t('app', 'Path'),
            'name' => Yii::t('app', 'Original name'),
            'mime_type' => Yii::t('app', 'MIME type'),
            'size' => Yii::t('app', 'Size'),
            'width' => Yii::t('app', 'Width'),
            'height' => Yii::t('app', 'Height'),
            'created_by' => Yii::t('app', 'Created by'),
            'created_at' => Yii::t('app', 'Uploaded'),
            'use_count' => Yii::t('app', 'Uses'),
        ];
    }

    public function beforeSave($insert): bool
    {
        if ($insert) {
            $this->created_at = time();
        }

        return parent::beforeSave($insert);
    }

    /**
     * Resolves a media id to the file's public URL, or '' when the id names no row
     * or the file has no public URL: guestbook attachments are served by the
     * guestbook download action, not by the web root. With `$preview`, the URL of
     * the lazy ~480px preview is returned when it exists or can be generated.
     */
    public static function urlById(int $id, bool $preview = false): string
    {
        $media = self::byId($id);

        if ($media === null) {
            return '';
        }

        return $preview ? PreviewService::url($media) : $media->url();
    }

    /**
     * The transition resolver: an id naming an existing row resolves to its URL;
     * a legacy `/uploads/...` URL value passes through unchanged; anything else
     * reads as '', so the view renders no image.
     */
    public static function resolve(mixed $value, bool $preview = false): string
    {
        if (is_int($value) || (is_string($value) && self::isMediaId($value))) {
            return self::urlById((int) $value, $preview);
        }

        if (is_string($value) && str_starts_with($value, '/uploads/')) {
            return $value;
        }

        return '';
    }

    /**
     * The public URL of the file: the `/uploads/...` path of a file stored under
     * the web root, or '' for files stored outside it.
     */
    public function url(): string
    {
        if (!str_starts_with($this->path, '@webroot/')) {
            return '';
        }

        return substr($this->path, strlen('@webroot'));
    }

    private static function byId(int $id): null|Media
    {
        if (!array_key_exists($id, self::$byId)) {
            self::$byId[$id] = self::findOne($id);
        }

        return self::$byId[$id];
    }

    /**
     * True when the value is a string of digits naming a `media` row.
     */
    public static function isMediaId(string $value): bool
    {
        return preg_match('/^\d+$/', $value) === 1;
    }
}
