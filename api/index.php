<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

// Vercel filesystem bersifat read-only kecuali /tmp: arahkan storage Laravel ke sana.
$storagePath = '/tmp/laravel';
foreach (['app/public', 'framework/cache/data', 'framework/sessions', 'framework/views', 'logs'] as $dir) {
    @mkdir($storagePath.'/'.$dir, 0777, true);
}

require __DIR__.'/../vendor/autoload.php';

/** @var Application $app */
$app = require_once __DIR__.'/../bootstrap/app.php';
$app->useStoragePath($storagePath);

$app->handleRequest(Request::capture());
