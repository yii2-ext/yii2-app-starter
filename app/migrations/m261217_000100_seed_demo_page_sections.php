<?php declare(strict_types=1);

use yii\db\Migration;
use yii\db\Query;

/**
 * Seeds the demo page whose content is a stack of sections covering all six
 * declared section types, so a freshly migrated database shows the feature.
 */
class m261217_000100_seed_demo_page_sections extends Migration
{
    private const string DEMO_TITLE = 'Демо-страница';

    public function safeUp(): bool
    {
        $url = 'demo';
        $suffix = 2;
        while ((new Query())->from('{{%pages}}')->where(['url' => $url])->exists()) {
            $url = 'demo-' . $suffix++;
        }

        $this->insert('{{%pages}}', [
            'title' => self::DEMO_TITLE,
            'url' => $url,
            'content' => '',
        ]);
        $pageId = (int) $this->db->getLastInsertID();

        $sections = [
            [
                'position' => 1,
                'type' => 1,
                'name' => 'Добро пожаловать в интернет-приёмную',
                'content' => '<p>Пример страницы, собранной из типовых разделов.</p>',
                'slug' => 'demo-hero',
                'attributes' => ['image' => null, 'button_label' => 'Оставить обращение', 'button_url' => '/guest-book/create'],
            ],
            [
                'position' => 2,
                'type' => 2,
                'name' => 'Текстовый блок',
                'content' => '<p>Текстовые разделы несут произвольное содержимое страницы.</p>',
                'slug' => 'demo-rich-text',
                'attributes' => [],
            ],
            [
                'position' => 3,
                'type'  => 3,
                'name' => 'Наш офис',
                'content' => '<p>Текст рядом с изображением.</p>',
                'slug' => 'demo-media-text',
                'attributes' => ['image' => null],
            ],
            [
                'position' => 4,
                'type' => 4,
                'name' => 'Как оставить обращение?',
                'content' => '<p>Откройте форму обращения и заполните поля.</p>',
                'slug' => 'demo-accordion',
                'attributes' => [],
            ],
            [
                'position' => 5,
                'type' => 5,
                'name' => 'Нужна помощь?',
                'content' => '<p>Свяжитесь с нами через форму обращения.</p>',
                'slug' => 'demo-cta',
                'attributes' => ['button_label' => 'Открыть форму', 'button_url' => '/guest-book/create'],
            ],
            [
                'position' => 6,
                'type' => 6,
                'name' => 'Фотографии',
                'content' => '',
                'slug' => 'demo-gallery',
                'attributes' => ['images' => []],
            ],
        ];

        foreach ($sections as $section) {
            $this->insert('{{%page_sections}}', [
                'page_id' => $pageId,
                'position' => $section['position'],
                'type' => $section['type'],
                'name' => $section['name'],
                'content' => $section['content'],
                'slug' => $section['slug'],
                'attributes' => json_encode($section['attributes'], JSON_UNESCAPED_UNICODE),
            ]);
        }

        return true;
    }

    public function safeDown(): bool
    {
        $pageId = (new Query())
            ->select(['id'])
            ->from('{{%pages}}')
            ->where(['title' => self::DEMO_TITLE])
            ->scalar();

        if ($pageId !== false) {
            // Explicit deletion keeps the down correct even if FK enforcement were ever off.
            $this->delete('{{%page_sections}}', ['page_id' => $pageId]);
            $this->delete('{{%pages}}', ['id' => $pageId]);
        }

        return true;
    }
}
