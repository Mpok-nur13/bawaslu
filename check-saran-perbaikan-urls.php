<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Menu;

echo "=== CHECKING SARAN PERBAIKAN MENU URLS ===\n\n";

// Find all "Saran Perbaikan" menus
$saranMenus = Menu::where('title', 'LIKE', '%Saran Perbaikan%')
    ->with(['parent.parent'])
    ->get();

echo "Found " . $saranMenus->count() . " Saran Perbaikan menus:\n\n";

foreach ($saranMenus as $menu) {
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
    echo "Active: " . ($menu->is_active ? 'Yes' : 'No') . "\n";
    
    // Check if URL is valid
    if (empty($menu->url) || $menu->url == '#' || strpos($menu->url, '#') === 0) {
        echo "⚠️  INVALID URL - needs fixing!\n";
    } else {
        echo "✓ URL looks good\n";
    }
    
    echo "---\n\n";
}
