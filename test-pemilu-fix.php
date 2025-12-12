<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== TESTING PEMILU FIX ===\n\n";

// Get Pemilu menu
$pemiluMenu = App\Models\Menu::with('children')->where('title', 'Pemilu')->first();

if (!$pemiluMenu) {
    echo "ERROR: Pemilu menu not found!\n";
    exit;
}

echo "PEMILU MENU:\n";
echo "ID: {$pemiluMenu->id}\n";
echo "Title: {$pemiluMenu->title}\n\n";

// Test getAllDescendantIds method
echo "TESTING getAllDescendantIds() METHOD:\n";
echo str_repeat("-", 50) . "\n";

$descendantIds = $pemiluMenu->getAllDescendantIds();
echo "Total Descendant IDs: " . $descendantIds->count() . "\n";
echo "IDs: " . $descendantIds->implode(', ') . "\n\n";

// Query documents using these IDs
echo "DOCUMENTS IN PEMILU AND ALL DESCENDANTS:\n";
echo str_repeat("-", 50) . "\n";

$documents = App\Models\RegulationDocument::with(['menu', 'user'])
    ->whereIn('menu_id', $descendantIds)
    ->latest()
    ->get();

echo "Total Documents Found: " . $documents->count() . "\n\n";

foreach ($documents as $doc) {
    echo "Document ID: {$doc->id}\n";
    echo "  Title: {$doc->title}\n";
    echo "  Menu: {$doc->menu->full_path}\n";
    echo "  Author: {$doc->user->name} ({$doc->user->role})\n";
    echo "  Created: {$doc->created_at->format('Y-m-d H:i:s')}\n";
    echo "\n";
}

// Test with specific submenu (2019)
echo "\nTESTING WITH 2019 SUBMENU:\n";
echo str_repeat("-", 50) . "\n";

$menu2019 = App\Models\Menu::with('children')->where('title', '2019')->where('parent_id', $pemiluMenu->id)->first();

if ($menu2019) {
    echo "2019 Menu ID: {$menu2019->id}\n";
    $descendantIds2019 = $menu2019->getAllDescendantIds();
    echo "Descendant IDs: " . $descendantIds2019->implode(', ') . "\n";
    
    $docs2019 = App\Models\RegulationDocument::whereIn('menu_id', $descendantIds2019)->count();
    echo "Documents in 2019 and descendants: {$docs2019}\n";
}

// Test with SDM submenu
echo "\n\nTESTING WITH SDM SUBMENU (under 2019):\n";
echo str_repeat("-", 50) . "\n";

$sdmMenu = App\Models\Menu::with('children')->find(41); // SDM under 2019

if ($sdmMenu) {
    echo "SDM Menu ID: {$sdmMenu->id}\n";
    echo "SDM Menu Title: {$sdmMenu->title}\n";
    echo "SDM Full Path: {$sdmMenu->full_path}\n";
    
    $descendantIdsSDM = $sdmMenu->getAllDescendantIds();
    echo "Descendant IDs: " . $descendantIdsSDM->implode(', ') . "\n";
    
    $docsSDM = App\Models\RegulationDocument::with(['menu', 'user'])
        ->whereIn('menu_id', $descendantIdsSDM)
        ->get();
    
    echo "Documents in SDM and descendants: {$docsSDM->count()}\n\n";
    
    foreach ($docsSDM as $doc) {
        echo "  - {$doc->title} (Menu: {$doc->menu->title})\n";
    }
}

echo "\n=== END OF TEST ===\n";
