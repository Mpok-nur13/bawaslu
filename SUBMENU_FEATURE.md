# Fitur Submenu - Dokumentasi

## ✅ Fitur yang Ditambahkan

Sistem menu sekarang mendukung **submenu/dropdown** dengan struktur parent-child yang tidak terbatas.

## 🎯 Fitur Utama

### 1. **Parent-Child Relationship**
- Menu dapat memiliki parent (menjadi submenu)
- Menu parent dapat memiliki banyak submenu
- Struktur hierarki yang jelas

### 2. **Dropdown di Navbar**
- **Desktop**: Hover untuk menampilkan dropdown submenu
- **Mobile**: Klik untuk expand/collapse submenu
- Animasi smooth dan responsive

### 3. **Admin Panel**
- Pilihan parent menu saat create/edit
- Tampilan hierarki di list menu
- Badge jumlah submenu
- Indikator visual submenu (└─)

## 📋 Cara Penggunaan

### Membuat Menu Utama (Parent)
1. Login ke admin dashboard
2. Klik menu **"Menus"** di sidebar
3. Klik **"+ Buat Menu Baru"**
4. Isi form:
   - **Judul Menu**: Contoh "Tentang"
   - **Parent Menu**: Pilih **"-- Menu Utama (Tanpa Parent) --"**
   - **Tipe Link**: Pilih URL atau Halaman
   - Isi URL atau pilih halaman
   - Atur urutan
   - Centang "Aktifkan menu ini"
5. Klik **"Simpan Menu"**

### Membuat Submenu
1. Klik **"+ Buat Menu Baru"**
2. Isi form:
   - **Judul Menu**: Contoh "Profil"
   - **Parent Menu**: Pilih **"Tentang"** (menu parent yang sudah dibuat)
   - **Tipe Link**: Pilih URL atau Halaman
   - Isi URL atau pilih halaman
   - Atur urutan
   - Centang "Aktifkan menu ini"
3. Klik **"Simpan Menu"**

### Membuat Submenu Kedua, Ketiga, dst
Ulangi langkah membuat submenu di atas. Anda bisa membuat submenu sebanyak yang diinginkan untuk satu parent menu.

## 🎨 Tampilan

### Desktop Navbar
```
┌─────────────────────────────────────────┐
│ Home  Tentang ▼  Berita  Kontak        │
│         │                               │
│         └─ Profil                       │
│         └─ Visi Misi                    │
│         └─ Struktur Organisasi          │
└─────────────────────────────────────────┘
```

### Mobile Navbar
```
┌─────────────────────────┐
│ Home                    │
│ Tentang ▼               │
│   └─ Profil             │
│   └─ Visi Misi          │
│   └─ Struktur Organisasi│
│ Berita                  │
│ Kontak                  │
└─────────────────────────┘
```

### Admin List Menu
```
┌──────────────────────────────────────────────────────────┐
│ Urutan │ Judul              │ Parent │ Tipe │ Status    │
├──────────────────────────────────────────────────────────┤
│   1    │ Home               │   -    │ URL  │ Aktif     │
│   2    │ Tentang (3 submenu)│   -    │ URL  │ Aktif     │
│   1    │ └─ Profil          │ Tentang│ Page │ Aktif     │
│   2    │ └─ Visi Misi       │ Tentang│ Page │ Aktif     │
│   3    │ └─ Struktur Org    │ Tentang│ Page │ Aktif     │
│   3    │ Berita             │   -    │ URL  │ Aktif     │
└──────────────────────────────────────────────────────────┘
```

## 🔧 Perubahan Database

### Migration: `add_parent_id_to_menus_table`
Menambahkan kolom:
- `parent_id` (nullable, foreign key ke menus.id)
- Cascade delete: jika parent dihapus, submenu juga terhapus

### Schema Tabel `menus` (Updated)
```sql
- id (bigint, primary key)
- parent_id (bigint, nullable, foreign key to menus.id)
- title (varchar)
- slug (varchar)
- url (varchar, nullable)
- page_id (bigint, nullable, foreign key to pages.id)
- link_type (enum: 'url', 'page')
- order (integer)
- is_active (boolean)
- created_at (timestamp)
- updated_at (timestamp)
- deleted_at (timestamp, nullable)
```

## 📝 Model Updates

### Menu Model - Relasi Baru
```php
// Relasi ke parent
public function parent()
{
    return $this->belongsTo(Menu::class, 'parent_id');
}

// Relasi ke children/submenu
public function children()
{
    return $this->hasMany(Menu::class, 'parent_id')->orderBy('order');
}

// Relasi ke children yang aktif
public function activeChildren()
{
    return $this->hasMany(Menu::class, 'parent_id')
                ->where('is_active', true)
                ->orderBy('order');
}

// Check if menu has children
public function hasChildren()
{
    return $this->children()->count() > 0;
}
```

### Menu Model - Scope Baru
```php
// Scope untuk mendapatkan menu parent saja
public function scopeParentOnly($query)
{
    return $query->whereNull('parent_id');
}
```

## 🎨 Frontend Implementation

### Desktop Dropdown (Hover)
- Menggunakan Tailwind CSS `group` utility
- Dropdown muncul saat hover
- Animasi opacity dan visibility
- Z-index tinggi agar tidak tertutup

### Mobile Dropdown (Click)
- JavaScript function `toggleSubmenu(menuId)`
- Toggle class `hidden`
- Rotate arrow icon
- Smooth transition

## 🔍 Validasi

### Create/Update Menu
- `parent_id`: optional, harus ada di tabel menus
- Tidak boleh memilih dirinya sendiri sebagai parent
- Validasi: `not_in:` + menu id saat update

## 💡 Tips & Best Practices

### 1. **Struktur Menu yang Baik**
```
✅ BAIK:
- Home
- Tentang
  - Profil
  - Visi Misi
  - Struktur Organisasi
- Berita
- Kontak

❌ HINDARI:
- Menu terlalu banyak level (max 1 level submenu)
- Submenu terlalu banyak (max 5-7 item)
```

### 2. **Urutan Menu**
- Parent menu: gunakan urutan 1, 2, 3, dst
- Submenu: gunakan urutan 1, 2, 3, dst (dalam parent yang sama)
- Urutan submenu tidak mempengaruhi urutan parent

### 3. **Penamaan Menu**
- Judul singkat dan jelas
- Hindari judul terlalu panjang di submenu
- Gunakan istilah yang familiar untuk user

### 4. **Cascade Delete**
- Hati-hati saat menghapus parent menu
- Semua submenu akan ikut terhapus
- Konfirmasi akan muncul jika menu memiliki submenu

## 🎯 Contoh Use Case

### Use Case 1: Website Pemerintahan
```
- Beranda
- Profil
  - Sejarah
  - Visi & Misi
  - Struktur Organisasi
  - Tugas & Fungsi
- Berita
- Layanan
  - Pengaduan
  - Informasi Publik
  - Download
- Kontak
```

### Use Case 2: Website Perusahaan
```
- Home
- About Us
  - Company Profile
  - Our Team
  - Careers
- Products
  - Product A
  - Product B
  - Product C
- Services
- Contact
```

## 🚀 Testing

### Test Scenario 1: Create Parent Menu
1. Buat menu "Tentang" tanpa parent
2. Verifikasi muncul di navbar
3. Verifikasi tidak ada dropdown

### Test Scenario 2: Create Submenu
1. Buat menu "Profil" dengan parent "Tentang"
2. Verifikasi muncul di list dengan indikator └─
3. Verifikasi "Tentang" di navbar sekarang ada dropdown
4. Hover/klik "Tentang", verifikasi "Profil" muncul

### Test Scenario 3: Multiple Submenu
1. Buat 3 submenu untuk "Tentang"
2. Verifikasi badge "3 submenu" muncul
3. Verifikasi semua submenu muncul di dropdown

### Test Scenario 4: Delete Parent
1. Hapus menu parent yang memiliki submenu
2. Verifikasi konfirmasi muncul
3. Verifikasi semua submenu ikut terhapus

### Test Scenario 5: Mobile Responsive
1. Buka di mobile/resize browser
2. Klik menu dengan submenu
3. Verifikasi submenu expand/collapse
4. Verifikasi arrow icon rotate

## 📦 Files Modified

### Models
- ✅ `app/Models/Menu.php` - Tambah relasi parent/children

### Controllers
- ✅ `app/Http/Controllers/MenuController.php` - Update CRUD dengan parent_id

### Views
- ✅ `resources/views/admin/menus/create.blade.php` - Tambah field parent
- ✅ `resources/views/admin/menus/edit.blade.php` - Tambah field parent
- ✅ `resources/views/admin/menus/index.blade.php` - Tampilan hierarki
- ✅ `resources/views/layouts/base.blade.php` - Dropdown navbar

### Database
- ✅ `database/migrations/xxx_add_parent_id_to_menus_table.php`

## ✨ Kesimpulan

Fitur submenu telah berhasil diimplementasikan dengan:
- ✅ Struktur parent-child yang fleksibel
- ✅ Dropdown responsive (desktop & mobile)
- ✅ Admin panel yang user-friendly
- ✅ Validasi yang ketat
- ✅ Cascade delete untuk data integrity

Sistem siap digunakan untuk membuat menu navigasi yang kompleks!
