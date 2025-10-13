<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "Testing admin user...\n";

$admin = App\Models\AdminUser::where('email', 'admin@ridehub.com')->first();

if ($admin) {
    echo "Admin found: YES\n";
    echo "Email: " . $admin->email . "\n";
    echo "Password hash: " . substr($admin->password, 0, 20) . "...\n";
    echo "Is active: " . ($admin->is_active ? 'YES' : 'NO') . "\n";
    echo "Password verification: " . (Hash::check('admin123', $admin->password) ? 'SUCCESS' : 'FAILED') . "\n";
} else {
    echo "Admin not found\n";
}
