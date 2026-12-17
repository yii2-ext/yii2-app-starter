<?php declare(strict_types=1);

use app\modules\sections\Section;
use yii\bootstrap5\Accordion;

/** @var yii\web\View $this */
/** @var app\modules\sections\SectionType $type */
/** @var list<Section> $sections */

$items = [];
foreach ($sections as $section) {
    $items[] = [
        'label' => $section->name,
        'content' => $section->content,
    ];
}

echo Accordion::widget([
    'items' => $items,
    'options' => ['class' => 'my-4'],
]);
