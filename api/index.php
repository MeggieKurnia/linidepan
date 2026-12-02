
<?php

use Illuminate\Http\Request;

header('Content-Type: application/json');

try {
    require __DIR__ . '/../vendor/autoload.php';

    $app = require_once __DIR__ . '/../bootstrap/app.php';

    $kernel = $app->make(
        Illuminate\Contracts\Console\Kernel::class
    );

    $kernel->bootstrap();

    echo json_encode([
        'status' => 'bootstrap_ok',
        'app_key_exists' => !empty(config('app.key')),
        'app_env' => config('app.env'),
        'debug' => config('app.debug'),
    ], JSON_PRETTY_PRINT);

} catch (\Throwable $e) {
    http_response_code(500);

    echo json_encode([
        'error' => $e->getMessage(),
        'file' => $e->getFile(),
        'line' => $e->getLine(),
    ], JSON_PRETTY_PRINT);
}
