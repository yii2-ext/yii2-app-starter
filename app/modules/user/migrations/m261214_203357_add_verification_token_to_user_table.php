<?php declare(strict_types=1);

use yii\db\Migration;

/**
 * Adds the email confirmation token used by the registration flow.
 */
class m261214_203357_add_verification_token_to_user_table extends Migration
{
    public function safeUp(): void
    {
        $this->addColumn('{{%user}}', 'verification_token', $this->string());
        // SQLite cannot add a column with a UNIQUE constraint, so the uniqueness comes from a separate index.
        $this->createIndex('idx-user-verification_token', '{{%user}}', 'verification_token', true);
    }

    public function safeDown(): void
    {
        $this->dropIndex('idx-user-verification_token', '{{%user}}');
        $this->dropColumn('{{%user}}', 'verification_token');
    }
}
