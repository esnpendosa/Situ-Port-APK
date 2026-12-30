<?php
/**
 * Console application configuration (php yii ...).
 */

require_once __DIR__ . '/bootstrap.php';

$params = require __DIR__ . '/params.php';
$db = require __DIR__ . '/db.php';

return [
    'id' => 'portforge-console',
    'basePath' => dirname(__DIR__),
    'controllerNamespace' => 'app\\commands',
    'aliases' => [
        '@webroot' => dirname(__DIR__),
        '@web' => '',
    ],
    'components' => [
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
