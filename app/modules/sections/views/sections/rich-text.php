<?php declare(strict_types=1);

use app\modules\sections\Section;
use yii\bootstrap5\Html;

/** @var yii\web\View $this */
/** @var app\modules\sections\SectionType $type */
/** @var list<Section> $sections */

foreach ($sections as $section) {
    if ($section->name !== '') {
        echo Html::tag('h2', Html::encode($section->name));
    }

    echo $section->content;
}
