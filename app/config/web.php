<?php declare(strict_types=1);

use app\controllers\PagesDefaultController;
use app\modules\admin\Module as AdminModule;
use app\modules\guestbook\Module as GuestbookModule;
use app\modules\media\Module as MediaModule;
use app\modules\sections\Module as SectionsModule;
use app\modules\user\Module;
use yii\helpers\ArrayHelper;
use yii\symfonymailer\Mailer;
use yii2\ext\rbac\Module as RbacModule;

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
    'defaultRoute' => 'guestbook/guest-book/create',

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
        'authManager' => [
            'class' => 'yii\rbac\DbManager',
            'defaultRoles' => ['user'],
        ],
        'mailer' => [
            'class' => Mailer::class,
            'viewPath' => '@app/mail',
            // In debug mode the letters are written to @runtime/mail instead of being sent.
            'useFileTransport' => YII_DEBUG,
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
                    // Request bodies and cookies carry passwords, session ids and reset tokens.
                    'logVars' => [],
                ],
            ],
        ],
        'db' => $db,
        'urlManager' => [
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            'rules' => [
                '' => 'guestbook/guest-book/create',
                'guest-book' => 'guestbook/guest-book/index',
                'guest-book/index' => 'guestbook/guest-book/index',
                'guest-book/view/<id:\d+>' => 'guestbook/guest-book/view',
                'guest-book/update/<id:\d+>' => 'guestbook/guest-book/update',
                'guest-book/delete' => 'guestbook/guest-book/delete',
                'guest-book/download/<id:\d+>' => 'guestbook/guest-book/download',
                'login' => 'user/default/login',
                'logout' => 'user/default/logout',
                'signup' => 'user/signup/index',
                'signup/sent' => 'user/signup/sent',
                'signup/confirm' => 'user/signup/confirm',
                'password-reset-request' => 'user/password-reset/request',
                'password-reset' => 'user/password-reset/reset',
                'pages' => 'pages/default/index',
                'pages/create' => 'pages/default/create',
                'pages/<id:\d+>/edit' => 'pages/default/update',
                'pages/<id:\d+>/delete' => 'pages/default/delete',
                'page/<url:[a-zA-Z0-9\-_]+>' => 'pages/default/view',
                'admin' => 'admin/dashboard/index',
                'admin/page/<id:\d+>/edit' => 'admin/page/update',
                'admin/guest-book/<id:\d+>/edit' => 'admin/guestbook/update',
            ],
        ],
        'assetManager' => [
 
            // 'linkAssets' => true, // For symlinks
    
        ],
    ],
    'modules' => [
        'user' => [
            'class' => Module::class,
            'enableRegistration' => true,
        ],
        'pages' => [
            'class' => \ZakharovAndrew\pages\Module::class,
            'bootstrapVersion' => 5,
            'showTitle' => true,
            // The vendor controller stores og_image as a plain URL string; swap it for the
            // app controller whose create/update use the FilePond upload (shared with admin).
            'controllerMap' => [
                'default' => PagesDefaultController::class,
            ],
        ],
        'admin' => [
            'class' => AdminModule::class,
            // The layout of the admin module is inherited by every controller of the
            // module and of its submodules, including the RBAC screens.
            'layout' => 'admin',
            'modules' => [
                'rbac' => [
                    'class' => RbacModule::class,
                ],
            ],
        ],
        'guestbook' => [
            'class' => GuestbookModule::class,
        ],
        'sections' => [
            'class' => SectionsModule::class,
        ],
        'media' => [
            'class' => MediaModule::class,
        ],
    ],
    'params' => $params,
];

if (YII_ENV_DEV) {
    // configuration adjustments for 'dev' environment
    $config = ArrayHelper::merge($config, require __DIR__ . '/debug.php');

    $config['bootstrap'][] = 'gii';
    $config['modules']['gii'] = [
        'class' => 'yii\gii\Module',
        // uncomment the following to add your IP if you are not connecting from localhost.
        // 'allowedIPs' => ['127.0.0.1', '::1'],
    ];
}

return $config;
