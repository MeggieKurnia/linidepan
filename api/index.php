<?php

header('Content-Type: application/json');

try {
    require __DIR__ . '/../vendor/autoload.php';

    $app = require_once __DIR__ . '/../bootstrap/app.php';

    echo json_encode([
        'autoload' => 'OK',
        'bootstrap' => 'OK',
        'app_class' => get_class($app),
    ], JSON_PRETTY_PRINT);

} catch (\Throwable $e) {
    http_response_code(500);

    echo json_encode([
        'error' => $e->getMessage(),
        'file' => $e->getFile(),
        'line' => $e->getLine(),
        'trace' => $e->getTraceAsString(),
    ], JSON_PRETTY_PRINT);
}