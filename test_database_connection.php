<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

try {
    $pdo = DB::connection()->getPdo();
    echo "Database connection: SUCCESS\n";
    echo "Database name: " . DB::connection()->getDatabaseName() . "\n";

    // Check if sessions table exists
    $tables = DB::select("SHOW TABLES LIKE 'sessions'");
    if (count($tables) > 0) {
        echo "Sessions table: EXISTS\n";

        // Check if table has data
        $count = DB::table('sessions')->count();
        echo "Sessions count: " . $count . "\n";
    } else {
        echo "Sessions table: DOES NOT EXIST\n";
    }
} catch (Exception $e) {
    echo "Database connection: FAILED\n";
    echo "Error: " . $e->getMessage() . "\n";
}
