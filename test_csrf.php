<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "Testing CSRF token generation...\n";

$request = request();
echo "Request session exists: " . ($request->hasSession() ? 'YES' : 'NO') . "\n";
echo "CSRF Token: '" . csrf_token() . "'\n";
echo "CSRF Field: " . csrf_field() . "\n";

// Test with session started
session_start();
echo "\nAfter session_start():\n";
echo "CSRF Token: '" . csrf_token() . "'\n";
echo "CSRF Field: " . csrf_field() . "\n";
