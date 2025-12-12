<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== CHECKING PROFILE MENU ===\n\n";

// Find Profile/Sekretariat menu
$profileMenus = App\Models\Menu::where('title', 'LIKE', '%Profil%')
    ->orWhere('title', 'LIKE', '%Sekretariat%')
    ->orWhere('title', 'LIKE', '%Struktur%')
    ->get();

echo "PROFILE/SEKRETARIAT MENUS:\n";
echo str_repeat("-", 50) . "\n";

foreach ($profileMenus as $menu) {
    echo "Menu ID: {$menu->id}\n";
    echo "  Title: {$menu->title}\n";
    echo "  URL: {$menu->url}\n";
    echo "  Full Path: {$menu->full_path}\n";
    echo "  Is Active: " . ($menu->is_active ? 'Yes' : 'No') . "\n";
    echo "\n";
}

echo "\n=== ROUTES INFO ===\n";
echo "Profile index (with tabs): /profiles\n";
echo "Profile structure direct: /profiles?type=structure\n";
echo "Profile lembaga direct: /profiles?type=profile\n";

echo "\n=== END OF CHECK ===\n";
