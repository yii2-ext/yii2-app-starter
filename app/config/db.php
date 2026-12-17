<?php declare(strict_types=1);

use app\components\SqliteConnection;

return [
    'class' => SqliteConnection::class,
    'dsn' => 'sqlite:@app/db/site.sqlite', // SQlite
    'charset' => 'utf8',
];
