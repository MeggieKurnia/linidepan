
<?php

header('Content-Type: text/plain');

echo "STEP 1: PHP OK\n";

require __DIR__ . '/../vendor/autoload.php';

echo "STEP 2: Composer OK\n";

$app = require __DIR__ . '/../bootstrap/app.php';

echo "STEP 3: Laravel bootstrap OK\n";

echo "STEP 4: Environment: " . $app->environment() . "\n";

echo "STEP 5: Storage: " . $app->storagePath() . "\n";

echo "STEP 6: DONE\n";
