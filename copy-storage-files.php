<?php
/**
 * Alternatif: Copy files dari storage ke public (jika symlink tidak bisa)
 * Jalankan via browser: https://domain.com/copy-storage-files.php
 */

function copyDirectory($src, $dst) {
    $dir = opendir($src);
    @mkdir($dst, 0755, true);
    
    $count = 0;
    while (false !== ($file = readdir($dir))) {
        if (($file != '.') && ($file != '..')) {
            if (is_dir($src . '/' . $file)) {
                $count += copyDirectory($src . '/' . $file, $dst . '/' . $file);
            } else {
                copy($src . '/' . $file, $dst . '/' . $file);
                $count++;
            }
        }
    }
    closedir($dir);
    return $count;
}

echo "<h2>Copy Storage Files to Public</h2>";
echo "<pre>";

$storagePublic = __DIR__ . '/storage/app/public';
$publicStorage = __DIR__ . '/public/storage';

// Hapus public/storage jika ada dan bukan symlink
if (file_exists($publicStorage) && !is_link($publicStorage)) {
    echo "⚠️  Menghapus public/storage yang lama...\n";
    if (is_dir($publicStorage)) {
        array_map('unlink', glob("$publicStorage/*/*"));
        array_map('rmdir', glob("$publicStorage/*"));
        rmdir($publicStorage);
    }
}

// Buat folder public/storage
if (!file_exists($publicStorage)) {
    mkdir($publicStorage, 0755, true);
    echo "✅ Folder public/storage dibuat\n\n";
}

// Copy semua file
echo "🔄 Copying files...\n";
$count = copyDirectory($storagePublic, $publicStorage);

echo "✅ Berhasil copy $count files\n\n";

// List files
echo "<h3>Files yang di-copy:</h3>\n";
$folders = ['banners', 'profiles', 'documents', 'regulations'];
foreach ($folders as $folder) {
    $files = glob($publicStorage . '/' . $folder . '/*');
    if ($files) {
        echo "\n📁 $folder/ (" . count($files) . " files)\n";
        foreach (array_slice($files, 0, 3) as $file) {
            echo "   - " . basename($file) . "\n";
        }
        if (count($files) > 3) {
            echo "   ... dan " . (count($files) - 3) . " file lainnya\n";
        }
    }
}

echo "</pre>";

echo "<hr>";
echo "<p><strong>✅ Selesai!</strong></p>";
echo "<p>Catatan: Setiap kali upload gambar baru, jalankan script ini lagi untuk sync files.</p>";
echo "<p>Atau lebih baik: minta hosting support untuk enable symlink.</p>";
?>
