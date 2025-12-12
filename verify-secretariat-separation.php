<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== VERIFIKASI PEMISAHAN DATA ===\n\n";

// Check Profil Lembaga (type = institution)
$institutions = App\Models\Profile::where('type', 'institution')->get();
echo "📋 PROFIL LEMBAGA (type = institution):\n";
echo "   Total: " . $institutions->count() . " data\n";
foreach ($institutions as $profile) {
    echo "   - {$profile->name}\n";
}

echo "\n";

// Check Struktur Organisasi (type = structure)
$structures = App\Models\Profile::where('type', 'structure')->get();
echo "🏢 STRUKTUR ORGANISASI (type = structure):\n";
echo "   Total: " . $structures->count() . " data\n";
foreach ($structures as $profile) {
    echo "   - {$profile->name}\n";
}

echo "\n";

// Check Profil Sekretariat (type = secretariat)
$secretariats = App\Models\Profile::where('type', 'secretariat')->get();
echo "👥 PROFIL SEKRETARIAT (type = secretariat):\n";
echo "   Total: " . $secretariats->count() . " data\n";
if ($secretariats->count() > 0) {
    foreach ($secretariats as $profile) {
        echo "   - {$profile->name}\n";
        echo "     Email: {$profile->email}\n";
        echo "     Phone: {$profile->phone}\n";
        echo "     Address: " . Str::limit($profile->address, 50) . "\n";
    }
} else {
    echo "   (Belum ada data - silakan tambah melalui menu Profil Sekretariat)\n";
}

echo "\n=== VERIFIKASI SELESAI ===\n";
