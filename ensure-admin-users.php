<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;

echo "=== Ensuring Admin Users ===\n\n";

// Get all users
$users = User::all();

if ($users->isEmpty()) {
    echo "❌ No users found in database.\n";
    echo "   Please create first user manually.\n";
    exit;
}

echo "Found {$users->count()} user(s):\n\n";

foreach ($users as $user) {
    $currentRole = $user->role ?? 'not set';
    
    // If role is not set or is 'anggota', update to 'admin'
    if (!$user->role || $user->role === 'anggota') {
        $user->update(['role' => 'admin']);
        echo "✓ Updated: {$user->name} ({$user->email})\n";
        echo "  Role: {$currentRole} → admin\n\n";
    } else {
        echo "✓ Already admin: {$user->name} ({$user->email})\n";
        echo "  Role: {$user->role}\n\n";
    }
}

echo "\n=== Summary ===\n";
echo "All existing users are now ADMIN (full access).\n";
echo "\nTo create anggota users:\n";
echo "1. Login as admin\n";
echo "2. Go to Users → Manage Users\n";
echo "3. Click 'Tambah User'\n";
echo "4. Select role 'Anggota' for limited access\n";
