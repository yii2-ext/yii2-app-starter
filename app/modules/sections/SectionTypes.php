<?php declare(strict_types=1);

namespace app\modules\sections;

/**
 * The single registry of section types: the six declarations of the module.
 * Type constants are never reused or renumbered.
 */
class SectionTypes
{
    /**
     * @var list<SectionType>|null
     */
    private static null|array $definitions = null;

    /**
     * @return list<SectionType>
     */
    public static function all(): array
    {
        return self::$definitions ??= [
            new SectionType(
                type: Section::TYPE_HERO,
                label: 'Hero',
                view: 'hero',
                wrapperClasses: 'section-hero',
                allowsImages: true,
                allowsLinks: true,
                attributes: [
                    new SectionAttribute(handle: 'image', label: 'Image', kind: SectionAttribute::KIND_IMAGE),
                    new SectionAttribute(handle: 'button_label', label: 'Button label', kind: SectionAttribute::KIND_TEXT, maxLength: 255),
                    new SectionAttribute(handle: 'button_url', label: 'Button URL', kind: SectionAttribute::KIND_URL, maxLength: 2048),
                ],
            ),
            new SectionType(
                type: Section::TYPE_RICH_TEXT,
                label: 'Rich text',
                view: 'rich-text',
                wrapperClasses: 'section-rich-text',
            ),
            new SectionType(
                type: Section::TYPE_MEDIA_TEXT,
                label: 'Media text',
                view: 'media-text',
                wrapperClasses: 'section-media-text',
                allowsImages: true,
                attributes: [
                    new SectionAttribute(handle: 'image', label: 'Image', kind: SectionAttribute::KIND_IMAGE),
                ],
            ),
            new SectionType(
                type: Section::TYPE_ACCORDION,
                label: 'Accordion',
                view: 'accordion',
                wrapperClasses: 'section-accordion',
            ),
            new SectionType(
                type: Section::TYPE_CTA,
                label: 'Call to action',
                view: 'cta',
                wrapperClasses: 'section-cta',
                allowsLinks: true,
                attributes: [
                    new SectionAttribute(handle: 'button_label', label: 'Button label', kind: SectionAttribute::KIND_TEXT, required: true, maxLength: 255),
                    new SectionAttribute(handle: 'button_url', label: 'Button URL', kind: SectionAttribute::KIND_URL, required: true, maxLength: 2048),
                ],
            ),
            new SectionType(
                type: Section::TYPE_GALLERY,
                label: 'Gallery',
                view: 'gallery',
                wrapperClasses: 'section-gallery',
                hiddenFields: ['content'],
                allowsImages: true,
                attributes: [
                    new SectionAttribute(handle: 'images', label: 'Images', kind: SectionAttribute::KIND_IMAGES),
                ],
            ),
        ];
    }

    public static function get(int $type): null|SectionType
    {
        foreach (self::all() as $definition) {
            if ($definition->type === $type) {
                return $definition;
            }
        }

        return null;
    }

    public static function exists(int $type): bool
    {
        return self::get($type) !== null;
    }
}
