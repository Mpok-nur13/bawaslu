<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "Updating document menu URLs...\n\n";

// IDs of document menus (SK, Laporan, etc)
$documentMenuIds = [66, 67, 68, 69, 70, 71, 72, 73, 74, 75, 76, 77];

foreach ($documentMenuIds as $menuId) {
    $menu = App\Models\Menu::find($menuId);
    if ($menu) {
        $oldUrl = $menu->url;
        $newUrl = '/documents?menu_id=' . $menuId;
        
        $menu->update([
            'url' => $newUrl,
            'link_type' => 'url'
        ]);
        
        echo "✓ Updated: {$menu->title} (ID: {$menuId})\n";
        echo "  Old URL: {$oldUrl}\n";
        echo "  New URL: {$newUrl}\n\n";
    }
}

echo "✓ Done! All document menu URLs updated.\n";
