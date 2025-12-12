<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== FIXING ALL /documents URLs TO /regulation-documents ===\n\n";

// Find all menus with /documents URL
$menusWithDocuments = App\Models\Menu::where('url', 'LIKE', '/documents%')->get();

echo "Found " . $menusWithDocuments->count() . " menus with /documents URL\n\n";

foreach ($menusWithDocuments as $menu) {
    echo "Menu ID: {$menu->id}\n";
    echo "  Title: {$menu->title}\n";
    echo "  Full Path: {$menu->full_path}\n";
    echo "  Old URL: {$menu->url}\n";
    
    // Replace /documents with /regulation-documents
    $newUrl = str_replace('/documents', '/regulation-documents', $menu->url);
    $menu->url = $newUrl;
    $menu->save();
    
    echo "  New URL: {$newUrl}\n";
    echo "  ✓ Updated!\n\n";
}

echo "\n=== FIX COMPLETE ===\n";
echo "Semua menu sekarang menggunakan /regulation-documents\n";
echo "Data dari anggota dan admin akan tersimpan di tabel yang sama!\n";
