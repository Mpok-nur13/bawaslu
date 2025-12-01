<?php
/**
 * Script untuk update URL menu regulasi
 * Jalankan dengan: php artisan tinker
 * Lalu copy paste code ini
 */

use App\Models\Menu;

// Update URL untuk submenu Regulasi
$regulasiMenu = Menu::where('title', 'Regulasi')->first();

if ($regulasiMenu) {
    echo "Found Regulasi menu (ID: {$regulasiMenu->id})\n";
    
    $updates = [
        'Undang-Undang' => '/regulations?type=undang-undang',
        'PKPU' => '/regulations?type=pkpu',
        'PERBAWASLU' => '/regulations?type=perbawaslu',
        'KPT' => '/regulations?type=kpt',
        'Putusan MK' => '/regulations?type=putusan-mk',
        'Peraturan Lain' => '/regulations?type=peraturan-lain',
    ];
    
    foreach ($updates as $title => $url) {
        $menu = Menu::where('parent_id', $regulasiMenu->id)
            ->where('title', $title)
            ->first();
        
        if ($menu) {
            $menu->update(['url' => $url]);
            echo "✓ Updated: {$title} -> {$url}\n";
        } else {
            echo "✗ Not found: {$title}\n";
        }
    }
    
    echo "\n✓ Update complete!\n";
} else {
    echo "✗ Regulasi menu not found\n";
}
