<?php declare(strict_types=1);

use yii\db\Migration;

/**
 * Adds the publication status to page sections.
 */
class m261217_020000_add_status_to_page_sections_table extends Migration
{
    public function safeUp(): bool
    {
        $this->addColumn('{{%page_sections}}', 'status', $this->integer()->notNull()->defaultValue(1));

        return true;
    }

    public function safeDown(): bool
    {
        $this->dropColumn('{{%page_sections}}', 'status');

        return true;
    }
}
