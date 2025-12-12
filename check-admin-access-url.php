<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== CHECKING ADMIN ACCESS URLs ===\n\n";

// Find Pemilu menu
$pemiluMenu = App\Models\Menu::where('title', 'Pemilu')->first();

if ($pemiluMenu) {
    echo "PEMILU MENU:\n";
    echo "ID: {$pemiluMenu->id}\n";
    echo "Title: {$pemiluMenu->title}\n";
    echo "URL: {$pemiluMenu->url}\n\n";
    
    echo "CORRECT ADMIN ACCESS URL:\n";
    echo "/regulation-documents?menu_id={$pemiluMenu->id}\n\n";
    
    echo "TESTING WITHOUT menu_id parameter:\n";
    echo str_repeat("-", 50) . "\n";
    
    // Simulate accessing without menu_id
    $query = App\Models\RegulationDocument::with(['menu', 'user']);
    $documents = $query->latest()->get();
    
    echo "Documents found (no filter): " . $documents->count() . "\n";
    echo "This shows ALL documents from all menus\n\n";
    
    echo "TESTING WITH menu_id={$pemiluMenu->id}:\n";
    echo str_repeat("-", 50) . "\n";
    
    // Simulate accessing with menu_id
    $menu = App\Models\Menu::with('children')->find($pemiluMenu->id);
    $menuIds = $menu->getAllDescendantIds();
    
    $query2 = App\Models\RegulationDocument::with(['menu', 'user']);
    $query2->whereIn('menu_id', $menuIds);
    $documents2 = $query2->latest()->get();
    
    echo "Documents found (with Pemilu filter): " . $documents2->count() . "\n";
    echo "These are documents in Pemilu and all its submenus\n\n";
}

// Check menu URLs in database
echo "MENU URLs IN DATABASE:\n";
echo str_repeat("-", 50) . "\n";

$menus = App\Models\Menu::whereIn('title', ['Pemilu', 'Pilkada', 'SK', 'Laporan'])
    ->get();

foreach ($menus as $menu) {
    echo "{$menu->title} (ID: {$menu->id})\n";
    echo "  URL: {$menu->url}\n";
    echo "  Parent ID: " . ($menu->parent_id ?? 'NULL') . "\n";
    
    if ($menu->parent_id) {
        $parent = App\Models\Menu::find($menu->parent_id);
        echo "  Parent: {$parent->title}\n";
    }
    
    // Check if URL contains regulation-documents
    if (str_contains($menu->url, 'regulation-documents')) {
        echo "  ✓ URL contains regulation-documents\n";
        
        // Extract menu_id from URL
        if (preg_match('/menu_id=(\d+)/', $menu->url, $matches)) {
            echo "  menu_id in URL: {$matches[1]}\n";
        }
    }
    echo "\n";
}

echo "\n=== SOLUTION ===\n";
echo "Admin harus mengakses URL dengan parameter menu_id:\n";
echo "  /regulation-documents?menu_id=37 (untuk Pemilu)\n";
echo "  /regulation-documents?menu_id=357 (untuk Pilkada)\n";
echo "\nAtau update URL di menu database agar otomatis include menu_id\n";

echo "\n=== END OF CHECK ===\n";
