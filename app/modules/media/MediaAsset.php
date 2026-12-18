<?php declare(strict_types=1);

namespace app\modules\media;

use yii\db\ActiveRecord;

/**
 * One attachment of a media file to content: a section image attribute, one
 * entry of a section gallery, or the page OG image. The owner is polymorphic,
 * so `owner` and `owner_id` carry no foreign key; {@see MediaSync} is the only
 * writer and the delete paths clean the rows explicitly.
 *
 * @property int $id
 * @property int $media_id
 * @property string $owner One of the OWNER_* constants
 * @property int $owner_id
 * @property string $attribute The attribute handle the attachment belongs to
 * @property int $position Order within the owner's handle, 0 for single values
 * @property string $alt Alt text of the attachment
 */
class MediaAsset extends ActiveRecord
{
    public const string OWNER_SECTION = 'section';
    public const string OWNER_PAGE = 'page';

    public static function tableName(): string
    {
        return '{{%media_asset}}';
    }

    public function rules(): array
    {
        return [
            [['media_id', 'owner_id', 'position'], 'integer'],
            [['owner'], 'string', 'max' => 20],
            [['owner'], 'in', 'range' => [self::OWNER_SECTION, self::OWNER_PAGE]],
            [['attribute', 'alt'], 'string', 'max' => 255],
            [['media_id'], 'exist', 'targetClass' => Media::class, 'targetAttribute' => 'id'],
        ];
    }
}