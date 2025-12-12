<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== CEK SEMUA DATA PROFILES ===\n\n";

$allProfiles = App\Models\Profile::all();

echo "Total semua data: " . $allProfiles->count() . "\n\n";

if ($allProfiles->count() > 0) {
    foreach ($allProfiles as $profile) {
        echo "ID: {$profile->id}\n";
        echo "Nama: {$profile->name}\n";
        echo "Type: {$profile->type}\n";
        echo "Email: {$profile->email}\n";
        echo "Phone: {$profile->phone}\n";
        echo "Address: {$profile->address}\n";
        echo "---\n";
    }
} else {
    echo "Tidak ada data sama sekali.\n";
}

echo "\n=== SELESAI ===\n";
