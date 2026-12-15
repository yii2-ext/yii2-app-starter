<?php declare(strict_types=1);

namespace app\modules\admin\models;

use ZakharovAndrew\pages\models\Pages;

/**
 * Admin-facing page model. The package model leaves title and content optional,
 * but the `pages` table requires them, so the panel adds the missing rules.
 */
class Page extends Pages
{
    public function rules(): array
    {
        return array_merge(parent::rules(), [
            [['title', 'content'], 'required'],
            [['title'], 'string', 'max' => 255],
        ]);
    }

    public function attributeLabels(): array
    {
        return array_merge(parent::attributeLabels(), [
            'title' => 'Заголовок',
            'url' => 'Адрес (url)',
            'content' => 'Содержимое',
            'create_at' => 'Создана',
            'meta_title' => 'Meta Title',
            'meta_description' => 'Meta Description',
            'meta_keywords' => 'Meta Keywords',
            'og_title' => 'OG Title',
            'og_description' => 'OG Description',
            'og_image' => 'OG Image',
        ]);
    }
}