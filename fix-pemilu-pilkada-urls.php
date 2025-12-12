<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== FIXING PEMILU & PILKADA MENU URLs ===\n\n";

// Fix Pemilu menu URL
$pemiluMenu = App\Models\Menu::where('title', 'Pemilu')->first();

if ($pemiluMenu) {
    echo "PEMILU MENU:\n";
    echo "ID: {$pemiluMenu->id}\n";
    echo "Old URL: {$pemiluMenu->url}\n";
    
    $newUrl = "/regulation-documents?menu_id={$pemiluMenu->id}";
    $pemiluMenu->url = $newUrl;
    $pemiluMenu->save();
    
    echo "New URL: {$newUrl}\n";
    echo "✓ Updated!\n\n";
}

// Fix Pilkada menu URL
$pilkadaMenu = App\Models\Menu::where('title', 'Pilkada')->first();

if ($pilkadaMenu) {
    echo "PILKADA MENU:\n";
    echo "ID: {$pilkadaMenu->id}\n";
    echo "Old URL: {$pilkadaMenu->url}\n";
    
    $newUrl = "/regulation-documents?menu_id={$pilkadaMenu->id}";
    $pilkadaMenu->url = $newUrl;
    $pilkadaMenu->save();
    
    echo "New URL: {$newUrl}\n";
    echo "✓ Updated!\n\n";
}

// Also fix year submenus (2019, 2024, 2029) under Pemilu
if ($pemiluMenu) {
    echo "FIXING YEAR SUBMENUS UNDER PEMILU:\n";
    echo str_repeat("-", 50) . "\n";
    
    $yearMenus = App\Models\Menu::where('parent_id', $pemiluMenu->id)->get();
    
    foreach ($yearMenus as $yearMenu) {
        echo "{$yearMenu->title} (ID: {$yearMenu->id})\n";
        echo "  Old URL: {$yearMenu->url}\n";
        
        $newUrl = "/regulation-documents?menu_id={$yearMenu->id}";
        $yearMenu->url = $newUrl;
        $yearMenu->save();
        
        echo "  New URL: {$newUrl}\n";
        echo "  ✓ Updated!\n\n";
    }
}

// Also fix year submenus under Pilkada
if ($pilkadaMenu) {
    echo "FIXING YEAR SUBMENUS UNDER PILKADA:\n";
    echo str_repeat("-", 50) . "\n";
    
    $yearMenus = App\Models\Menu::where('parent_id', $pilkadaMenu->id)->get();
    
    foreach ($yearMenus as $yearMenu) {
        echo "{$yearMenu->title} (ID: {$yearMenu->id})\n";
        echo "  Old URL: {$yearMenu->url}\n";
        
        $newUrl = "/regulation-documents?menu_id={$yearMenu->id}";
        $yearMenu->url = $newUrl;
        $yearMenu->save();
        
        echo "  New URL: {$newUrl}\n";
        echo "  ✓ Updated!\n\n";
    }
}

echo "\n=== FIX COMPLETE ===\n";
echo "Admin sekarang bisa klik menu Pemilu/Pilkada dan akan melihat semua dokumen!\n";
