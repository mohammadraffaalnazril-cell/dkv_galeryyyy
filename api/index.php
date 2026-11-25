<?php

/**
 * Vercel serverless entry for Laravel.
 * Filesystem is read-only except /tmp, so caches, logs, sessions,
 * and the SQLite database must live there before Laravel boots.
 */

$projectRoot = dirname(__DIR__);
chdir($projectRoot);

foreach ([
    '/tmp/storage/framework/cache/data',
    '/tmp/storage/framework/sessions',
    '/tmp/storage/framework/views',
    '/tmp/storage/logs',
    '/tmp/storage/app/public',
    '/tmp/bootstrap/cache',
] as $dir) {
    if (! is_dir($dir)) {
        mkdir($dir, 0777, true);
    }
}

$dbPath = '/tmp/database.sqlite';
if (! file_exists($dbPath)) {
    touch($dbPath);
}

define('LARAVEL_START', microtime(true));

require $projectRoot.'/vendor/autoload.php';

/** @var \Illuminate\Foundation\Application $app */
$app = require $projectRoot.'/bootstrap/app.php';

$app->useStoragePath('/tmp/storage');

$app->handleRequest(\Illuminate\Http\Request::capture());
