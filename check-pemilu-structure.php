<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== CHECKING PEMILU MENU STRUCTURE ===\n\n";

// Find Pemilu menu
$pemiluMenu = App\Models\Menu::where('title', 'LIKE', '%Pemilu%')->first();

if ($pemiluMenu) {
    echo "PEMILU MENU:\n";
    echo str_repeat("-", 50) . "\n";
    echo "ID: {$pemiluMenu->id}\n";
    echo "Title: {$pemiluMenu->title}\n";
    echo "Parent ID: " . ($pemiluMenu->parent_id ?? 'NULL (Top Level Menu)') . "\n";
    echo "URL: {$pemiluMenu->url}\n";
    echo "Order: {$pemiluMenu->order}\n";
    
    echo "\nPEMILU CHILDREN (Submenus):\n";
    echo str_repeat("-", 50) . "\n";
    
    $children = $pemiluMenu->children()->orderBy('order')->get();
    
    if ($children->count() > 0) {
        foreach ($children as $child) {
            echo "  - {$child->title} (ID: {$child->id})\n";
            echo "    URL: {$child->url}\n";
            
            // Check if this child has documents
            $docCount = App\Models\RegulationDocument::where('menu_id', $child->id)->count();
            echo "    Documents: {$docCount}\n";
            
            // Check grandchildren
            $grandchildren = $child->children()->get();
            if ($grandchildren->count() > 0) {
                echo "    Grandchildren:\n";
                foreach ($grandchildren as $gc) {
                    $gcDocCount = App\Models\RegulationDocument::where('menu_id', $gc->id)->count();
                    echo "      * {$gc->title} (ID: {$gc->id}) - Documents: {$gcDocCount}\n";
                }
            }
            echo "\n";
        }
    } else {
        echo "  No children found!\n";
    }
}

// Check Pilkada too
echo "\n\nPILKADA MENU:\n";
echo str_repeat("-", 50) . "\n";

$pilkadaMenu = App\Models\Menu::where('title', 'LIKE', '%Pilkada%')->first();

if ($pilkadaMenu) {
    echo "ID: {$pilkadaMenu->id}\n";
    echo "Title: {$pilkadaMenu->title}\n";
    echo "Parent ID: " . ($pilkadaMenu->parent_id ?? 'NULL (Top Level Menu)') . "\n";
    echo "URL: {$pilkadaMenu->url}\n";
    
    echo "\nPILKADA CHILDREN:\n";
    $children = $pilkadaMenu->children()->orderBy('order')->get();
    
    if ($children->count() > 0) {
        foreach ($children as $child) {
            echo "  - {$child->title} (ID: {$child->id})\n";
            $docCount = App\Models\RegulationDocument::where('menu_id', $child->id)->count();
            echo "    Documents: {$docCount}\n";
        }
    } else {
        echo "  No children found!\n";
    }
}

// Check SK menu
echo "\n\nSK MENU:\n";
echo str_repeat("-", 50) . "\n";

$skMenu = App\Models\Menu::where('title', 'SK')->first();

if ($skMenu) {
    echo "ID: {$skMenu->id}\n";
    echo "Title: {$skMenu->title}\n";
    echo "Parent ID: " . ($skMenu->parent_id ?? 'NULL') . "\n";
    
    if ($skMenu->parent_id) {
        $parent = App\Models\Menu::find($skMenu->parent_id);
        echo "Parent: {$parent->title}\n";
    }
    
    $docCount = App\Models\RegulationDocument::where('menu_id', $skMenu->id)->count();
    echo "Documents: {$docCount}\n";
}

echo "\n=== END OF CHECK ===\n";
