<?php declare(strict_types=1);

namespace app\modules\sections;

use Closure;

/**
 * Declaration of one section type: the admin label, the view file, the wrapper classes
 * and the custom attributes of the type.
 */
class SectionType
{
    /**
     * @param int $type Section::TYPE_* constant, never reused or renumbered
     * @param string $label English source string for the admin label
     * @param string $view View file base name under views/sections/
     * @param string $wrapperClasses CSS classes for the group wrapper div
     * @param list<string> $hiddenFields Core form fields hidden for this type
     * @param list<SectionAttribute> $attributes
     */
    public function __construct(
        public int $type,
        public string $label,
        public string $view,
        public string $wrapperClasses,
        public array $hiddenFields = [],
        public bool $allowsImages = false,
        public bool $allowsLinks = false,
        public null|Closure $visible = null,
        public array $attributes = [],
    ) {
    }

    public function isVisible(): bool
    {
        return $this->visible !== null ? (bool) ($this->visible)() : true;
    }

    public function hides(string $field): bool
    {
        return in_array($field, $this->hiddenFields, true);
    }

    public function attribute(string $handle): null|SectionAttribute
    {
        foreach ($this->attributes as $attribute) {
            if ($attribute->handle === $handle) {
                return $attribute;
            }
        }

        return null;
    }
}
