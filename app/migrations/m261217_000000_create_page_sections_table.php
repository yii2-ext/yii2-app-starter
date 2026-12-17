<?php declare(strict_types=1);

use yii\db\Migration;

/**
 * Creates the ordered stack of typed content sections of a page.
 */
class m261217_000000_create_page_sections_table extends Migration
{
    public function safeUp(): bool
    {
        $this->createTable('{{%page_sections}}', [
            'id' => $this->primaryKey(),
            // Inline foreign key: the SQLite query builder does not support addForeignKey.
            'page_id' => $this->integer()->notNull()
                . ' REFERENCES pages (id) ON DELETE CASCADE',
            'position' => $this->integer()->notNull(),
            'type' => $this->integer()->notNull(),
            'name' => $this->string(255)->notNull()->defaultValue(''),
            'content' => $this->text()->notNull(),
            'slug' => $this->string(255)->notNull()->defaultValue(''),
            'attributes' => $this->json()->notNull(),
        ]);
        $this->createIndex('idx-page-sections-page-position', '{{%page_sections}}', ['page_id', 'position'], true);

        return true;
    }

    public function safeDown(): bool
    {
        $this->dropTable('{{%page_sections}}');

        return true;
    }
}
