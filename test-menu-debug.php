<?php
/**
 * Debug script untuk test menu hierarchy
 * Jalankan dengan: php artisan tinker
 * Lalu copy paste code ini
 */

// Get all menus
$allMenus = \App\Models\Menu::all();
echo "Total menus: " . $allMenus->count() . "\n\n";

// Get tree
$tree = \App\Models\Menu::getTree();
echo "Root menus (active): " . $tree->count() . "\n\n";

// Display tree structure
function displayTree($menus, $level = 0) {
    foreach ($menus as $menu) {
        echo str_repeat('  ', $level) . "- " . $menu->title . " (ID: {$menu->id}, Active: " . ($menu->is_active ? 'Yes' : 'No') . ", Children: " . $menu->activeChildren->count() . ")\n";
        
        if ($menu->activeChildren->count() > 0) {
            displayTree($menu->activeChildren, $level + 1);
        }
    }
}

echo "Menu Tree Structure:\n";
echo "====================\n";
displayTree($tree);

// Check specific menu
echo "\n\nChecking all menus with their parent:\n";
echo "=====================================\n";
foreach ($allMenus as $menu) {
    $parentName = $menu->parent ? $menu->parent->title : 'ROOT';
    echo "- {$menu->title} (Parent: {$parentName}, Active: " . ($menu->is_active ? 'Yes' : 'No') . ")\n";
}
