<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Menu;

echo "=== MENU STRUCTURE ===\n\n";

// Find Pemilu
$pemilu = Menu::where('title', 'LIKE', '%Pemilu%')->first();
if ($pemilu) {
    echo "PEMILU (ID: {$pemilu->id})\n";
    echo "URL: {$pemilu->url}\n\n";
    
    // Get children (years)
    $years = $pemilu->children()->orderBy('order')->get();
    foreach ($years as $year) {
        echo "  └─ {$year->title} (ID: {$year->id})\n";
        
        // Get divisions
        $divisions = $year->children()->orderBy('order')->get();
        foreach ($divisions as $division) {
            echo "      └─ {$division->title} (ID: {$division->id})\n";
            
            // Get items (SK, Laporan, etc)
            $items = $division->children()->orderBy('order')->get();
            foreach ($items as $item) {
                echo "          └─ {$item->title} (ID: {$item->id}) - URL: {$item->url}\n";
            }
        }
    }
}

echo "\n" . str_repeat("=", 80) . "\n\n";

// Check menu ID 66
$menu66 = Menu::find(66);
if ($menu66) {
    echo "MENU ID 66:\n";
    echo "Title: {$menu66->title}\n";
    echo "URL: {$menu66->url}\n";
    echo "Parent ID: {$menu66->parent_id}\n";
    
    if ($menu66->parent) {
        echo "Parent: {$menu66->parent->title} (ID: {$menu66->parent_id})\n";
        
        if ($menu66->parent->parent) {
            echo "Grandparent: {$menu66->parent->parent->title} (ID: {$menu66->parent->parent_id})\n";
            
            if ($menu66->parent->parent->parent) {
                echo "Great-grandparent: {$menu66->parent->parent->parent->title}\n";
            }
        }
    }
}

echo "\n" . str_repeat("=", 80) . "\n";
