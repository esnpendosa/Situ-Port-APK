<?php
/**
 * Console application configuration (php yii ...).
 */

require_once __DIR__ . '/bootstrap.php';

$params = require __DIR__ . '/params.php';
$db = require __DIR__ . '/db.php';
$languages = require __DIR__ . '/languages.php';

return [
    'id' => 'portforge-console',
    'basePath' => dirname(__DIR__),
    'controllerNamespace' => 'app\\commands',
    'language' => $languages['default'],
    'sourceLanguage' => 'en-US',
    'aliases' => [
        '@webroot' => dirname(__DIR__),
        '@web' => '',
    ],
    'components' => [
        'i18n' => [
            'translations' => [
                'app*' => [
                    'class' => yii\i18n\PhpMessageSource::class,
                    'basePath' => '@app/messages',
                    'sourceLanguage' => 'en-US',
                    'fileMap' => [
                        'app' => 'app.php',
                    ],
                ],
            ],
        ],
        'db' => $db,
        'cache' => [
            'class' => yii\caching\FileCache::class,
        ],
        'log' => [
            'targets' => [
                [
                    'class' => yii\log\FileTarget::class,
                    'levels' => ['error', 'warning'],
                ],
            ],
        ],
    ],
    'params' => $params,
];
