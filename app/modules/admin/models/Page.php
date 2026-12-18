<?php declare(strict_types=1);

namespace app\modules\admin\models;

use Yii;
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
                'extensions' => ['jpg', 'jpeg', 'png', 'webp', 'gif'],
                'mimeTypes' => ['image/jpeg', 'image/png', 'image/webp', 'image/gif'],
                'maxSize' => 2000000,
            ],
            [['ogImageCrop'], 'string'],
        ]);
    }

    public function attributeLabels(): array
    {
        return array_merge(parent::attributeLabels(), [
            'title' => Yii::t('app', 'Title'),
            'url' => Yii::t('app', 'Address (url)'),
            'content' => Yii::t('app', 'Content'),
            'create_at' => Yii::t('app', 'Created'),
            'meta_title' => Yii::t('app', 'Meta Title'),
            'meta_description' => Yii::t('app', 'Meta Description'),
            'meta_keywords' => Yii::t('app', 'Meta Keywords'),
            'og_title' => Yii::t('app', 'OG Title'),
            'og_description' => Yii::t('app', 'OG Description'),
            'og_image' => Yii::t('app', 'OG Image'),
            'ogImageUpload' => Yii::t('app', 'Social media image (OpenGraph)'),
            'ogImageCrop' => Yii::t('app', 'Crop'),
        ]);
    }
}