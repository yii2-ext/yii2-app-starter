<?php declare(strict_types=1);

use yii\db\Migration;

class m261214_140718_add_file_and_time_to_guestbook_table extends Migration
{
    public function safeUp(): void
    {
        $this->addColumn('guestbook', 'time', $this->string(8));
        $this->addColumn('guestbook', 'file', $this->string(255));
    }

    public function safeDown(): void
    {
        $this->dropColumn('guestbook', 'file');
        $this->dropColumn('guestbook', 'time');
    }
}
