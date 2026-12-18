<?php declare(strict_types=1);

use app\modules\media\Media;
use app\modules\sections\Section;
use yii\bootstrap5\Html;
use yii2\ext\ui\widgets\Button;

/** @var yii\web\View $this */
/** @var app\modules\sections\SectionType $type */
/** @var list<Section> $sections */

foreach ($sections as $section) {
    $image = Media::resolve($section->textAttribute('image'));
    $buttonLabel = $section->textAttribute('button_label');
    $buttonUrl = $section->textAttribute('button_url');

    echo Html::beginTag('div', ['class' => 'row align-items-center g-4 py-4']);
    echo Html::beginTag('div', ['class' => $image === '' ? 'col-12' : 'col-md-7']);

    if ($section->name !== '') {
        echo Html::tag('h2', Html::encode($section->name));
    }

    echo $section->content;

    if ($buttonLabel !== '' && $buttonUrl !== '') {
        echo Button::widget([
            'label' => Html::encode($buttonLabel),
            'url' => $buttonUrl,
            'size' => 'lg',
            'options' => ['class' => 'mt-3'],
        ]);
    }

    echo Html::endTag('div');

    if ($image !== '') {
        echo Html::beginTag('div', ['class' => 'col-md-5']);
        echo Html::img($image, ['class' => 'img-fluid rounded', 'alt' => Html::encode($section->name)]);
        echo Html::endTag('div');
    }

    echo Html::endTag('div');
}
