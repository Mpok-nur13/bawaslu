# Fix Category Dropdown in Regulation Documents

## Masalah
Ketika mengakses Pilkada 2020 > Datin > SK dan klik "Add Document", dropdown kategori menampilkan submenu dari Regulasi (KPT, PKPU, dll) padahal seharusnya menampilkan submenu dari Datin (SK, Laporan, Berita Acara, dll).

## Penyebab
Controller `RegulationDocumentController` di method `create()` dan `edit()` selalu mengambil submenu dari menu "Regulasi" saja, tidak dinamis berdasarkan menu yang sedang diakses.

## Solusi
Mengubah logika di controller agar mengambil sibling menus (menu dengan parent yang sama) dari menu yang sedang diakses.

## Perubahan

### File: `app/Http/Controllers/RegulationDocumentController.php`

#### Method `create()`
**Sebelum:**
```php
// Get regulation menus (submenu dari Regulasi)
$regulationParent = Menu::where('title', 'Regulasi')->first();
$regulationMenus = $regulationParent 
    ? Menu::where('parent_id', $regulationParent->id)->orderBy('order')->get()
    : collect([]);
```

**Sesudah:**
```php
// Get sibling menus (same parent) for dropdown
if ($menu && $menu->parent_id) {
    // Get siblings (menus with same parent)
    $regulationMenus = Menu::where('parent_id', $menu->parent_id)
        ->orderBy('order')
        ->get();
} else {
    // Fallback: Get submenu dari Regulasi
    $regulationParent = Menu::where('title', 'Regulasi')->first();
    $regulationMenus = $regulationParent 
        ? Menu::where('parent_id', $regulationParent->id)->orderBy('order')->get()
        : collect([]);
}
```

#### Method `edit()`
**Sebelum:**
```php
// Get regulation menus
$regulationParent = Menu::where('title', 'Regulasi')->first();
$regulationMenus = $regulationParent 
    ? Menu::where('parent_id', $regulationParent->id)->orderBy('order')->get()
    : collect([]);
```

**Sesudah:**
```php
// Get sibling menus (same parent as current document's menu)
$currentMenu = $regulationDocument->menu;

if ($currentMenu && $currentMenu->parent_id) {
    // Get siblings (menus with same parent)
    $regulationMenus = Menu::where('parent_id', $currentMenu->parent_id)
        ->orderBy('order')
        ->get();
} else {
    // Fallback: Get submenu dari Regulasi
    $regulationParent = Menu::where('title', 'Regulasi')->first();
    $regulationMenus = $regulationParent 
        ? Menu::where('parent_id', $regulationParent->id)->orderBy('order')->get()
        : collect([]);
}
```

## Hasil
Sekarang dropdown kategori akan menampilkan menu yang sesuai dengan konteks:

### Contoh 1: Regulasi > KPT
Dropdown akan menampilkan: KPT, PKPU, PERBAWASLU, Putusan MK, Peraturan Lain

### Contoh 2: Pilkada 2020 > Datin > SK
Dropdown akan menampilkan: SK, Laporan, Berita Acara, LHP, AKP, Imbauan, Saran Perbaikan, Rekomendasi, Surat Menyurat, Program/Kegiatan, Publikasi, Dokumentasi

### Contoh 3: Pemilu 2019 > SDM > SK
Dropdown akan menampilkan: SK, Penanganan Pelanggaran, Pengawasan, Keuangan, Hukum, Penyelesaian Sengketa, Humas, Datin

## Testing
1. Akses **Regulasi > KPT** → Klik "Add Document" → Dropdown harus menampilkan submenu Regulasi
2. Akses **Pilkada 2020 > Datin > SK** → Klik "Add Document" → Dropdown harus menampilkan submenu Datin
3. Akses **Pemilu 2019 > SDM > SK** → Klik "Add Document" → Dropdown harus menampilkan submenu SDM
4. Test juga untuk menu lain di Pemilu dan Pilkada

## Catatan
Controller Anggota (`app/Http/Controllers/Anggota/RegulationDocumentController.php`) sudah benar dari awal, tidak perlu diubah.
