<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;

// Update all existing users to admin role
$updated = DB::table('users')->update(['role' => 'admin']);

echo "✓ Updated {$updated} users to admin role\n";
echo "\nAll existing users are now admins!\n";
