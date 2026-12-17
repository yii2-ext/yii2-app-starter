<?php declare(strict_types=1);

namespace app\components;

use yii\db\Connection;

/**
 * Database connection that turns on SQLite foreign key enforcement, so the
 * ON DELETE CASCADE of the schema actually cascades.
 */
class SqliteConnection extends Connection
{
    public function open(): void
    {
        parent::open();

        if ($this->pdo !== null && str_starts_with($this->dsn, 'sqlite:')) {
            $this->pdo->exec('PRAGMA foreign_keys = ON');
        }
    }
}
