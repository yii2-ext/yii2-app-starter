<?php declare(strict_types=1);

$params = require __DIR__ . '/params.php';
$db = require __DIR__ . '/db.php';

$config = [
    'id' => 'basic',
    'name' => 'Интернет-приемная',
    'language' => 'ru-RU',
    'sourceLanguage' => 'en-US',
    'basePath' => dirname(__DIR__),
    'bootstrap' => ['log'],
    'aliases' => [
        '@app' => dirname(__DIR__),
        '@runtime' => dirname(__DIR__) . '/runtime',
        '@vendor' => dirname(__DIR__, 2) . '/vendor',
        '@webroot' => dirname(__DIR__, 2) . '/public_html',
        '@npm' => dirname(__DIR__, 2) . '/node_modules',
        '@bower' => '@npm',
    ],
    'defaultRoute' => 'guest-book/create',

    'components' => [
        'request' => [
            'cookieValidationKey' => 'QIHFE45Q3yCtRo3M8bfWhEchedYWcycD',
            'parsers' => [
                'application/json' => 'yii\web\JsonParser',
            ]
        ],
        'cache' => [
            'class' => 'yii\caching\FileCache',
        ],
        'user' => [
            'identityClass' => 'app\modules\user\models\User',
            'enableAutoLogin' => true,
            'loginUrl' => ['/user/default/login'],
        ],
        'errorHandler' => [
            'errorAction' => 'site/error',
        ],
        'i18n' => [
            'translations' => [
                'app*' => [
                    'class' => 'yii\i18n\PhpMessageSource',
                    'basePath' => '@app/messages',
                    'sourceLanguage' => 'en-US',
                    'fileMap' => [
                        'app' => 'app.php',
                    ],
                ],
            ],
        ],

        'log' => [
            'traceLevel' => YII_DEBUG ? 3 : 0,
            'targets' => [
                [
                    'class' => 'yii\log\FileTarget',
                    'levels' => ['error', 'warning'],
                ],
            ],
        ],
        'db' => $db,
        'urlManager' => [
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            'rules' => [
                '' => 'guest-book/create',
                'guest-book/view/<id:\d+>' => 'guest-book/view',
                'guest-book/update/<id:\d+>' => 'guest-book/update',
                'guest-book/download/<id:\d+>' => 'guest-book/download',
                'login' => 'user/default/login',
                'logout' => 'user/default/logout',
                'pages' => 'pages/default/index',
                'pages/create' => 'pages/default/create',
                'pages/<id:\d+>/edit' => 'pages/default/update',
                'pages/<id:\d+>/delete' => 'pages/default/delete',
                'page/<url:[a-zA-Z0-9\-_]+>' => 'pages/default/view',
            ],
        ],
        'assetManager' => [
 
            // 'linkAssets' => true, // For symlinks
    
        ],
    ],
    'modules' => [
        'user' => [
            'class' => \app\modules\user\Module::class,
        ],
        'pages' => [
            'class' => \ZakharovAndrew\pages\Module::class,
            'bootstrapVersion' => 5,
            'showTitle' => true,
        ],
    ],
    'params' => $params,
];

if (YII_ENV_DEV) {
    // configuration adjustments for 'dev' environment
    $config['bootstrap'][] = 'debug';
    $config['modules']['debug'] = [
        'class' => 'yii\debug\Module',
        // uncomment the following to add your IP if you are not connecting from localhost.
        //'allowedIPs' => ['127.0.0.1', '::1'],
    ];

    $config['bootstrap'][] = 'gii';
    $config['modules']['gii'] = [
        'class' => 'yii\gii\Module',
        // uncomment the following to add your IP if you are not connecting from localhost.
        //'allowedIPs' => ['127.0.0.1', '::1'],
    ];
}

return $config;
