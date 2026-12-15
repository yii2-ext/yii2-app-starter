<?php

declare(strict_types=1);

use yii\debug\Module;

// Captures console commands as well, into the same history the Web debugger reads.
if (!YII_ENV_DEV) {
    return [];
}

return [
    'bootstrap' => ['debug'],
    'modules' => [
        'debug' => [
            'class' => Module::class,
            'dataPath' => '@runtime/debug',
        ],
    ],
];
