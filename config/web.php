<?php
/**
 * Web application configuration.
 */

require_once __DIR__ . '/bootstrap.php';

$params = require __DIR__ . '/params.php';
$db = require __DIR__ . '/db.php';
$languages = require __DIR__ . '/languages.php';

$config = [
    'id' => 'portforge',
    'name' => 'PortForge',
    'basePath' => dirname(__DIR__),
    'bootstrap' => ['log'],
    'defaultRoute' => 'site/index',
    'language' => $languages['default'],
    'sourceLanguage' => 'en-US',
    'on beforeRequest' => static function (): void {
        \app\components\Site::applyLanguage();
    },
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
        'request' => [
            'cookieValidationKey' => 'c1f0a5d9b7e24c3a8f6d0b1e9a7c5d3f2e4b6a8c0d2f4e6a',
            'enableCsrfValidation' => true,
            'parsers' => [
                'application/json' => yii\web\JsonParser::class,
            ],
        ],
        'cache' => [
            'class' => yii\caching\FileCache::class,
        ],
        'user' => [
            'identityClass' => app\models\User::class,
            'enableAutoLogin' => true,
            'loginUrl' => ['/admin/login'],
            'identityCookie' => ['name' => '_portforge_identity', 'httpOnly' => true],
        ],
        'session' => [
            'name' => 'portforge_sid',
            'cookieParams' => ['httponly' => true, 'samesite' => 'Lax'],
        ],
        'errorHandler' => [
            'errorAction' => 'site/error',
        ],
        'log' => [
            'traceLevel' => YII_DEBUG ? 3 : 0,
            'targets' => [
                [
                    'class' => yii\log\FileTarget::class,
                    'levels' => ['error', 'warning'],
                ],
            ],
        ],
        'db' => $db,
        'assetManager' => [
            'basePath' => '@webroot/assets',
            'baseUrl' => '@web/assets',
            'appendTimestamp' => true,
        ],
        'urlManager' => [
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            'rules' => [
                '' => 'site/index',
                'admin/login' => 'admin/auth/login',
                'admin/logout' => 'admin/auth/logout',
                'admin' => 'admin/dashboard/index',
                'ports/page/<page:\d+>' => 'catalog/index',
                'ports' => 'catalog/index',
                'port/<slug:[a-z0-9\-]+>/comment' => 'port/comment',
                'port/<slug:[a-z0-9\-]+>' => 'port/view',
                'download/<port:\d+>/<link:\d+>' => 'download/gate',
                'go/<token:[a-f0-9]+>' => 'download/go',
                'api/ports' => 'api/ports',
                'api/rate' => 'api/rate',
                'api/comments' => 'api/comments',
                'api/ad-impression' => 'api/ad-impression',
                'ads/click/<id:\d+>' => 'ads/click',
                'sitemap.xml' => 'site/sitemap',
                'robots.txt' => 'site/robots',
                'subscribe' => 'site/subscribe',
                'language/<code:[a-z]{2}>' => 'site/language',
                'language' => 'site/language',
                '<slug:about|authors|guide|dmca|privacy|terms|disclaimer|contact|requests>' => 'site/page',
            ],
        ],
        'view' => [
            'defaultExtension' => 'php',
        ],
    ],
    'params' => $params,
];

return $config;
