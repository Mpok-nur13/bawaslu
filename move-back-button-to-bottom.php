<?php

// Script untuk memindahkan back button dari atas ke bawah di semua index pages

$files = [
    'resources/views/admin/profiles/index.blade.php',
    'resources/views/admin/regulations/index.blade.php',
    'resources/views/admin/regulation-documents/index.blade.php',
    'resources/views/admin/users/index.blade.php',
    'resources/views/admin/posts/index.blade.php',
    'resources/views/admin/menus/index.blade.php',
    'resources/views/admin/forms/index.blade.php',
    'resources/views/admin/banners/index.blade.php',
];

foreach ($files as $file) {
    if (!file_exists($file)) {
        echo "❌ File not found: $file\n";
        continue;
    }
    
    $content = file_get_contents($file);
    
    // Remove back button from top (various patterns)
    $patterns = [
        "/<x-back-button \/>\s*\n\s*\n/",
        "/<x-back-button \/>\s*\n/",
        "/\s*<x-back-button \/>\n/",
    ];
    
    foreach ($patterns as $pattern) {
        $content = preg_replace($pattern, '', $content);
    }
    
    // Add back button before @endsection
    if (!str_contains($content, '<div class="mt-6">
        <x-back-button />
    </div>')) {
        $content = str_replace(
            '@endsection',
            '
    <div class="mt-6">
        <x-back-button />
    </div>
@endsection',
            $content
        );
    }
    
    file_put_contents($file, $content);
    echo "✓ Updated: $file\n";
}

echo "\nAll index pages updated successfully!\n";
