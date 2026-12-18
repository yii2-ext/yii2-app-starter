<?php

declare(strict_types=1);

/** @var \Symplify\EasyCodingStandard\Configuration\ECSConfigBuilder $ecsConfigBuilder */
$ecsConfigBuilder = require __DIR__ . '/vendor/php-forge/coding-standard/src/ecs-83.php';

return $ecsConfigBuilder
    ->withPaths([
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
    ])
    ->withSkip([
        // Views and mail templates mix PHP with markup, their indentation is owned by HTML.
        __DIR__ . '/app/views',
        __DIR__ . '/app/modules/user/views',
        __DIR__ . '/app/modules/admin/views',
        __DIR__ . '/app/modules/guestbook/views',
        __DIR__ . '/app/modules/media/views',
        __DIR__ . '/app/modules/sections/views',
        __DIR__ . '/app/mail',
        // Alphabetical member order breaks the reading order of a model: finders, then lifecycle, then helpers.
        \PhpCsFixer\Fixer\ClassNotation\OrderedClassElementsFixer::class,
        // Yii ActiveRecord models use @property-write and @property-read to describe magic properties.
        \PhpCsFixer\Fixer\Phpdoc\PhpdocNoAliasTagFixer::class,
    ]);
