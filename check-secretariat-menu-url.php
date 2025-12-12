<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== CEK URL MENU PROFIL SEKRETARIAT ===\n\n";

// Cari menu Profil Sekretariat
$menus = App\Models\Menu::where('title', 'LIKE', '%Sekretariat%')
    ->orWhere('title', 'LIKE', '%Sekertariat%')
    ->get();

echo "Menu yang ditemukan:\n";
foreach ($menus as $menu) {
    echo "\nID: {$menu->id}\n";
    echo "Title: {$menu->title}\n";
    echo "URL: {$menu->url}\n";
    echo "Parent ID: {$menu->parent_id}\n";
    echo "Type: {$menu->type}\n";
    echo "---\n";
}

// Cari juga menu dengan URL profiles
echo "\n\nMenu dengan URL profiles:\n";
$profileMenus = App\Models\Menu::where('url', 'LIKE', '%profiles%')->get();
foreach ($profileMenus as $menu) {
    echo "\nID: {$menu->id}\n";
    echo "Title: {$menu->title}\n";
    echo "URL: {$menu->url}\n";
    echo "---\n";
}

echo "\n=== SELESAI ===\n";
