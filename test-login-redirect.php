<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== TESTING LOGIN REDIRECT CONFIGURATION ===\n\n";

// 1. Check Fortify config
echo "1. FORTIFY CONFIG:\n";
echo str_repeat("-", 50) . "\n";

$fortifyHome = config('fortify.home');
echo "Fortify Home Path: {$fortifyHome}\n";

if ($fortifyHome === '/home') {
    echo "⚠️  WARNING: Still using default /home path\n";
} else {
    echo "✓ Using custom home path\n";
}

echo "\n";

// 2. Check if routes exist
echo "2. CHECKING ROUTES:\n";
echo str_repeat("-", 50) . "\n";

$routes = [
    'dashboard' => '/dashboard',
    'anggota.dashboard' => '/anggota/dashboard',
    'home.redirect' => '/home',
];

foreach ($routes as $name => $path) {
    try {
        $url = route($name);
        echo "✓ Route '{$name}' exists: {$url}\n";
    } catch (\Exception $e) {
        echo "✗ Route '{$name}' NOT FOUND\n";
    }
}

echo "\n";

// 3. Check users
echo "3. CHECKING USERS:\n";
echo str_repeat("-", 50) . "\n";

$adminCount = App\Models\User::where('role', 'admin')->count();
$anggotaCount = App\Models\User::where('role', 'anggota')->count();

echo "Admin users: {$adminCount}\n";
echo "Anggota users: {$anggotaCount}\n";

if ($adminCount > 0) {
    $admin = App\Models\User::where('role', 'admin')->first();
    echo "\nSample Admin:\n";
    echo "  Email: {$admin->email}\n";
    echo "  Name: {$admin->name}\n";
    echo "  Role: {$admin->role}\n";
}

if ($anggotaCount > 0) {
    $anggota = App\Models\User::where('role', 'anggota')->first();
    echo "\nSample Anggota:\n";
    echo "  Email: {$anggota->email}\n";
    echo "  Name: {$anggota->name}\n";
    echo "  Role: {$anggota->role}\n";
}

echo "\n";

// 4. Test redirect logic
echo "4. TESTING REDIRECT LOGIC:\n";
echo str_repeat("-", 50) . "\n";

echo "If admin logs in:\n";
echo "  Should redirect to: " . route('dashboard') . "\n";

echo "\nIf anggota logs in:\n";
echo "  Should redirect to: " . route('anggota.dashboard') . "\n";

echo "\nIf accessing /home:\n";
echo "  - Not authenticated: redirect to /\n";
echo "  - Admin: redirect to " . route('dashboard') . "\n";
echo "  - Anggota: redirect to " . route('anggota.dashboard') . "\n";

echo "\n=== END OF TEST ===\n";
