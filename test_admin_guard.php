<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\Auth;

echo "Testing admin guard login...\n";

$admin = App\Models\AdminUser::where('email', 'admin@ridehub.com')->first();

if ($admin) {
    Auth::guard('admin')->login($admin);
    echo "Admin login successful: " . (Auth::guard('admin')->check() ? 'YES' : 'NO') . "\n";
    echo "Admin user: " . Auth::guard('admin')->user()->email . "\n";
} else {
    echo "Admin not found\n";
}
