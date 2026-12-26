<?php

// Vercel only permits temporary writes. Keep all user data outside the function.
$temp = sys_get_temp_dir().'/darrif';
if (! is_dir($temp) && ! mkdir($temp, 0700, true) && ! is_dir($temp)) {
    throw new RuntimeException('Unable to initialize Laravel cache directory.');
}

foreach ([
    'APP_ENV' => 'production',
    'APP_DEBUG' => 'false',
    'LOG_CHANNEL' => 'stderr',
    'SESSION_DRIVER' => 'database',
    'SESSION_SECURE_COOKIE' => 'true',
    'CACHE_STORE' => 'database',
    'QUEUE_CONNECTION' => 'sync',
    'DARRIF_DATABASE_UPLOADS' => 'true',
    'VIEW_COMPILED_PATH' => $temp,
    'APP_SERVICES_CACHE' => $temp.'/services.php',
    'APP_PACKAGES_CACHE' => $temp.'/packages.php',
    'APP_CONFIG_CACHE' => $temp.'/config.php',
    'APP_ROUTES_CACHE' => $temp.'/routes.php',
    'APP_EVENTS_CACHE' => $temp.'/events.php',
] as $key => $value) {
    $_SERVER[$key] = $_ENV[$key] = $value;
}

if (! getenv('APP_KEY') || ! (getenv('DB_URL') ?: getenv('DATABASE_URL'))) {
    http_response_code(503);
    header('Cache-Control: no-store');
    error_log('DarRif requires APP_KEY and a PostgreSQL DATABASE_URL on Vercel.');
    exit('DarRif is awaiting deployment configuration.');
}

$_SERVER['DB_CONNECTION'] = 'pgsql';
$_SERVER['DB_URL'] = getenv('DB_URL') ?: getenv('DATABASE_URL');
$_SERVER['DB_SSLMODE'] = 'require';
$_SERVER['HTTPS'] = 'on';
$_SERVER['SCRIPT_NAME'] = '/index.php';
require __DIR__.'/../public/index.php';
