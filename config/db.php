<?php
/**
 * MySQL connection.
 *
 * Edit the defaults below for shared hosting / VPS, or set the
 * PORTFORGE_DB_* environment variables (recommended on VPS).
 */

$env = static function (string $key, string $default): string {
    $v = getenv($key);
    return ($v === false || $v === '') ? $default : $v;
};

return [
    'class' => yii\db\Connection::class,
    'dsn' => $env('PORTFORGE_DB_DSN', 'mysql:host=127.0.0.1;port=3306;dbname=portforge;charset=utf8mb4'),
    'username' => $env('PORTFORGE_DB_USER', 'root'),
    'password' => $env('PORTFORGE_DB_PASS', ''),
    'charset' => 'utf8mb4',
    'enableSchemaCache' => !YII_DEBUG,
    'schemaCacheDuration' => 3600,
    'schemaCache' => 'cache',
];
