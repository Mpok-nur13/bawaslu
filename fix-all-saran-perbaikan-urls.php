<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Menu;

echo "=== FIXING ALL SARAN PERBAIKAN URLS ===\n\n";

// Find all "Saran Perbaikan" menus with invalid URLs
$saranMenus = Menu::where('title', 'LIKE', '%Saran Perbaikan%')
    ->where(function($q) {
        $q->where('url', 'LIKE', '#%')
          ->orWhereNull('url')
          ->orWhere('url', '');
    })
    ->get();

echo "Found " . $saranMenus->count() . " menus with invalid URLs to fix:\n\n";

$updated = 0;

foreach ($saranMenus as $menu) {
    $oldUrl = $menu->url;
    $newUrl = "/regulation-documents?menu_id={$menu->id}";
    
    // Get full path for display
    $path = [];
    if ($menu->parent) {
        if ($menu->parent->parent) {
            $path[] = $menu->parent->parent->title;
        }
        $path[] = $menu->parent->title;
    }
    $path[] = $menu->title;
    $fullPath = implode(' > ', $path);
    
    echo "Updating: {$fullPath}\n";
    echo "  Old URL: {$oldUrl}\n";
    echo "  New URL: {$newUrl}\n";
    
    $menu->url = $newUrl;
    $menu->save();
    
    $updated++;
    echo "  ✓ Updated\n\n";
}

echo "\n=== SUMMARY ===\n";
echo "Total menus updated: {$updated}\n";
echo "\nAll Saran Perbaikan menus now point to /regulation-documents with their menu_id\n";
