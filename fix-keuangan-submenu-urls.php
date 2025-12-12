<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== FIXING KEUANGAN SUBMENU URLs ===\n\n";

// Get all Keuangan menus
$keuanganMenus = App\Models\Menu::where('title', 'Keuangan')->get();

$totalFixed = 0;

foreach ($keuanganMenus as $keuangan) {
    echo "Processing: {$keuangan->full_path}\n";
    echo str_repeat("-", 50) . "\n";
    
    // Get all children
    $children = $keuangan->children()->get();
    
    foreach ($children as $child) {
        // Skip if already has valid URL
        if (str_starts_with($child->url, '/regulation-documents')) {
            echo "  ✓ {$child->title} - Already has valid URL\n";
            continue;
        }
        
        // Update URL
        $oldUrl = $child->url;
        $newUrl = "/regulation-documents?menu_id={$child->id}";
        
        $child->url = $newUrl;
        $child->save();
        
        echo "  ✓ {$child->title} (ID: {$child->id})\n";
        echo "    Old: {$oldUrl}\n";
        echo "    New: {$newUrl}\n";
        
        $totalFixed++;
    }
    
    echo "\n";
}

echo "=== FIX COMPLETE ===\n";
echo "Total menus fixed: {$totalFixed}\n";
echo "\nAnggota sekarang bisa upload dokumen ke semua submenu Keuangan!\n";
