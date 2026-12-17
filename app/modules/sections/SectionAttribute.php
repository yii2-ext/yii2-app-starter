<?php declare(strict_types=1);

namespace app\modules\sections;

use Closure;

/**
 * Declaration of one custom attribute of a section type: its JSON key, admin label,
 * input kind, visibility and validation limits.
 */
class SectionAttribute
{
    public const string KIND_TEXT = 'text';
    public const string KIND_URL = 'url';
    public const string KIND_IMAGE = 'image';
    public const string KIND_IMAGES = 'images';

    /**
     * @param string $handle JSON key and form field suffix, e.g. 'button_label'
     * @param string $label English source string, translated via Yii::t('app', ...)
     * @param string $kind One of the KIND_* constants
     * @param (Closure(array<array-key, mixed>): bool)|null $visible Visibility gate; null means always visible
     */
    public function __construct(
        public string $handle,
        public string $label,
        public string $kind,
        public bool $required = false,
        public null|int $maxLength = null,
        public null|Closure $visible = null,
    ) {
    }

    public function isVisible(array $attributeValues): bool
    {
        return $this->visible !== null ? (bool) ($this->visible)($attributeValues) : true;
    }
}
