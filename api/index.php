
<?php

echo "STEP 1: PHP masuk<br>";
flush();

require __DIR__ . '/../vendor/autoload.php';

echo "STEP 2: Vendor OK<br>";
flush();
if (!is_dir('/tmp/laravel-storage/logs')) {
    mkdir('/tmp/laravel-storage/logs', 0775, true);
}
$app = require __DIR__ . '/../bootstrap/app.php';

echo "STEP 3: Laravel bootstrap OK<br>";
flush();

try {
    $request = Illuminate\Http\Request::capture();

    echo "STEP 4: Request captured<br>";
    flush();

    $response = $app->handleRequest($request);

    echo "STEP 5: Response selesai<br>";
    flush();

} catch (\Throwable $e) {
    echo "<pre>";
    echo $e->getMessage() . "\n";
    echo $e->getFile() . ':' . $e->getLine();
    echo "\n" . $e->getTraceAsString();
    echo "</pre>";
}
