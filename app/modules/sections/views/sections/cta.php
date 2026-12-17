<?php declare(strict_types=1);

use app\modules\sections\Section;
use yii\bootstrap5\Html;
use yii2\ext\ui\widgets\Button;
use yii2\ext\ui\widgets\Card;

/** @var yii\web\View $this */
/** @var app\modules\sections\SectionType $type */
/** @var list<Section> $sections */

foreach ($sections as $section) {
    $buttonLabel = $section->textAttribute('button_label');
    $buttonUrl = $section->textAttribute('button_url');

    echo Card::widget([
        'title' => Html::encode($section->name),
        'content' => $section->content,
        'footer' => $buttonLabel !== '' && $buttonUrl !== ''
            ? Button::widget(['label' => Html::encode($buttonLabel), 'url' => $buttonUrl])
            : null,
        'options' => ['class' => 'my-4'],
    ]);
}
