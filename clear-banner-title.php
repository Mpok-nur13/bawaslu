<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== CLEAR BANNER TITLE ===\n\n";

// Find banner with title "banner1"
$banner = App\Models\Banner::where('title', 'banner1')->first();

if ($banner) {
    echo "Found banner with title: {$banner->title}\n";
    echo "ID: {$banner->id}\n\n";
    
    // Clear the title
    $banner->title = null;
    $banner->save();
    
    echo "✅ Title cleared successfully!\n";
    echo "Banner title is now empty.\n";
} else {
    echo "❌ Banner with title 'banner1' not found.\n";
    
    // Show all banners
    echo "\nAll banners:\n";
    $banners = App\Models\Banner::all();
    foreach ($banners as $b) {
        echo "  - ID: {$b->id}, Title: " . ($b->title ?: '(empty)') . "\n";
    }
}

echo "\n=== DONE ===\n";
