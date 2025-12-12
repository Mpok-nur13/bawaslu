<?php
/**
 * RUMAHWEB STORAGE SETUP
 * Script khusus untuk RumahWeb hosting (symlink disabled)
 * Akses: https://sipaduswawalusumbawa.id/setup-storage-link.php
 */

function copyDirectory($src, $dst) {
    if (!file_exists($src)) return 0;
    
    $dir = opendir($src);
    @mkdir($dst, 0755, true);
    
    $count = 0;
    while (false !== ($file = readdir($dir))) {
        if (($file != '.') && ($file != '..')) {
            if (is_dir($src . '/' . $file)) {
                $count += copyDirectory($src . '/' . $file, $dst . '/' . $file);
            } else {
                if (copy($src . '/' . $file, $dst . '/' . $file)) {
                    chmod($dst . '/' . $file, 0644);
                    $count++;
                }
            }
        }
    }
    closedir($dir);
    return $count;
}

echo "<!DOCTYPE html><html><head><meta charset='utf-8'><title>RumahWeb Storage Setup</title>";
echo "<style>body{font-family:Arial;max-width:800px;margin:50px auto;padding:20px;}";
echo "pre{background:#f5f5f5;padding:15px;border-radius:5px;overflow-x:auto;}";
echo ".success{color:green;} .error{color:red;} .warning{color:orange;}</style></head><body>";

echo "<h1>🔧 RumahWeb Storage Setup</h1>";
echo "<p>Hosting: <strong>RumahWeb</strong> (Symlink disabled)</p>";
echo "<hr>";

$storagePublic = __DIR__ . '/storage/app/public';
$publicStorage = __DIR__ . '/public/storage';

echo "<h2>Langkah 1: Cek Folder</h2><pre>";

// Cek storage/app/public
if (!file_exists($storagePublic)) {
    echo "<span class='error'>❌ Folder storage/app/public tidak ada</span>\n";
    mkdir($storagePublic, 0755, true);
    echo "<span class='success'>✅ Folder berhasil dibuat</span>\n";
} else {
    echo "<span class='success'>✅ Folder storage/app/public ada</span>\n";
}

// Cek public/storage
if (file_exists($publicStorage) && is_link($publicStorage)) {
    echo "<span class='warning'>⚠️  Symbolic link terdeteksi (tidak akan berfungsi di RumahWeb)</span>\n";
    unlink($publicStorage);
    echo "<span class='success'>✅ Symbolic link dihapus</span>\n";
}

echo "</pre>";

echo "<h2>Langkah 2: Copy Files</h2><pre>";

// Buat folder public/storage
if (!file_exists($publicStorage)) {
    mkdir($publicStorage, 0755, true);
    echo "<span class='success'>✅ Folder public/storage dibuat</span>\n";
}

// Copy semua file
$folders = ['banners', 'profiles', 'documents', 'regulations', 'regulation-documents'];
$totalFiles = 0;

foreach ($folders as $folder) {
    $src = $storagePublic . '/' . $folder;
    $dst = $publicStorage . '/' . $folder;
    
    if (file_exists($src)) {
        $count = copyDirectory($src, $dst);
        if ($count > 0) {
            echo "📁 $folder/ → $count files copied\n";
            $totalFiles += $count;
        }
    }
}

if ($totalFiles > 0) {
    echo "\n<span class='success'>✅ Total $totalFiles files berhasil di-copy</span>\n";
} else {
    echo "\n<span class='warning'>⚠️  Tidak ada file untuk di-copy (mungkin belum ada upload)</span>\n";
}

echo "</pre>";

echo "<h2>Langkah 3: Test Akses</h2><pre>";

// Test beberapa file
$testFolders = ['banners', 'profiles'];
$foundFiles = false;

foreach ($testFolders as $folder) {
    $files = glob($publicStorage . '/' . $folder . '/*');
    if ($files && count($files) > 0) {
        $foundFiles = true;
        echo "\n📁 <strong>$folder/</strong> (" . count($files) . " files)\n";
        foreach (array_slice($files, 0, 2) as $file) {
            $filename = basename($file);
            $url = '/storage/' . $folder . '/' . $filename;
            echo "   → <a href='$url' target='_blank'>$filename</a>\n";
        }
    }
}

if (!$foundFiles) {
    echo "<span class='warning'>⚠️  Belum ada file untuk di-test</span>\n";
}

echo "</pre>";

echo "<h2>✅ Setup Selesai!</h2>";
echo "<div style='background:#d4edda;padding:15px;border-radius:5px;border:1px solid #c3e6cb;'>";
echo "<h3>Langkah Selanjutnya:</h3>";
echo "<ol>";
echo "<li><strong>Refresh website Anda</strong> - Gambar seharusnya sudah muncul</li>";
echo "<li><strong>Hapus file ini</strong> untuk keamanan: <code>setup-storage-link.php</code></li>";
echo "<li><strong>Setiap upload gambar baru</strong>, jalankan script ini lagi ATAU gunakan <code>copy-storage-files.php</code></li>";
echo "</ol>";
echo "</div>";

echo "<div style='background:#fff3cd;padding:15px;border-radius:5px;border:1px solid #ffc107;margin-top:20px;'>";
echo "<h3>⚠️ Penting untuk RumahWeb:</h3>";
echo "<ul>";
echo "<li>Symlink <strong>tidak berfungsi</strong> di shared hosting RumahWeb</li>";
echo "<li>Files harus di-<strong>copy manual</strong> dari storage ke public</li>";
echo "<li>Atau ubah config Laravel (lihat <code>HOSTING_RUMAHWEB_SETUP.md</code>)</li>";
echo "</ul>";
echo "</div>";

echo "</body></html>";
?>
