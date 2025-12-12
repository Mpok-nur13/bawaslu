<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Banner;

echo "=== REMOVING 'banner1' TITLE ===\n\n";

// Find banner with title 'banner1'
$banner = Banner::where('title', 'banner1')->first();

if ($banner) {
    echo "Found banner with title 'banner1'\n";
    echo "ID: {$banner->id}\n";
    echo "Current Title: {$banner->title}\n\n";
    
    // Set title to null or empty
    $banner->title = null;
    $banner->save();
    
    echo "✓ Title removed successfully!\n";
    echo "Banner title is now: " . ($banner->title ?? 'NULL') . "\n";
} else {
    echo "No banner found with title 'banner1'\n";
    
    // Check all banners
    echo "\nAll banners:\n";
    $banners = Banner::all();
    foreach ($banners as $b) {
        echo "- ID: {$b->id}, Title: " . ($b->title ?? 'NULL') . "\n";
    }
}
