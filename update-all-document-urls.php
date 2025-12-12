<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "Updating ALL document menu URLs...\n\n";

// Get all menus with slug matching document types
$menus = App\Models\Menu::whereIn('slug', [
    'sk', 'laporan', 'berita-acara', 'lhp', 'akp', 'imbauan', 
    'saran-perbaikan', 'rekomendasi', 'surat-menyurat', 
    'program-kegiatan', 'publikasi', 'dokumentasi'
])->get();

echo "Found " . $menus->count() . " document menus\n\n";

$updated = 0;
foreach ($menus as $menu) {
    $oldUrl = $menu->url;
    
    // Skip if already updated
    if (strpos($oldUrl, '/documents?menu_id=') !== false) {
        echo "⏭️  Skipped: {$menu->title} (ID: {$menu->id}) - Already updated\n";
        continue;
    }
    
    $newUrl = '/documents?menu_id=' . $menu->id;
    
    $menu->update([
        'url' => $newUrl,
        'link_type' => 'url'
    ]);
    
    echo "✓ Updated: {$menu->title} (ID: {$menu->id})\n";
    echo "  Parent: " . ($menu->parent ? $menu->parent->title : '-') . "\n";
    echo "  Old URL: {$oldUrl}\n";
    echo "  New URL: {$newUrl}\n\n";
    
    $updated++;
}

echo "\n✓ Done! Updated {$updated} menu URLs.\n";
echo "Total menus found: {$menus->count()}\n";
