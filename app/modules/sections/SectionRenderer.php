<?php declare(strict_types=1);

namespace app\modules\sections;

use yii\base\Widget;
use yii\bootstrap5\Html;

/**
 * Renders the ordered stack of the published sections of a page. Consecutive sections sharing one
 * type are grouped and passed to that type's view file together in a single render
 * call. A page with no sections renders its legacy {@see $fallback} content unchanged.
 */
class SectionRenderer extends Widget
{
    /**
     * @var int The page whose sections are rendered.
     */
    public int $pageId = 0;

    /**
     * @var string Raw legacy `pages.content` HTML, emitted verbatim when the page has no sections.
     */
    public string $fallback = '';

    public function run(): string
    {
        $sections = Section::find()
            ->where(['page_id' => $this->pageId, 'status' => Section::STATUS_PUBLISHED])
            ->orderBy(['position' => SORT_ASC])
            ->all();

        if ($sections === []) {
            return $this->fallback;
        }

        $html = '';
        $group = [];

        foreach ($sections as $section) {
            if ($group !== [] && $group[0]->type !== $section->type) {
                $html .= $this->renderGroup($group);
                $group = [];
            }
            $group[] = $section;
        }

        $html .= $this->renderGroup($group);

        return $html;
    }

    /**
     * Renders one group of consecutive same-type sections through the type's view file,
     * wrapped in the type's wrapper div. A group whose type is not registered is skipped.
     *
     * @param list<Section> $group
     */
    private function renderGroup(array $group): string
    {
        $type = SectionTypes::get($group[0]->type);
        if ($type === null) {
            return '';
        }

        $options = ['class' => $type->wrapperClasses];
        if (count($group) === 1 && $group[0]->slug !== '') {
            $options['id'] = $group[0]->slug;
        }

        $content = $this->getView()->render(
            '@app/modules/sections/views/sections/' . $type->view,
            ['type' => $type, 'sections' => $group],
        );

        return Html::tag('div', $content, $options) . "\n";
    }
}
