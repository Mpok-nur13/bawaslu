<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Menu;

echo "=== FIXING TYPO: Saran Pebaikan → Saran Perbaikan ===\n\n";

// Find all menus with typo "Pebaikan"
$typoMenus = Menu::where('title', 'LIKE', '%Pebaikan%')->get();

echo "Found " . $typoMenus->count() . " menus with typo:\n\n";

$updated = 0;

foreach ($typoMenus as $menu) {
    $oldTitle = $menu->title;
    $oldUrl = $menu->url;
    
    // Fix title
    $newTitle = str_replace('Pebaikan', 'Perbaikan', $oldTitle);
    
    // Fix URL if needed
    $newUrl = $oldUrl;
    if (empty($oldUrl) || $oldUrl == '#' || strpos($oldUrl, '#') === 0) {
        $newUrl = "/regulation-documents?menu_id={$menu->id}";
    }
    
    // Get full path for display
    $path = [];
    if ($menu->parent) {
        if ($menu->parent->parent) {
            $path[] = $menu->parent->parent->title;
        }
        $path[] = $menu->parent->title;
    }
    $path[] = $oldTitle;
    $fullPath = implode(' > ', $path);
    
    echo "Updating: {$fullPath}\n";
    echo "  Old Title: {$oldTitle}\n";
    echo "  New Title: {$newTitle}\n";
    echo "  Old URL: {$oldUrl}\n";
    echo "  New URL: {$newUrl}\n";
    
    $menu->title = $newTitle;
    $menu->url = $newUrl;
    $menu->save();
    
    $updated++;
    echo "  ✓ Updated\n\n";
}

echo "\n=== SUMMARY ===\n";
echo "Total menus updated: {$updated}\n";
