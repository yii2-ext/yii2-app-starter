<?php

declare(strict_types=1);

use Rector\Config\RectorConfig;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->import(__DIR__ . '/vendor/php-forge/coding-standard/src/rector-83.php');

    $rectorConfig->paths([
        __DIR__ . '/app/assets',
        __DIR__ . '/app/commands',
        __DIR__ . '/app/components',
        __DIR__ . '/app/config',
        __DIR__ . '/app/controllers',
        __DIR__ . '/app/migrations',
        __DIR__ . '/app/models',
        __DIR__ . '/app/modules',
        __DIR__ . '/app/widgets',
        __DIR__ . '/public_html/index.php',
    ]);

    $rectorConfig->skip([
        // Views and mail templates mix PHP with markup.
        __DIR__ . '/app/views',
        __DIR__ . '/app/modules/user/views',
        __DIR__ . '/app/modules/admin/views',
        __DIR__ . '/app/modules/guestbook/views',
        __DIR__ . '/app/modules/media/views',
        __DIR__ . '/app/modules/sections/views',
        __DIR__ . '/app/mail',
    ]);
};
