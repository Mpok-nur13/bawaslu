<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "Checking grandchild menu URLs...\n\n";

// Check Pemilu 2019 > SDM
$sdm = App\Models\Menu::find(41);
if ($sdm) {
    echo "Menu: {$sdm->title} (ID: {$sdm->id})\n";
    echo "URL: {$sdm->url}\n";
    echo "Link Type: {$sdm->link_type}\n";
    echo "Actual URL: {$sdm->actual_url}\n";
    echo "Has Children: " . ($sdm->activeChildren->count() > 0 ? 'Yes' : 'No') . "\n";
    
    if ($sdm->activeChildren->count() > 0) {
        echo "\nChildren:\n";
        foreach ($sdm->activeChildren as $child) {
            echo "  - {$child->title} (ID: {$child->id}) - URL: {$child->actual_url}\n";
        }
    }
}

echo "\n✓ Done!\n";
