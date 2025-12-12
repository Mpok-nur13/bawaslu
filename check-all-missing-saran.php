<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Menu;

echo "=== CHECKING ALL SARAN PERBAIKAN - COMPLETE LIST ===\n\n";

$years = ['2019', '2024', '2029', '2020'];
$divisions = ['SDM', 'Penanganan Pelanggaran', 'Pengawasan', 'Hukum', 'Penyelesaian Sengketa', 'Humas', 'Datin'];

foreach ($years as $year) {
    $yearMenu = Menu::where('title', $year)->first();
    if (!$yearMenu) continue;
    
    echo "=== $year ===\n";
    
    foreach ($divisions as $division) {
        $divisionMenu = Menu::where('title', $division)
            ->where('parent_id', $yearMenu->id)
            ->first();
            
        if (!$divisionMenu) {
            echo "  ⚠️  $division - Division not found\n";
            continue;
        }
        
        $saranMenu = Menu::where('title', 'LIKE', '%Saran Perbaikan%')
            ->where('parent_id', $divisionMenu->id)
            ->first();
            
        if (!$saranMenu) {
            echo "  ❌ $division > Saran Perbaikan - MISSING!\n";
        } else {
            $status = (empty($saranMenu->url) || $saranMenu->url == '#' || strpos($saranMenu->url, '#') === 0) ? '⚠️  INVALID URL' : '✓';
            echo "  $status $division > Saran Perbaikan (ID: {$saranMenu->id}, URL: {$saranMenu->url})\n";
        }
    }
    echo "\n";
}
