<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "Checking nested menus structure...\n\n";

$menus = App\Models\Menu::with('activeChildren.activeChildren')
    ->whereNull('parent_id')
    ->where('is_active', true)
    ->orderBy('order')
    ->get();

foreach($menus as $menu) {
    echo "📁 {$menu->title} (ID: {$menu->id}) - {$menu->activeChildren->count()} children\n";
    
    foreach($menu->activeChildren as $child) {
        echo "  └─ {$child->title} (ID: {$child->id}) - {$child->activeChildren->count()} children\n";
        
        foreach($child->activeChildren as $grandchild) {
            echo "     └─ {$grandchild->title} (ID: {$grandchild->id})\n";
        }
    }
    echo "\n";
}

echo "\n✓ Done!\n";
