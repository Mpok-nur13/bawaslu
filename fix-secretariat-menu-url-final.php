<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== FIX URL MENU PROFIL SEKRETARIAT ===\n\n";

// Update menu Profil Sekretariat (ID: 36)
$menu = App\Models\Menu::find(36);

if ($menu) {
    echo "Menu ditemukan:\n";
    echo "ID: {$menu->id}\n";
    echo "Title: {$menu->title}\n";
    echo "URL LAMA: {$menu->url}\n";
    
    // Update URL
    $menu->url = '/secretariats';
    $menu->save();
    
    echo "URL BARU: {$menu->url}\n";
    echo "\n✅ URL berhasil diupdate!\n";
} else {
    echo "❌ Menu tidak ditemukan!\n";
}

echo "\n=== SELESAI ===\n";
echo "\nSilakan refresh browser dan clear cache:\n";
echo "php artisan optimize:clear\n";
