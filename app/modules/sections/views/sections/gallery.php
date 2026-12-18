<?php declare(strict_types=1);

use app\modules\media\Media;
use app\modules\sections\Section;
use yii\bootstrap5\Carousel;
use yii\bootstrap5\Html;

/** @var yii\web\View $this */
/** @var app\modules\sections\SectionType $type */
/** @var list<Section> $sections */

$items = [];
foreach ($sections as $section) {
    if ($section->name !== '') {
        echo Html::tag('h2', Html::encode($section->name), ['class' => 'mt-4 mb-3']);
    }

    foreach ($section->listAttribute('images') as $src) {
        $url = Media::resolve($src);
        if ($url === '') {
            continue;
        }

        $items[] = [
            'content' => Html::img($url, ['class' => 'd-block w-100', 'alt' => Html::encode($section->name)]),
        ];
    }
}

if ($items !== []) {
    echo Carousel::widget([
        'items' => $items,
        'options' => ['class' => 'mb-4'],
    ]);
}
