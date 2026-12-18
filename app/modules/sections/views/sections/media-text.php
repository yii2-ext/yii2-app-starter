<?php declare(strict_types=1);

use app\modules\media\Media;
use app\modules\sections\Section;
use yii\bootstrap5\Html;

/** @var yii\web\View $this */
/** @var app\modules\sections\SectionType $type */
/** @var list<Section> $sections */

foreach ($sections as $section) {
    $image = Media::resolve($section->textAttribute('image'));

    echo Html::beginTag('div', ['class' => 'row align-items-center g-4 py-4']);

    if ($image !== '') {
        echo Html::beginTag('div', ['class' => 'col-md-6']);
        echo Html::img($image, ['class' => 'img-fluid rounded', 'alt' => Html::encode($section->name)]);
        echo Html::endTag('div');
    }

    echo Html::beginTag('div', ['class' => $image === '' ? 'col-12' : 'col-md-6']);

    if ($section->name !== '') {
        echo Html::tag('h2', Html::encode($section->name));
    }

    echo $section->content;

    echo Html::endTag('div');
    echo Html::endTag('div');
}
