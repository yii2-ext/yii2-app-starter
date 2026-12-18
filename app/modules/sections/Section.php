<?php declare(strict_types=1);

namespace app\modules\sections;

use Yii;
use yii\db\ActiveRecord;
use yii\web\UploadedFile;

/**
 * One content section of a page: a member of the ordered stack, with a type, a
 * position and type-specific custom attributes stored as one JSON object.
 *
 * @property int|null $id
 * @property int|null $page_id
 * @property int|null $position
 * @property int|null $type
 * @property string $name
 * @property string $content
 * @property string $slug
 * @property string $attributes
 * @property int|null $status
 */
class Section extends ActiveRecord
{
    public const int TYPE_HERO = 1;
    public const int TYPE_RICH_TEXT = 2;
    public const int TYPE_MEDIA_TEXT = 3;
    public const int TYPE_ACCORDION = 4;
    public const int TYPE_CTA = 5;
    public const int TYPE_GALLERY = 6;

    public const int STATUS_DRAFT = 0;
    public const int STATUS_PUBLISHED = 1;

    /**
     * @var array<array-key, mixed> Decoded `attributes` JSON, keyed by attribute handle.
     * A plain property: never call setAttribute() with these names, plain property access
     * is the only write path that keeps them out of the INSERT/UPDATE.
     */
    public array $attributeValues = [];

    /**
     * @var UploadedFile|null The newly uploaded single-image attribute file.
     */
    public mixed $imageUpload = null;

    /**
     * @var list<UploadedFile> The newly uploaded multi-image attribute files.
     */
    public array $imagesUpload = [];

    /**
     * @var string|null The crop state JSON posted for the single-image upload.
     */
    public null|string $imageUploadCrop = null;

    /**
     * @var string|null The crop state JSON posted for the multi-image uploads.
     */
    public null|string $imagesUploadCrop = null;

    public static function tableName(): string
    {
        return '{{%page_sections}}';
    }

    public function attributes(): array
    {
        return array_merge(parent::attributes(), ['attributeValues', 'imageUpload', 'imagesUpload', 'imageUploadCrop', 'imagesUploadCrop']);
    }

    public function rules(): array
    {
        $imageOptions = [
            'extensions' => ['jpg', 'jpeg', 'png', 'webp', 'gif'],
            'mimeTypes' => ['image/jpeg', 'image/png', 'image/webp', 'image/gif'],
            'maxSize' => 2000000,
        ];

        return [
            [['page_id', 'type'], 'required'],
            [['page_id', 'position', 'type', 'status'], 'integer'],
            [['status'], 'in', 'range' => [self::STATUS_DRAFT, self::STATUS_PUBLISHED]],
            [['type'], function (): void {
                if (!SectionTypes::exists((int) $this->type)) {
                    $this->addError('type', Yii::t('app', 'The selected section type is invalid.'));
                }
            }],
            [['name', 'slug'], 'string', 'max' => 255],
            [['name'], 'required', 'when' => fn (): bool => (int) $this->type !== self::TYPE_RICH_TEXT],
            [['content'], 'string'],
            [['content'], 'required', 'when' => fn (): bool => (int) $this->type !== self::TYPE_GALLERY],
            [['slug'], 'match', 'pattern' => '/^[A-Za-z0-9_-]+$/', 'message' => Yii::t('app', 'Slug may contain only letters, digits, hyphen and underscore.')],
            [['attributeValues'], function (): void {
                $this->validateAttributeValues();
            }, 'skipOnEmpty' => false],
            array_merge([['imageUpload'], 'image'], $imageOptions),
            [['imagesUpload'], 'each', 'rule' => array_merge(['image'], $imageOptions)],
            [['imageUploadCrop', 'imagesUploadCrop'], 'string'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'position' => Yii::t('app', 'Position'),
            'type' => Yii::t('app', 'Type'),
            'status' => Yii::t('app', 'Status'),
            'name' => Yii::t('app', 'Section name'),
            'content' => Yii::t('app', 'Section content'),
            'slug' => Yii::t('app', 'Slug (HTML id)'),
            'imageUpload' => Yii::t('app', 'Image'),
            'imagesUpload' => Yii::t('app', 'Images'),
        ];
    }

    /**
     * Reads a stored custom attribute as text; missing or non-scalar values read as ''.
     */
    public function textAttribute(string $handle): string
    {
        $value = $this->attributeValues[$handle] ?? null;

        return is_string($value) ? $value : '';
    }

    /**
     * Reads a stored multi-value custom attribute as a list of strings; anything else reads as [].
     *
     * @return list<string>
     */
    public function listAttribute(string $handle): array
    {
        $value = $this->attributeValues[$handle] ?? null;

        return is_array($value) ? array_values(array_filter($value, is_string(...))) : [];
    }

    public function afterFind(): void
    {
        parent::afterFind();

        $decoded = json_decode((string) $this->attributes, true);
        $this->attributeValues = is_array($decoded) ? $decoded : [];
    }

    public function beforeSave($insert): bool
    {
        if (!parent::beforeSave($insert)) {
            return false;
        }

        $this->name = (string) $this->name;
        $this->content = (string) $this->content;
        $this->slug = (string) $this->slug;

        $type = SectionTypes::get((int) $this->type);
        if ($type !== null && $type->hides('content')) {
            $this->content = '';
        }

        $filtered = [];
        if ($type !== null) {
            foreach ($type->attributes as $attribute) {
                if ($attribute->isVisible($this->attributeValues) && array_key_exists($attribute->handle, $this->attributeValues)) {
                    $filtered[$attribute->handle] = $this->attributeValues[$attribute->handle];
                }
            }
        }
        $this->attributeValues = $filtered;

        $encoded = json_encode($filtered, JSON_UNESCAPED_UNICODE);
        $this->attributes = $encoded === false ? '{}' : $encoded;

        return true;
    }

    /**
     * Validates the custom attributes whose visibility holds: required and length limits,
     * with one error per attribute handle.
     */
    private function validateAttributeValues(): void
    {
        $type = SectionTypes::get((int) $this->type);
        if ($type === null) {
            return;
        }

        foreach ($type->attributes as $attribute) {
            if (!$attribute->isVisible($this->attributeValues)) {
                continue;
            }

            $errorName = "attributeValues[$attribute->handle]";
            $value = $this->attributeValues[$attribute->handle] ?? null;
            $label = Yii::t('app', $attribute->label);

            if ($attribute->required && $this->isEmptyAttributeValue($value)) {
                $this->addError($errorName, Yii::t('yii', '{attribute} cannot be blank.', ['attribute' => $label]));

                continue;
            }

            if ($attribute->maxLength !== null && is_string($value) && mb_strlen($value) > $attribute->maxLength) {
                $this->addError($errorName, Yii::t('yii', '{attribute} should contain at most {max, number} {max, plural, one{character} other{characters}}.', ['attribute' => $label, 'max' => $attribute->maxLength]));
            }

            if ($attribute->kind === SectionAttribute::KIND_URL && is_string($value) && $this->hasUnsafeUrlScheme($value)) {
                $this->addError($errorName, Yii::t('app', '{attribute} must be a relative path or start with http:// or https://.', ['attribute' => $label]));
            }
        }
    }

    private function isEmptyAttributeValue(mixed $value): bool
    {
        if (is_string($value)) {
            return trim($value) === '';
        }

        if (is_array($value)) {
            return $value === [];
        }

        return $value === null;
    }

    /**
     * Control characters are stripped before parsing so an obfuscated scheme such as
     * "java<tab>script:" cannot bypass the http/https allow-list.
     */
    private function hasUnsafeUrlScheme(string $value): bool
    {
        $cleaned = preg_replace('/[\x00-\x1F\x7F]+/', '', $value);
        $scheme = parse_url(trim(is_string($cleaned) ? $cleaned : $value), PHP_URL_SCHEME);

        return is_string($scheme) && !in_array(strtolower($scheme), ['http', 'https'], true);
    }
}
