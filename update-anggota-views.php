<?php

// Script untuk update route names di anggota views

$files = [
    'resources/views/anggota/regulation-documents/index.blade.php',
    'resources/views/anggota/regulation-documents/create.blade.php',
    'resources/views/anggota/regulation-documents/edit.blade.php',
];

foreach ($files as $file) {
    if (!file_exists($file)) {
        echo "❌ File not found: $file\n";
        continue;
    }
    
    $content = file_get_contents($file);
    
    // Replace route names
    $content = str_replace('regulation-documents.', 'anggota.regulation-documents.', $content);
    
    // Replace extends layout
    $content = str_replace("@extends('layouts.app')", "@extends('layouts.admin')", $content);
    
    file_put_contents($file, $content);
    echo "✓ Updated: $file\n";
}

echo "\nAll anggota views updated successfully!\n";
