<?php

use Symfony\Component\Console\Input\ArrayInput;

// Enable explicitly on the deployment that initializes the hosted database.
if (getenv('VERCEL_ENV') !== 'production' || getenv('DARRIF_MIGRATE') !== '1') {
    exit(0);
}

$url = getenv('DB_URL') ?: getenv('DATABASE_URL');
if (! getenv('APP_KEY') || ! in_array(parse_url((string) $url, PHP_URL_SCHEME), ['postgres', 'postgresql', 'pgsql'], true)) {
    throw new RuntimeException('Configure APP_KEY and a PostgreSQL connection before migrating.');
}

$_SERVER['DB_CONNECTION'] = 'pgsql';
$_SERVER['DB_URL'] = $url;
$_SERVER['APP_ENV'] = 'production';
$_SERVER['APP_DEBUG'] = 'false';
$_SERVER['LOG_CHANNEL'] = 'stderr';
$_SERVER['DB_SSLMODE'] = 'require';

require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
exit($app->handleCommand(new ArrayInput([
    'command' => 'migrate',
    '--force' => true,
])));
