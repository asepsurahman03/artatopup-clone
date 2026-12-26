<?php

// Vercel Serverless Entrypoint for Laravel 12
$tmpStorage = '/tmp/storage';
$tmpCache = '/tmp/bootstrap/cache';

$dirs = [
    $tmpStorage,
    $tmpStorage . '/app/public',
    $tmpStorage . '/framework/cache/data',
    $tmpStorage . '/framework/sessions',
    $tmpStorage . '/framework/views',
    $tmpStorage . '/logs',
    $tmpCache,
];

foreach ($dirs as $dir) {
    if (!is_dir($dir)) {
        @mkdir($dir, 0777, true);
    }
}

$envOverrides = [
    'APP_STORAGE' => $tmpStorage,
    'VIEW_COMPILED_PATH' => $tmpStorage . '/framework/views',
    'APP_SERVICES_CACHE' => $tmpCache . '/services.php',
    'APP_PACKAGES_CACHE' => $tmpCache . '/packages.php',
    'APP_CONFIG_CACHE' => $tmpCache . '/config.php',
    'APP_ROUTES_CACHE' => $tmpCache . '/routes-v7.php',
    'APP_EVENTS_CACHE' => $tmpCache . '/events.php',
    'SESSION_DRIVER' => 'cookie',
    'CACHE_STORE' => 'array',
    'LOG_CHANNEL' => 'stderr',
];

$tmpDb = '/tmp/database.sqlite';
$needsSeed = false;
if (!getenv('DB_HOST')) {
    $srcDb = __DIR__ . '/../database/database.sqlite';
    if (!file_exists($tmpDb)) {
        if (file_exists($srcDb)) {
            @copy($srcDb, $tmpDb);
        } else {
            @touch($tmpDb);
            $needsSeed = true;
        }
    }
    $envOverrides['DB_CONNECTION'] = 'sqlite';
    $envOverrides['DB_DATABASE'] = $tmpDb;
}

foreach ($envOverrides as $k => $v) {
    $_ENV[$k] = $v;
    $_SERVER[$k] = $v;
    putenv("{$k}={$v}");
}

if ($needsSeed) {
    require __DIR__ . '/../vendor/autoload.php';
    $app = require __DIR__ . '/../bootstrap/app.php';
    $app->useStoragePath($tmpStorage);
    $kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
    $kernel->call('migrate', ['--force' => true]);
    $kernel->call('db:seed', ['--force' => true]);
}

require __DIR__ . '/../public/index.php';
