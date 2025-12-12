<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\RegulationDocument;
use App\Models\Menu;

echo "=== CHECKING REGULATION DOCUMENTS ===\n\n";

$total = RegulationDocument::count();
echo "Total documents: $total\n\n";

$recent = RegulationDocument::with(['menu', 'user'])->latest()->take(10)->get();

echo "Recent 10 documents:\n";
echo str_repeat("-", 80) . "\n";
foreach ($recent as $doc) {
    $menuTitle = $doc->menu ? $doc->menu->title : 'No Menu';
    $userName = $doc->user ? $doc->user->name : 'No User';
    $userRole = $doc->user ? $doc->user->role : '-';
    
    echo sprintf(
        "ID: %d | Menu ID: %d (%s) | User: %s (%s) | Title: %s\n",
        $doc->id,
        $doc->menu_id,
        $menuTitle,
        $userName,
        $userRole,
        substr($doc->title, 0, 40)
    );
}

echo "\n" . str_repeat("=", 80) . "\n";
