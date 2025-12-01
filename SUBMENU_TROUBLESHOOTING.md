# Troubleshooting Submenu Tidak Muncul

## Masalah
Submenu yang dibuat di dashboard admin (seperti SDM, dll) tidak muncul di frontend navbar.

## Penyebab Umum

### 1. Menu Tidak Aktif
**Cek:** Pastikan menu parent dan submenu memiliki status `is_active = 1`

**Solusi:**
- Buka `/menus` di admin dashboard
- Pastikan toggle status menu berwarna hijau (aktif)
- Jika merah, klik untuk mengaktifkan

### 2. Parent ID Tidak Benar
**Cek:** Pastikan submenu memiliki `parent_id` yang benar

**Solusi:**
```sql
-- Cek struktur menu di database
SELECT id, title, parent_id, is_active, `order` FROM menus ORDER BY parent_id, `order`;
```

### 3. Order Tidak Diset
**Cek:** Menu tanpa order mungkin tidak muncul di urutan yang benar

**Solusi:**
- Set order untuk setiap menu (0, 1, 2, dst)
- Menu dengan order lebih kecil muncul lebih dulu

### 4. Cache Issue
**Cek:** Laravel mungkin cache query menu

**Solusi:**
```bash
php artisan cache:clear
php artisan view:clear
php artisan config:clear
```

## Cara Debug

### 1. Cek Database Langsung
```sql
-- Lihat semua menu
SELECT id, title, parent_id, is_active, `order` 
FROM menus 
ORDER BY parent_id, `order`;

-- Lihat menu dengan children
SELECT 
    p.id as parent_id,
    p.title as parent_title,
    c.id as child_id,
    c.title as child_title,
    c.is_active as child_active
FROM menus p
LEFT JOIN menus c ON c.parent_id = p.id
WHERE p.parent_id IS NULL
ORDER BY p.order, c.order;
```

### 2. Test dengan Tinker
```bash
php artisan tinker
```

Lalu jalankan:
```php
// Get all menus
$menus = \App\Models\Menu::all();
echo "Total: " . $menus->count() . "\n";

// Get tree
$tree = \App\Models\Menu::getTree();
echo "Root menus: " . $tree->count() . "\n";

// Display structure
foreach ($tree as $menu) {
    echo $menu->title . " (Children: " . $menu->activeChildren->count() . ")\n";
    foreach ($menu->activeChildren as $child) {
        echo "  - " . $child->title . "\n";
    }
}
```

### 3. Cek di View
Tambahkan debug code di `resources/views/layouts/base.blade.php`:

```php
@php
    $menus = \App\Models\Menu::getTree();
    // Debug: uncomment untuk lihat struktur
    // dd($menus->toArray());
@endphp
```

## Solusi Cepat

### Opsi 1: Recreate Submenu
1. Hapus submenu yang bermasalah
2. Buat ulang dengan:
   - Title: SDM (atau nama lain)
   - Parent Menu: Pilih menu parent yang benar
   - URL: /sdm (atau URL yang sesuai)
   - Order: 1, 2, 3, dst
   - Status: Aktif (toggle hijau)

### Opsi 2: Update Manual via Database
```sql
-- Aktifkan semua menu
UPDATE menus SET is_active = 1;

-- Set order untuk menu yang belum punya
UPDATE menus SET `order` = id WHERE `order` IS NULL OR `order` = 0;

-- Cek hasil
SELECT id, title, parent_id, is_active, `order` FROM menus ORDER BY parent_id, `order`;
```

### Opsi 3: Refresh Migration (HATI-HATI: Akan hapus data!)
```bash
# Backup dulu!
php artisan db:seed --class=MenuSeeder

# Atau manual backup
mysqldump -u root -p database_name menus > menus_backup.sql

# Refresh (akan hapus semua data menu!)
php artisan migrate:refresh --path=database/migrations/2025_11_26_000001_create_menus_table.php
```

## Checklist Verifikasi

Setelah fix, pastikan:

- [ ] Menu parent muncul di navbar
- [ ] Hover menu parent menampilkan dropdown
- [ ] Submenu muncul di dropdown
- [ ] Klik submenu membuka URL yang benar
- [ ] Nested submenu (level 3) juga muncul jika ada
- [ ] Mobile menu juga menampilkan submenu
- [ ] Tidak ada error di console browser (F12)

## Struktur Menu yang Benar

Contoh struktur yang benar:

```
Beranda (parent_id: NULL, is_active: 1, order: 0)
Tentang (parent_id: NULL, is_active: 1, order: 1)
  ├─ Profil (parent_id: 2, is_active: 1, order: 0)
  ├─ Visi Misi (parent_id: 2, is_active: 1, order: 1)
  └─ SDM (parent_id: 2, is_active: 1, order: 2)
      ├─ Struktur Organisasi (parent_id: 5, is_active: 1, order: 0)
      └─ Daftar Pegawai (parent_id: 5, is_active: 1, order: 1)
Blog (parent_id: NULL, is_active: 1, order: 2)
```

## File yang Terlibat

1. **Model:** `app/Models/Menu.php`
   - Method `getTree()` - Ambil menu tree
   - Method `activeChildren()` - Relasi ke submenu aktif

2. **View:** `resources/views/layouts/base.blade.php`
   - Line ~60: Loop menu di navbar
   - Line ~70: Dropdown submenu

3. **Component:** `resources/views/components/mobile-menu-item.blade.php`
   - Recursive component untuk mobile menu

## Kontak Support

Jika masih bermasalah:
1. Screenshot struktur menu di admin dashboard
2. Screenshot hasil query database
3. Screenshot console error (F12 di browser)
4. Kirim ke developer

---

**Update terakhir:** 1 Desember 2025
