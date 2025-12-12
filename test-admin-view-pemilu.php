<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== TESTING ADMIN VIEW WITH PEMILU MENU ===\n\n";

// Simulate what happens when admin accesses /regulation-documents?menu_id=37
$menuId = 37; // Pemilu menu ID
$menu = App\Models\Menu::with('children')->find($menuId);

if (!$menu) {
    echo "ERROR: Menu not found!\n";
    exit;
}

echo "MENU INFO:\n";
echo "ID: {$menu->id}\n";
echo "Title: {$menu->title}\n";
echo "Children Count: " . $menu->children->count() . "\n\n";

// Simulate controller logic
$query = App\Models\RegulationDocument::with(['menu', 'user']);

if ($menuId && $menu) {
    echo "GETTING DESCENDANT IDs...\n";
    $menuIds = $menu->getAllDescendantIds();
    echo "Total Descendant IDs: " . $menuIds->count() . "\n";
    echo "First 20 IDs: " . $menuIds->take(20)->implode(', ') . "\n\n";
    
    // Query documents
    $query->whereIn('menu_id', $menuIds);
}

$documents = $query->latest()->get();

echo "QUERY RESULT:\n";
echo str_repeat("-", 50) . "\n";
echo "Total Documents Found: " . $documents->count() . "\n\n";

if ($documents->count() > 0) {
    echo "DOCUMENTS:\n";
    foreach ($documents as $doc) {
        echo "ID: {$doc->id}\n";
        echo "  Title: {$doc->title}\n";
        echo "  Menu: {$doc->menu->title} (ID: {$doc->menu_id})\n";
        echo "  Menu Full Path: {$doc->menu->full_path}\n";
        echo "  Author: {$doc->user->name} ({$doc->user->role})\n";
        echo "  Created: {$doc->created_at->format('Y-m-d H:i:s')}\n";
        echo "\n";
    }
} else {
    echo "NO DOCUMENTS FOUND!\n\n";
    
    // Debug: Check if there are any documents in the database
    $allDocs = App\Models\RegulationDocument::count();
    echo "Total documents in database: {$allDocs}\n";
    
    // Check documents in specific menus
    echo "\nDocuments by menu:\n";
    $docsByMenu = App\Models\RegulationDocument::selectRaw('menu_id, COUNT(*) as count')
        ->groupBy('menu_id')
        ->get();
    
    foreach ($docsByMenu as $item) {
        $menuInfo = App\Models\Menu::find($item->menu_id);
        echo "  Menu {$item->menu_id} ({$menuInfo->title}): {$item->count} documents\n";
    }
}

// Test specific menu IDs that should have documents
echo "\n\nTESTING SPECIFIC MENUS:\n";
echo str_repeat("-", 50) . "\n";

$testMenuIds = [66, 67]; // SK and Laporan
foreach ($testMenuIds as $testId) {
    $testMenu = App\Models\Menu::find($testId);
    if ($testMenu) {
        $count = App\Models\RegulationDocument::where('menu_id', $testId)->count();
        echo "Menu {$testId} ({$testMenu->title}): {$count} documents\n";
        echo "  Full Path: {$testMenu->full_path}\n";
        echo "  Parent ID: {$testMenu->parent_id}\n";
        
        // Check if this menu is in the descendant list
        if ($menuIds->contains($testId)) {
            echo "  ✓ IS in descendant list\n";
        } else {
            echo "  ✗ NOT in descendant list\n";
        }
        echo "\n";
    }
}

echo "\n=== END OF TEST ===\n";
