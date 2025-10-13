<?php

require_once 'vendor/autoload.php';

use Illuminate\Support\Facades\DB;

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

try {
    $tables = DB::select("SHOW TABLES LIKE 'sessions'");
    if (count($tables) > 0) {
        echo "Sessions table exists\n";
    } else {
        echo "Sessions table does not exist\n";
    }

    // Also check if we can query the sessions table
    $count = DB::table('sessions')->count();
    echo "Sessions table has $count records\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
