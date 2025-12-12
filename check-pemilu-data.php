<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== CHECKING PEMILU DATA SYNC ISSUE ===\n\n";

// 1. Check Menu Structure
echo "1. MENU STRUCTURE:\n";
echo str_repeat("-", 50) . "\n";

$regulasiMenu = App\Models\Menu::where('title', 'Regulasi')->first();
if ($regulasiMenu) {
    echo "Regulasi Menu ID: {$regulasiMenu->id}\n";
    echo "Regulasi Children:\n";
    foreach ($regulasiMenu->children as $child) {
        echo "  - {$child->title} (ID: {$child->id})\n";
    }
} else {
    echo "ERROR: Regulasi menu not found!\n";
}

// Find Pemilu menu
$pemiluMenu = App\Models\Menu::where('title', 'LIKE', '%Pemilu%')->first();
if ($pemiluMenu) {
    echo "\nPemilu Menu:\n";
    echo "  ID: {$pemiluMenu->id}\n";
    echo "  Title: {$pemiluMenu->title}\n";
    echo "  Parent ID: {$pemiluMenu->parent_id}\n";
    echo "  URL: {$pemiluMenu->url}\n";
} else {
    echo "\nERROR: Pemilu menu not found!\n";
}

echo "\n";

// 2. Check All Documents
echo "2. ALL REGULATION DOCUMENTS:\n";
echo str_repeat("-", 50) . "\n";

$allDocs = App\Models\RegulationDocument::with(['menu', 'user'])->get();
echo "Total Documents: " . $allDocs->count() . "\n\n";

foreach ($allDocs as $doc) {
    echo "Document ID: {$doc->id}\n";
    echo "  Title: {$doc->title}\n";
    echo "  Menu: {$doc->menu->title} (ID: {$doc->menu_id})\n";
    echo "  Author: {$doc->user->name} (Role: {$doc->user->role})\n";
    echo "  Created: {$doc->created_at}\n";
    echo "  Active: " . ($doc->is_active ? 'Yes' : 'No') . "\n";
    echo "\n";
}

// 3. Check Documents by Menu
if ($pemiluMenu) {
    echo "3. DOCUMENTS IN PEMILU MENU:\n";
    echo str_repeat("-", 50) . "\n";
    
    $pemiluDocs = App\Models\RegulationDocument::where('menu_id', $pemiluMenu->id)
        ->with(['user'])
        ->get();
    
    echo "Total Pemilu Documents: " . $pemiluDocs->count() . "\n\n";
    
    foreach ($pemiluDocs as $doc) {
        echo "Document ID: {$doc->id}\n";
        echo "  Title: {$doc->title}\n";
        echo "  Author: {$doc->user->name} (Role: {$doc->user->role})\n";
        echo "  Created: {$doc->created_at}\n";
        echo "\n";
    }
}

// 4. Check Documents by User Role
echo "4. DOCUMENTS BY USER ROLE:\n";
echo str_repeat("-", 50) . "\n";

$adminDocs = App\Models\RegulationDocument::whereHas('user', function($q) {
    $q->where('role', 'admin');
})->count();

$anggotaDocs = App\Models\RegulationDocument::whereHas('user', function($q) {
    $q->where('role', 'anggota');
})->count();

echo "Documents by Admin: {$adminDocs}\n";
echo "Documents by Anggota: {$anggotaDocs}\n";

// 5. Check Recent Uploads
echo "\n5. RECENT UPLOADS (Last 10):\n";
echo str_repeat("-", 50) . "\n";

$recentDocs = App\Models\RegulationDocument::with(['menu', 'user'])
    ->latest()
    ->take(10)
    ->get();

foreach ($recentDocs as $doc) {
    echo "{$doc->created_at->format('Y-m-d H:i:s')} - {$doc->title}\n";
    echo "  Menu: {$doc->menu->title} | Author: {$doc->user->name} ({$doc->user->role})\n";
    echo "\n";
}

// 6. Check if there are any soft-deleted documents
echo "6. SOFT-DELETED DOCUMENTS:\n";
echo str_repeat("-", 50) . "\n";

$deletedDocs = App\Models\RegulationDocument::onlyTrashed()->count();
echo "Total Soft-Deleted Documents: {$deletedDocs}\n";

if ($deletedDocs > 0) {
    $deleted = App\Models\RegulationDocument::onlyTrashed()->with(['menu', 'user'])->get();
    foreach ($deleted as $doc) {
        echo "  - {$doc->title} (Menu: {$doc->menu->title}, Author: {$doc->user->name})\n";
        echo "    Deleted at: {$doc->deleted_at}\n";
    }
}

echo "\n=== END OF CHECK ===\n";
