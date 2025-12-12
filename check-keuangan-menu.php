<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== CHECKING KEUANGAN MENU ===\n\n";

// Find Keuangan menu under Pemilu > 2019
$keuanganMenus = App\Models\Menu::where('title', 'LIKE', '%Keuangan%')->get();

echo "KEUANGAN MENUS FOUND:\n";
echo str_repeat("-", 50) . "\n";

foreach ($keuanganMenus as $menu) {
    echo "Menu ID: {$menu->id}\n";
    echo "  Title: {$menu->title}\n";
    echo "  Parent ID: {$menu->parent_id}\n";
    
    if ($menu->parent_id) {
        $parent = App\Models\Menu::find($menu->parent_id);
        echo "  Parent: {$parent->title}\n";
        echo "  Full Path: {$menu->full_path}\n";
    }
    
    echo "  URL: {$menu->url}\n";
    echo "  Is Active: " . ($menu->is_active ? 'Yes' : 'No') . "\n";
    
    // Check children
    $children = $menu->children()->get();
    if ($children->count() > 0) {
        echo "  Children:\n";
        foreach ($children as $child) {
            echo "    - {$child->title} (ID: {$child->id})\n";
            echo "      URL: {$child->url}\n";
            
            // Check if URL is valid
            if (empty($child->url) || $child->url === '#') {
                echo "      ⚠️  WARNING: Invalid URL!\n";
            }
        }
    }
    echo "\n";
}

// Check specific "SK Pengelola Keuangan" menu
echo "\nSEARCHING FOR 'SK Pengelola Keuangan':\n";
echo str_repeat("-", 50) . "\n";

$skKeuangan = App\Models\Menu::where('title', 'LIKE', '%SK%Keuangan%')
    ->orWhere('title', 'LIKE', '%Pengelola%Keuangan%')
    ->get();

if ($skKeuangan->count() > 0) {
    foreach ($skKeuangan as $menu) {
        echo "Found: {$menu->title} (ID: {$menu->id})\n";
        echo "  URL: {$menu->url}\n";
        echo "  Full Path: {$menu->full_path}\n";
    }
} else {
    echo "Not found!\n";
    
    // Search for any menu with "SK" under Keuangan
    echo "\nSearching for SK menus under Keuangan parent:\n";
    
    foreach ($keuanganMenus as $keuangan) {
        $skMenus = App\Models\Menu::where('parent_id', $keuangan->id)
            ->where('title', 'LIKE', '%SK%')
            ->get();
        
        if ($skMenus->count() > 0) {
            foreach ($skMenus as $sk) {
                echo "  - {$sk->title} (ID: {$sk->id})\n";
                echo "    URL: {$sk->url}\n";
            }
        }
    }
}

echo "\n=== END OF CHECK ===\n";
