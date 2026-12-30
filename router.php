<?php
/**
 * Router for PHP's built-in server:
 *   php -S 127.0.0.1:8080 router.php
 *
 * Mirrors the .htaccess rules so `php -S` also refuses to serve application
 * internals (config, views, vendor, SQL dumps, dotfiles, …).
 */

$path = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/');
$path = '/' . ltrim(str_replace('\\', '/', $path), '/');

$blockedDirs = ['config', 'commands', 'components', 'controllers', 'migrations', 'models', 'views', 'runtime', 'vendor', 'tests', 'install'];
$blockedFiles = ['CLAUDE.md', 'README.md', 'composer.json', 'composer.lock', 'yii', 'yii.bat', 'router.php'];

$isBlocked = preg_match('#^/(' . implode('|', $blockedDirs) . ')(/|$)#i', $path)
    || preg_match('#^/(' . implode('|', array_map(static fn ($f) => preg_quote($f, '#'), $blockedFiles)) . ')$#i', $path)
    || preg_match('#/\.#', $path); // dotfiles / dot-directories

if ($isBlocked) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    echo 'Forbidden';
    return true;
}

$file = __DIR__ . $path;
if ($path !== '/' && is_file($file)) {
    return false; // let the built-in server serve static files (css, js, svg, zip…)
}

// Make Yii believe it was invoked through /index.php so pretty URLs work.
$_SERVER['SCRIPT_NAME'] = '/index.php';
$_SERVER['SCRIPT_FILENAME'] = __DIR__ . '/index.php';
$_SERVER['PHP_SELF'] = '/index.php';

require __DIR__ . '/index.php';
