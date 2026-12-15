<?php

declare(strict_types=1);

use yii\caching\FileCache;
use yii\db\Connection;
use yii\i18n\I18N;
use yii\log\Dispatcher;
use yii\web\AssetManager;
use yii\web\ErrorHandler;
use yii\web\Request;
use yii\web\UrlManager;
use yii\web\User;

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
            'class' => Connection::class,
        ],
        'request' => [
            'class' => Request::class,
        ],
        'cache' => [
            'class' => FileCache::class,
        ],
        'user' => [
            'class' => User::class,
            'identityClass' => app\modules\user\models\User::class,
        ],
        'errorHandler' => [
            'class' => ErrorHandler::class,
        ],
        'log' => [
            'class' => Dispatcher::class,
        ],
        'urlManager' => [
            'class' => UrlManager::class,
        ],
        'assetManager' => [
            'class' => AssetManager::class,
        ],
        'i18n' => [
            'class' => I18N::class,
        ],
    ],
];
