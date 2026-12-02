
<?php

use Illuminate\Http\Request;
use Illuminate\Contracts\Http\Kernel;

try {
    require __DIR__ . '/../vendor/autoload.php';

    $app = require __DIR__ . '/../bootstrap/app.php';

    $kernel = $app->make(Kernel::class);

    $request = Request::capture();

    $response = $kernel->handle($request);

    $content = $response->getContent();

    header('Content-Type: application/json');

    echo json_encode([
        'status' => $response->getStatusCode(),
        'environment' => $app->environment(),
        'app_key_exists' => !empty(config('app.key')),
        'content_length' => is_string($content) ? strlen($content) : null,
        'content_preview' => is_string($content)
            ? substr($content, 0, 1000)
            : null,
    ], JSON_PRETTY_PRINT);

    $kernel->terminate($request, $response);

} catch (\Throwable $e) {
    http_response_code(500);
    header('Content-Type: application/json');

    echo json_encode([
        'error' => $e->getMessage(),
        'file' => $e->getFile(),
        'line' => $e->getLine(),
    ], JSON_PRETTY_PRINT);
}
