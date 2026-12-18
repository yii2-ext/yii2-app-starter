<?php declare(strict_types=1);

use yii\db\Migration;

/**
 * Creates the media library tables: one `media` row per physical file and one
 * `media_asset` row per attachment of a file to a section or a page.
 */
class m261218_090000_create_media_tables extends Migration
{
    public function safeUp(): bool
    {
        $this->createTable('{{%media}}', [
            'id' => $this->primaryKey(),
            'path' => $this->string(255)->notNull(),
            'name' => $this->string(255)->notNull(),
            'mime_type' => $this->string(100)->notNull(),
            'size' => $this->bigInteger()->notNull(),
            'width' => $this->integer(),
            'height' => $this->integer(),
            // Inline foreign keys: the SQLite query builder does not support addForeignKey.
            'created_by' => $this->integer() . ' REFERENCES user (id) ON DELETE SET NULL',
            'created_at' => $this->integer()->notNull(),
            'use_count' => $this->integer()->notNull()->defaultValue(0),
        ]);
        $this->createIndex('idx-media-path', '{{%media}}', 'path', true);

        $this->createTable('{{%media_asset}}', [
            'id' => $this->primaryKey(),
            'media_id' => $this->integer()->notNull()
                . ' REFERENCES media (id) ON DELETE CASCADE',
            'owner' => $this->string(20)->notNull(),
            'owner_id' => $this->integer()->notNull(),
            'attribute' => $this->string(255)->notNull()->defaultValue(''),
            'position' => $this->integer()->notNull()->defaultValue(0),
            'alt' => $this->string(255)->notNull()->defaultValue(''),
        ]);
        $this->createIndex('idx-media-asset-owner', '{{%media_asset}}', ['owner', 'owner_id']);
        $this->createIndex('idx-media-asset-media', '{{%media_asset}}', 'media_id');

        return true;
    }

    public function safeDown(): bool
    {
        // The child first for clarity; the media_asset rows die with their media rows anyway.
        $this->dropTable('{{%media_asset}}');
        $this->dropTable('{{%media}}');

        return true;
    }
}