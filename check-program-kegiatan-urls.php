<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Menu;

echo "=== CHECKING PROGRAM/KEGIATAN MENU URLS ===\n\n";

// Find all "Program/Kegiatan" menus
$programMenus = Menu::where('title', 'LIKE', '%Program%')
    ->orWhere('title', 'LIKE', '%Kegiatan%')
    ->with(['parent.parent'])
    ->get();

echo "Found " . $programMenus->count() . " Program/Kegiatan menus:\n\n";

foreach ($programMenus as $menu) {
    $path = [];
    
    // Build full path
    if ($menu->parent) {
        if ($menu->parent->parent) {
            $path[] = $menu->parent->parent->title;
        }
        $path[] = $menu->parent->title;
    }
    $path[] = $menu->title;
    
    $fullPath = implode(' > ', $path);
    
    echo "ID: {$menu->id}\n";
    echo "Path: {$fullPath}\n";
    echo "URL: {$menu->url}\n";
    echo "Link Type: {$menu->link_type}\n";
    echo "Page ID: {$menu->page_id}\n";
    echo "Active: " . ($menu->is_active ? 'Yes' : 'No') . "\n";
    echo "---\n\n";
}

// Check specifically under Pemilu and Pilkada
echo "\n=== PEMILU STRUCTURE ===\n\n";
$pemilu = Menu::where('title', 'Pemilu')->first();
if ($pemilu) {
    $children = Menu::where('parent_id', $pemilu->id)->get();
    foreach ($children as $child) {
        echo "{$child->title} (ID: {$child->id})\n";
        $grandchildren = Menu::where('parent_id', $child->id)->get();
        foreach ($grandchildren as $gc) {
            echo "  └─ {$gc->title} (ID: {$gc->id}) - URL: {$gc->url}\n";
        }
    }
}

echo "\n=== PILKADA STRUCTURE ===\n\n";
$pilkada = Menu::where('title', 'Pilkada')->first();
if ($pilkada) {
    $children = Menu::where('parent_id', $pilkada->id)->get();
    foreach ($children as $child) {
        echo "{$child->title} (ID: {$child->id})\n";
        $grandchildren = Menu::where('parent_id', $child->id)->get();
        foreach ($grandchildren as $gc) {
            echo "  └─ {$gc->title} (ID: {$gc->id}) - URL: {$gc->url}\n";
        }
    }
}
