<?php
/**
 * PortForge — web entry script (document root = project root).
 * Works on Laragon/Apache virtual hosts, shared hosting and `php -S`.
 *
 * Debug mode is enabled automatically on localhost / *.local / *.test hosts.
 * On a live domain it is off unless the PORTFORGE_DEBUG=1 environment
 * variable is set.
 */

$pfHost  = strtolower((string) ($_SERVER['HTTP_HOST'] ?? ''));
$pfDebug = getenv('PORTFORGE_DEBUG');
if ($pfDebug === false || $pfDebug === '') {
    $pfDebug = (bool) preg_match('/(^|\.)(localhost|local|test)(:\d+)?$|^127\.0\.0\.1(:\d+)?$/i', $pfHost);
} else {
    $pfDebug = in_array(strtolower((string) $pfDebug), ['1', 'true', 'on', 'yes'], true);
}

defined('YII_DEBUG') or define('YII_DEBUG', $pfDebug);
defined('YII_ENV') or define('YII_ENV', YII_DEBUG ? 'dev' : 'prod');
unset($pfHost, $pfDebug);

require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/vendor/yiisoft/yii2/Yii.php';

$config = require __DIR__ . '/config/web.php';

(new yii\web\Application($config))->run();
