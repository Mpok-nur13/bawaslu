<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Menu;

// Update URLs for regulation submenus to point to regulation-documents
$regulationParent = Menu::where('title', 'Regulasi')->first();

if ($regulationParent) {
    $submenus = Menu::where('parent_id', $regulationParent->id)->get();
    
    echo "Found " . $submenus->count() . " regulation submenus\n\n";
    
    foreach ($submenus as $submenu) {
        $oldUrl = $submenu->url;
        $newUrl = '/regulation-documents?menu_id=' . $submenu->id;
        
        $submenu->update([
            'url' => $newUrl,
            'link_type' => 'url'
        ]);
        
        echo "✓ Updated: {$submenu->title}\n";
        echo "  Old URL: {$oldUrl}\n";
        echo "  New URL: {$newUrl}\n\n";
    }
    
    echo "All regulation submenu URLs updated successfully!\n";
} else {
    echo "Regulasi parent menu not found!\n";
}
