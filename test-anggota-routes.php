<?php
/**
 * Test Script - Verifikasi Route Anggota
 * 
 * Script ini untuk memverifikasi bahwa route anggota hanya memiliki:
 * - Dashboard (GET)
 * - Create Document (GET)
 * - Store Document (POST)
 * 
 * Dan TIDAK memiliki:
 * - Index/List Documents
 * - Edit Document
 * - Update Document
 * - Delete Document
 * - Download Document
 */

echo "=== VERIFIKASI ROUTE ANGGOTA ===\n\n";

// Baca file routes
$routesContent = file_get_contents('routes/web.php');

// Cari section anggota routes
preg_match('/\/\/ Anggota Routes.*?}\);/s', $routesContent, $matches);

if (empty($matches)) {
    echo "❌ Tidak menemukan section Anggota Routes\n";
    exit(1);
}

$anggotaSection = $matches[0];

echo "Route Anggota yang ditemukan:\n";
echo str_repeat("-", 50) . "\n";
echo $anggotaSection . "\n";
echo str_repeat("-", 50) . "\n\n";

// Check yang HARUS ADA
$requiredRoutes = [
    'dashboard' => "Route::get('/dashboard'",
    'create' => "Route::get('/regulation-documents/create'",
    'store' => "Route::post('/regulation-documents'"
];

$allRequired = true;
foreach ($requiredRoutes as $name => $pattern) {
    if (strpos($anggotaSection, $pattern) !== false) {
        echo "✅ Route '$name' ditemukan\n";
    } else {
        echo "❌ Route '$name' TIDAK ditemukan\n";
        $allRequired = false;
    }
}

echo "\n";

// Check yang TIDAK BOLEH ADA
$forbiddenRoutes = [
    'index' => "Route::get('/regulation-documents',",
    'edit' => "regulation-documents/{",
    'update' => "Route::put",
    'destroy' => "Route::delete",
    'download' => "/download',"
];

$allClean = true;
foreach ($forbiddenRoutes as $name => $pattern) {
    if (strpos($anggotaSection, $pattern) !== false) {
        echo "❌ Route '$name' masih ada (HARUS DIHAPUS)\n";
        $allClean = false;
    } else {
        echo "✅ Route '$name' sudah dihapus\n";
    }
}

echo "\n";

// Check Controller
echo "=== VERIFIKASI CONTROLLER ANGGOTA ===\n\n";

$controllerContent = file_get_contents('app/Http/Controllers/Anggota/RegulationDocumentController.php');

// Check method yang HARUS ADA
$requiredMethods = ['create', 'store'];
foreach ($requiredMethods as $method) {
    if (preg_match('/public function ' . $method . '\s*\(/', $controllerContent)) {
        echo "✅ Method '$method()' ditemukan\n";
    } else {
        echo "❌ Method '$method()' TIDAK ditemukan\n";
        $allRequired = false;
    }
}

echo "\n";

// Check method yang TIDAK BOLEH ADA
$forbiddenMethods = ['index', 'edit', 'update', 'destroy', 'download', 'show'];
foreach ($forbiddenMethods as $method) {
    if (preg_match('/public function ' . $method . '\s*\(/', $controllerContent)) {
        echo "❌ Method '$method()' masih ada (HARUS DIHAPUS)\n";
        $allClean = false;
    } else {
        echo "✅ Method '$method()' sudah dihapus\n";
    }
}

echo "\n" . str_repeat("=", 50) . "\n";

if ($allRequired && $allClean) {
    echo "✅ SEMUA VERIFIKASI BERHASIL!\n";
    echo "Anggota hanya bisa UPLOAD dokumen saja.\n";
    exit(0);
} else {
    echo "❌ MASIH ADA MASALAH!\n";
    echo "Periksa kembali routes dan controller.\n";
    exit(1);
}
