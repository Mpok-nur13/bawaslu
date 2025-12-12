<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Menu;

echo "=== FIXING PROGRAM/KEGIATAN MENU URLS ===\n\n";

// Find all "Program/Kegiatan" menus with wrong URLs
$programMenus = Menu::where('title', 'LIKE', '%Program%')
    ->where(function($q) {
        $q->where('url', 'LIKE', '#%')
          ->orWhereNull('url')
          ->orWhere('url', '');
    })
    ->get();

echo "Found " . $programMenus->count() . " menus to fix:\n\n";

$updated = 0;

foreach ($programMenus as $menu) {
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
echo "\nAll Program/Kegiatan menus now point to /regulation-documents with their menu_id\n";
