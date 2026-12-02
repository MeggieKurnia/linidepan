<?php

header('Content-Type: application/json');

$vendor = __DIR__ . '/../vendor';

echo json_encode([
    'vendor_exists' => is_dir($vendor),
    'autoload_exists' => file_exists($vendor . '/autoload.php'),
    'laravel_exists' => file_exists(
        $vendor . '/laravel/framework/src/Illuminate/Foundation/Application.php'
    ),
    'vendor_path' => $vendor,
]);