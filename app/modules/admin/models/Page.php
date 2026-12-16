<?php declare(strict_types=1);

namespace app\modules\admin\models;

use yii\web\UploadedFile;
use ZakharovAndrew\pages\models\Pages;

/**
 * Admin-facing page model. The package model leaves title and content optional,
 * but the `pages` table requires them, so the panel adds the missing rules.
 */
class Page extends Pages
{
    /**
     * @var UploadedFile|null The newly uploaded Open Graph image. A kept seeded entry arrives here as a string until the controller replaces it with the upload.
     */
    public mixed $ogImageUpload = null;

    public null|string $ogImageCrop = null;

    public function attributes(): array
    {
        return array_merge(parent::attributes(), ['ogImageUpload', 'ogImageCrop']);
    }

    public function rules(): array
    {
        return array_merge(parent::rules(), [
            [['title', 'content'], 'required'],
            [['title'], 'string', 'max' => 255],
            [
                ['ogImageUpload'],
                'image',
                'extensions' => ['jpg', 'jpeg', 'png', 'webp'],
                'mimeTypes' => ['image/jpeg', 'image/png', 'image/webp'],
                'maxSize' => 2000000,
            ],
            [['ogImageCrop'], 'string'],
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
            'ogImageUpload' => 'Изображение для соцсетей (OpenGraph)',
            'ogImageCrop' => 'Обрезка',
        ]);
    }
}