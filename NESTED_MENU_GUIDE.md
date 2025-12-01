# 📚 Panduan Menu Bertingkat (Nested Menu)

## 🎯 Fitur Utama

Sistem menu BAWASLU sekarang mendukung **menu bertingkat tak terbatas**:
- Menu Utama
  - Submenu Level 1
    - Submenu Level 2
      - Submenu Level 3
        - ... dan seterusnya

## 🏗️ Cara Kerja

### 1. **Membuat Menu Utama**
- Buka `/menus/create`
- Isi form menu
- **Kosongkan field "Parent Menu"** atau pilih "-- Menu Utama (Tanpa Parent) --"
- Klik "Simpan Menu"

### 2. **Membuat Submenu (Level 1)**
- Buka `/menus/create`
- Isi form menu
- **Pilih menu utama** di dropdown "Parent Menu"
- Klik "Simpan Menu"

### 3. **Membuat Sub-submenu (Level 2)**
- Buka `/menus/create`
- Isi form menu
- **Pilih submenu level 1** di dropdown "Parent Menu"
  - Dropdown akan menampilkan: `── Nama Submenu`
- Klik "Simpan Menu"

### 4. **Membuat Sub-sub-submenu (Level 3+)**
- Sama seperti di atas
- Pilih parent yang lebih dalam
- Dropdown akan menampilkan: `──── Nama Sub-submenu`

## 📋 Contoh Struktur

```
Beranda                          (Menu Utama)
Tentang Kami                     (Menu Utama)
├── Visi & Misi                  (Submenu Level 1)
├── Struktur Organisasi          (Submenu Level 1)
│   ├── Ketua                    (Submenu Level 2)
│   ├── Wakil Ketua              (Submenu Level 2)
│   └── Anggota                  (Submenu Level 2)
│       ├── Divisi Hukum         (Submenu Level 3)
│       └── Divisi Teknis        (Submenu Level 3)
└── Sejarah                      (Submenu Level 1)
Layanan                          (Menu Utama)
├── Pengaduan                    (Submenu Level 1)
├── Informasi Publik             (Submenu Level 1)
└── Kontak                       (Submenu Level 1)
```

## 🎨 Tampilan di Admin Panel

### Index Page (`/menus`)
Menu ditampilkan dengan **indentasi visual**:
- **Menu Utama** → Tanpa indentasi, font bold
- **── Submenu** → Indentasi 1 level
- **──── Sub-submenu** → Indentasi 2 level
- **────── Sub-sub-submenu** → Indentasi 3 level

### Dropdown Parent Menu
Saat membuat/edit menu, dropdown menampilkan hierarki:
```
-- Menu Utama (Tanpa Parent) --
Beranda
Tentang Kami
── Visi & Misi
── Struktur Organisasi
──── Ketua
──── Wakil Ketua
──── Anggota
────── Divisi Hukum
────── Divisi Teknis
── Sejarah
Layanan
── Pengaduan
── Informasi Publik
── Kontak
```

## 🔒 Validasi & Keamanan

### 1. **Circular Reference Prevention**
Sistem mencegah menu menjadi parent dari dirinya sendiri atau dari ancestor-nya.

**Contoh yang TIDAK DIIZINKAN:**
```
Menu A
└── Menu B
    └── Menu C
        └── Menu A  ❌ (Menu A tidak bisa jadi child dari Menu C)
```

### 2. **Cascade Delete**
Saat menghapus menu yang memiliki submenu:
- Semua submenu akan ikut terhapus
- Sistem akan menampilkan warning sebelum menghapus
- Contoh: Hapus "Tentang Kami" → semua submenu di bawahnya juga terhapus

### 3. **Edit Warning**
Saat edit menu yang memiliki submenu:
- Sistem menampilkan warning
- Jika parent diubah, semua submenu akan ikut berpindah

## 💻 Penggunaan di Frontend

### Menampilkan Menu di Navbar

```blade
@php
    $menus = App\Models\Menu::getTree(); // Get root menus with children
@endphp

<nav>
    @foreach($menus as $menu)
        @if($menu->is_active)
            <div class="menu-item">
                <a href="{{ $menu->actual_url }}">{{ $menu->title }}</a>
                
                @if($menu->activeChildren->count() > 0)
                    <ul class="submenu">
                        @foreach($menu->activeChildren as $submenu)
                            <li>
                                <a href="{{ $submenu->actual_url }}">{{ $submenu->title }}</a>
                                
                                @if($submenu->activeChildren->count() > 0)
                                    <ul class="sub-submenu">
                                        @foreach($submenu->activeChildren as $subSubmenu)
                                            <li>
                                                <a href="{{ $subSubmenu->actual_url }}">{{ $subSubmenu->title }}</a>
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        @endif
    @endforeach
</nav>
```

### Menampilkan Menu Rekursif (Unlimited Depth)

```blade
{{-- Component: menu-item.blade.php --}}
@foreach($menus as $menu)
    @if($menu->is_active)
        <li class="menu-level-{{ $menu->depth }}">
            <a href="{{ $menu->actual_url }}">{{ $menu->title }}</a>
            
            @if($menu->activeChildren->count() > 0)
                <ul class="submenu">
                    @include('components.menu-item', ['menus' => $menu->activeChildren])
                </ul>
            @endif
        </li>
    @endif
@endforeach
```

## 🛠️ Method Helper di Model Menu

### 1. `getTree($parentId = null)`
Mendapatkan menu dalam bentuk tree structure.

```php
$rootMenus = Menu::getTree(); // Get all root menus
$submenus = Menu::getTree(1); // Get children of menu ID 1
```

### 2. `getFlatListWithIndentation($excludeId = null)`
Mendapatkan menu dalam bentuk flat list dengan indentasi (untuk dropdown).

```php
$allMenus = Menu::getFlatListWithIndentation();
$menusExcept5 = Menu::getFlatListWithIndentation(5); // Exclude menu ID 5
```

### 3. `ancestors()`
Mendapatkan semua parent (parent, grandparent, dst).

```php
$menu = Menu::find(10);
$ancestors = $menu->ancestors(); // Collection of parent menus
```

### 4. `descendants()`
Mendapatkan semua children (children, grandchildren, dst).

```php
$menu = Menu::find(1);
$descendants = $menu->descendants(); // All nested children
```

### 5. `depth` (Attribute)
Mendapatkan kedalaman menu (0 = root, 1 = level 1, dst).

```php
$menu = Menu::find(5);
echo $menu->depth; // 0, 1, 2, 3, ...
```

### 6. `full_path` (Attribute)
Mendapatkan path lengkap menu.

```php
$menu = Menu::find(10);
echo $menu->full_path; // "Tentang Kami > Struktur Organisasi > Anggota"
```

### 7. `canBeParentOf($menuId)`
Cek apakah menu bisa jadi parent dari menu lain.

```php
$menu = Menu::find(1);
if ($menu->canBeParentOf(5)) {
    // Menu 1 bisa jadi parent dari menu 5
}
```

## 📊 Database Structure

```sql
menus
├── id (PK)
├── parent_id (FK → menus.id) ← Kunci untuk nested menu
├── title
├── slug
├── url
├── page_id (FK → pages.id)
├── link_type (enum: 'url', 'page')
├── order
├── is_active
├── created_at
├── updated_at
└── deleted_at (soft delete)
```

**Relasi:**
- `parent_id = NULL` → Menu Utama
- `parent_id = 1` → Submenu dari menu ID 1
- `parent_id = 5` → Submenu dari menu ID 5

## 🎯 Best Practices

### 1. **Penamaan Menu**
- Gunakan nama yang jelas dan deskriptif
- Hindari nama yang terlalu panjang untuk submenu
- Contoh bagus: "Visi & Misi", "Struktur Organisasi"
- Contoh kurang bagus: "Klik di sini untuk melihat visi dan misi kami"

### 2. **Kedalaman Menu**
- Maksimal 3-4 level untuk UX yang baik
- Terlalu dalam akan membingungkan user
- Jika perlu lebih dari 4 level, pertimbangkan restructure

### 3. **Urutan Menu**
- Gunakan field "order" untuk mengatur urutan
- Nomor lebih kecil = muncul lebih dulu
- Contoh: 0, 10, 20, 30 (beri jarak untuk fleksibilitas)

### 4. **Status Aktif/Tidak Aktif**
- Parent tidak aktif → submenu tidak akan muncul
- Submenu tidak aktif → hanya submenu itu yang tidak muncul
- Gunakan untuk hide menu sementara tanpa menghapus

## 🐛 Troubleshooting

### Menu tidak muncul di frontend
1. Cek status `is_active` = true
2. Cek parent menu juga aktif
3. Cek query di view menggunakan `active()` scope

### Dropdown parent menu kosong
1. Pastikan ada menu yang sudah dibuat
2. Saat edit, menu sendiri tidak muncul di dropdown (by design)
3. Descendant tidak muncul di dropdown (prevent circular reference)

### Error saat hapus menu
1. Pastikan tidak ada foreign key constraint
2. Soft delete akan menghapus menu + semua submenu
3. Cek log error untuk detail

### Submenu tidak tersusun dengan benar
1. Cek field `parent_id` di database
2. Cek field `order` untuk urutan
3. Clear cache: `php artisan cache:clear`

## 📝 Changelog

### Version 2.0 (Current)
- ✅ Nested menu unlimited depth
- ✅ Hierarchical dropdown dengan indentasi
- ✅ Circular reference prevention
- ✅ Cascade delete
- ✅ Visual indentation di index page
- ✅ Helper methods (ancestors, descendants, depth, full_path)
- ✅ Improved UI/UX

### Version 1.0 (Previous)
- ✅ Basic menu CRUD
- ✅ Single level submenu
- ✅ Active/inactive toggle

---

**Dibuat:** 28 November 2025  
**Status:** Production Ready ✅  
**Dokumentasi:** Complete ✅
