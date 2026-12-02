
<?php

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';

try {
    $request = Request::capture();

    $kernel = $app->make(
        Illuminate\Contracts\Http\Kernel::class
    );

    $response = $kernel->handle($request);

    header('Content-Type: text/plain');

    echo "HTTP STATUS: " . $response->getStatusCode() . "\n";
    echo "CONTENT LENGTH: " . strlen($response->getContent()) . "\n";
    echo "CONTENT:\n";
    echo substr($response->getContent(), 0, 3000);

    $kernel->terminate($request, $response);

} catch (\Throwable $e) {
    http_response_code(500);

    echo "ERROR: " . $e->getMessage() . "\n";
    echo $e->getFile() . ':' . $e->getLine();
}