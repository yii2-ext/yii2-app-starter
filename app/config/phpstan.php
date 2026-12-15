<?php

declare(strict_types=1);

return [
    'params' => [
        'adminEmail' => 'admin@domain.com',
        'senderEmail' => 'noreply@domain.com',
        'senderName' => 'Project Name',
        'bsVersion' => '5.x',
        'user.passwordResetTokenExpire' => 3600,
        'user.passwordMinLength' => 8,
    ],
    'components' => [
        'db' => [
            'class' => yii\db\Connection::class,
        ],
        'request' => [
            'class' => yii\web\Request::class,
        ],
        'cache' => [
            'class' => yii\caching\FileCache::class,
        ],
        'user' => [
            'class' => yii\web\User::class,
            'identityClass' => app\modules\user\models\User::class,
        ],
        'errorHandler' => [
            'class' => yii\web\ErrorHandler::class,
        ],
        'log' => [
            'class' => yii\log\Dispatcher::class,
        ],
        'urlManager' => [
            'class' => yii\web\UrlManager::class,
        ],
        'assetManager' => [
            'class' => yii\web\AssetManager::class,
        ],
        'i18n' => [
            'class' => yii\i18n\I18N::class,
        ],
    ],
];
