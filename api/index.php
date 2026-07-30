<?php

// 1. Buat struktur folder writable di /tmp Vercel
$tmpStorage = '/tmp/storage';
$tmpBootstrap = '/tmp/bootstrap/cache';

$dirs = [
    $tmpStorage . '/framework/views',
    $tmpStorage . '/framework/cache/data',
    $tmpStorage . '/framework/sessions',
    $tmpStorage . '/logs',
    $tmpBootstrap
];

foreach ($dirs as $dir) {
    if (!is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }
}

// 2. Paksa Laravel simpan cache bootstrap & config di /tmp
putenv("APP_SERVICES_CACHE={$tmpBootstrap}/services.php");
putenv("APP_PACKAGES_CACHE={$tmpBootstrap}/packages.php");
putenv("APP_CONFIG_CACHE={$tmpBootstrap}/config.php");
putenv("APP_ROUTES_CACHE={$tmpBootstrap}/routes.php");
putenv("APP_EVENTS_CACHE={$tmpBootstrap}/events.php");
putenv("VIEW_COMPILED_PATH={$tmpStorage}/framework/views");

// 3. Masuk ke index utama Laravel
require __DIR__ . '/../public/index.php';