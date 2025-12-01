# Integrasi Page dan Menu - Dokumentasi

## Overview
Fitur ini menambahkan sistem manajemen halaman (Pages) dan mengintegrasikannya dengan sistem Menu, sehingga menu dapat mengarah ke URL eksternal atau halaman internal.

## Fitur yang Ditambahkan

### 1. Model Page
- **Lokasi**: `app/Models/Page.php`
- **Fields**:
  - `title`: Judul halaman
  - `slug`: URL-friendly identifier
  - `content`: Konten halaman
  - `excerpt`: Ringkasan singkat
  - `meta_title`: SEO meta title
  - `meta_description`: SEO meta description
  - `is_active`: Status aktif/nonaktif
  - Soft deletes enabled

### 2. Relasi Menu-Page
- **Model Menu** diupdate dengan:
  - `page_id`: Foreign key ke tabel pages
  - `link_type`: Enum ('url' atau 'page')
  - Method `getActualUrlAttribute()`: Mengembalikan URL yang sesuai berdasarkan tipe link

### 3. CRUD Pages
**Routes**:
- `GET /pages` - List semua halaman (admin)
- `GET /pages/create` - Form buat halaman baru
- `POST /pages` - Simpan halaman baru
- `GET /pages/{page}/edit` - Form edit halaman
- `PUT /pages/{page}` - Update halaman
- `DELETE /pages/{page}` - Hapus halaman
- `PATCH /pages/{page}/toggle-status` - Toggle status aktif/nonaktif

**Frontend Route**:
- `GET /page/{slug}` - Tampilkan halaman di frontend

### 4. CRUD Menu (Updated)
**Form Create/Edit Menu** sekarang memiliki:
- Radio button untuk memilih tipe link (URL atau Page)
- Input URL (tampil jika tipe = URL)
- Dropdown pilihan Page (tampil jika tipe = Page)
- JavaScript untuk toggle field berdasarkan pilihan

**Index Menu** menampilkan:
- Kolom "Tipe" dengan badge warna
- Kolom "Link" yang menampilkan URL atau nama halaman

### 5. Views

**Admin Pages**:
- `resources/views/admin/pages/index.blade.php` - List halaman
- `resources/views/admin/pages/create.blade.php` - Form buat halaman
- `resources/views/admin/pages/edit.blade.php` - Form edit halaman

**Frontend**:
- `resources/views/page.blade.php` - Template tampilan halaman

**Admin Menu (Updated)**:
- `resources/views/admin/menus/create.blade.php` - Form dengan pilihan URL/Page
- `resources/views/admin/menus/edit.blade.php` - Form edit dengan pilihan URL/Page
- `resources/views/admin/menus/index.blade.php` - List dengan kolom tipe dan link

### 6. Sidebar Admin
Link "Pages" ditambahkan di sidebar admin antara "Categories" dan "Menus"

### 7. Navbar Frontend
Navbar sekarang menggunakan `$menu->actual_url` yang otomatis mengembalikan:
- URL manual jika tipe = 'url'
- Route ke halaman jika tipe = 'page'

## Cara Penggunaan

### Membuat Halaman Baru
1. Login ke admin dashboard
2. Klik menu "Pages" di sidebar
3. Klik tombol "Buat Halaman Baru"
4. Isi form:
   - Judul Halaman (required)
   - Slug (opsional, auto-generate dari judul)
   - Ringkasan
   - Konten
   - Meta Title & Description (untuk SEO)
   - Centang "Aktifkan halaman"
5. Klik "Simpan Halaman"

### Membuat Menu dengan Link ke Halaman
1. Login ke admin dashboard
2. Klik menu "Menus" di sidebar
3. Klik tombol "Buat Menu Baru"
4. Isi form:
   - Judul Menu (required)
   - Pilih "Pilih Halaman" pada Tipe Link
   - Pilih halaman dari dropdown
   - Atur urutan
   - Centang "Aktifkan menu ini"
5. Klik "Simpan Menu"

### Membuat Menu dengan URL Manual
1. Login ke admin dashboard
2. Klik menu "Menus" di sidebar
3. Klik tombol "Buat Menu Baru"
4. Isi form:
   - Judul Menu (required)
   - Pilih "URL Manual" pada Tipe Link
   - Masukkan URL (bisa eksternal atau internal)
   - Atur urutan
   - Centang "Aktifkan menu ini"
5. Klik "Simpan Menu"

## Database Schema

### Tabel `pages`
```sql
- id (bigint, primary key)
- title (varchar)
- slug (varchar, unique)
- content (text, nullable)
- excerpt (text, nullable)
- meta_title (varchar, nullable)
- meta_description (text, nullable)
- is_active (boolean, default true)
- created_at (timestamp)
- updated_at (timestamp)
- deleted_at (timestamp, nullable)
```

### Tabel `menus` (Updated)
```sql
- id (bigint, primary key)
- title (varchar)
- slug (varchar)
- url (varchar, nullable)
- page_id (bigint, nullable, foreign key to pages.id)
- link_type (enum: 'url', 'page', default 'url')
- order (integer)
- is_active (boolean)
- created_at (timestamp)
- updated_at (timestamp)
- deleted_at (timestamp, nullable)
```

## Sample Data
Seeder `PageSeeder` menyediakan 3 contoh halaman:
1. Tentang Kami
2. Kontak
3. Profil

Jalankan dengan: `php artisan db:seed --class=PageSeeder`

## Validasi

### Page
- `title`: required, max 255 karakter
- `slug`: optional, unique, max 255 karakter
- `content`: optional
- `excerpt`: optional
- `meta_title`: optional, max 255 karakter
- `meta_description`: optional

### Menu
- `title`: required, max 255 karakter
- `link_type`: required, harus 'url' atau 'page'
- `url`: required jika link_type = 'url'
- `page_id`: required jika link_type = 'page', harus ada di tabel pages
- `order`: optional, integer
- `is_active`: optional, boolean

## Fitur Tambahan
- Auto-generate slug dari title
- Toggle status aktif/nonaktif
- Soft delete untuk pages
- SEO-friendly dengan meta tags
- Responsive design
- DataTables untuk list pages

## Notes
- Jika page dihapus, menu yang terkait akan memiliki `page_id = null` (on delete set null)
- Slug otomatis di-generate dari title jika tidak diisi
- Halaman hanya tampil di frontend jika `is_active = true`
- Menu menggunakan accessor `actual_url` untuk mendapatkan URL yang tepat
