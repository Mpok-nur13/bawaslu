<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== UPDATE BANNER TITLE ===\n\n";

// Update banner title to single space (workaround for validation)
$banner = App\Models\Banner::find(1);

if ($banner) {
    echo "Current title: " . ($banner->title ?: '(empty)') . "\n";
    
    // Set title to single space (will not be visible but passes validation)
    $banner->title = ' ';
    $banner->save();
    
    echo "✅ Title updated to space (invisible)\n";
    echo "Title will not be visible on homepage.\n";
} else {
    echo "❌ Banner not found.\n";
}

echo "\n=== DONE ===\n";
