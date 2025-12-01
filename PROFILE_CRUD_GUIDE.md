# Profile & Struktur Organisasi CRUD - Panduan Lengkap

## 📋 Overview
Sistem CRUD untuk mengelola data Profil Lembaga dan Struktur Organisasi dengan fitur upload foto, informasi kontak, dan pengaturan urutan tampilan.

## 🎯 Fitur Utama
- ✅ CRUD lengkap (Create, Read, Update, Delete)
- ✅ Upload foto profil dengan preview
- ✅ Drag & drop file upload
- ✅ Filter berdasarkan tipe (Profil / Struktur Organisasi)
- ✅ Pengaturan urutan tampilan
- ✅ Status aktif/nonaktif
- ✅ DataTables untuk pencarian dan sorting
- ✅ Responsive design dengan Tailwind CSS

## 📁 File Structure

### Models
- `app/Models/Profile.php` - Model untuk data profil

### Controllers
- `app/Http/Controllers/Admin/ProfileController.php` - Controller CRUD

### Views
- `resources/views/admin/profiles/index.blade.php` - Halaman list data
- `resources/views/admin/profiles/create.blade.php` - Form tambah data
- `resources/views/admin/profiles/edit.blade.php` - Form edit data

### Migrations
- `database/migrations/2025_12_01_064418_create_profiles_table.php`

### Commands
- `app/Console/Commands/UpdateProfileMenuCommand.php` - Update URL menu

## 🗄️ Database Schema

```sql
CREATE TABLE profiles (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    type VARCHAR(255) NOT NULL,           -- 'profile' atau 'structure'
    name VARCHAR(255) NOT NULL,           -- Nama lengkap
    position VARCHAR(255) NULL,           -- Jabatan
    phone VARCHAR(20) NULL,               -- Nomor HP
    email VARCHAR(255) NULL,              -- Email
    photo VARCHAR(255) NULL,              -- Path foto
    description TEXT NULL,                -- Deskripsi/biografi
    education VARCHAR(255) NULL,          -- Pendidikan
    nip VARCHAR(50) NULL,                 -- NIP
    `order` INT DEFAULT 0,                -- Urutan tampilan
    is_active BOOLEAN DEFAULT TRUE,       -- Status aktif
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);
```

## 🔗 Routes

```php
// Profile & Structure Management
Route::resource('profiles', \App\Http\Controllers\Admin\ProfileController::class);
```

### Available Routes:
- `GET /profiles?type=profile` - List profil lembaga
- `GET /profiles?type=structure` - List struktur organisasi
- `GET /profiles/create?type=profile` - Form tambah profil
- `POST /profiles` - Simpan data baru
- `GET /profiles/{id}/edit` - Form edit
- `PUT /profiles/{id}` - Update data
- `DELETE /profiles/{id}` - Hapus data

## 🎨 Field Form

### Required Fields:
- **Nama Lengkap** - Nama lengkap pejabat/pegawai
- **Foto** - Foto profil (saat create)

### Optional Fields:
- **Jabatan** - Posisi/jabatan
- **NIP** - Nomor Induk Pegawai
- **Pendidikan** - Riwayat pendidikan
- **Nomor HP** - Kontak telepon
- **Email** - Alamat email
- **Deskripsi** - Biografi singkat
- **Urutan** - Urutan tampilan (default: 0)
- **Status** - Aktif/Nonaktif (default: Aktif)

## 📸 Upload Foto

### Spesifikasi:
- **Format**: JPG, PNG, WebP
- **Ukuran Maksimal**: 5MB
- **Resolusi Rekomendasi**: 400x400px atau lebih
- **Storage**: `storage/app/public/profiles/`

### Fitur Upload:
- Click to upload
- Drag & drop support
- Live preview sebelum upload
- Auto delete foto lama saat update

## 🔧 Artisan Commands

### Update URL Menu
```bash
php artisan menu:update-profile-urls
```

Command ini akan mengupdate URL submenu:
- **Profil Lembaga** → `/profiles?type=profile`
- **Profil Pimpinan** → `/profiles?type=profile`
- **Profil Sekertariat** → `/profiles?type=structure`

## 💡 Tips Penggunaan

1. **Urutan Tampilan**
   - Gunakan angka 0 untuk posisi pertama
   - Semakin kecil angka, semakin atas posisinya
   - Contoh: 0, 1, 2, 3, dst.

2. **Upload Foto**
   - Gunakan foto dengan resolusi minimal 400x400px
   - Format WebP lebih ringan dan direkomendasikan
   - Pastikan foto memiliki rasio 1:1 (persegi)

3. **Status Aktif**
   - Hanya data dengan status "Aktif" yang tampil di website
   - Gunakan status "Nonaktif" untuk draft atau data yang sedang direview

4. **Tipe Data**
   - **Profile**: Untuk profil pejabat/pimpinan
   - **Structure**: Untuk struktur organisasi/sekretariat

## 🎯 Model Scopes

```php
// Filter berdasarkan tipe
Profile::profile()->get();        // Hanya profil
Profile::structure()->get();      // Hanya struktur organisasi

// Filter aktif
Profile::active()->get();         // Hanya yang aktif

// Urutan
Profile::ordered()->get();        // Diurutkan berdasarkan order
```

## 🔐 Validation Rules

```php
'type' => 'required|in:profile,structure',
'name' => 'required|string|max:255',
'position' => 'nullable|string|max:255',
'phone' => 'nullable|string|max:20',
'email' => 'nullable|email|max:255',
'photo' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:5120',
'description' => 'nullable|string',
'education' => 'nullable|string|max:255',
'nip' => 'nullable|string|max:50',
'order' => 'nullable|integer',
'is_active' => 'boolean'
```

## 📝 Contoh Penggunaan

### Menambah Data Profil
1. Klik menu "Profil & Struktur Organisasi" → "Profil Lembaga"
2. Klik tombol "Tambah Data"
3. Upload foto profil
4. Isi nama lengkap (wajib)
5. Isi field lainnya sesuai kebutuhan
6. Atur urutan tampilan
7. Pastikan status "Aktif" tercentang
8. Klik "Simpan Data"

### Mengedit Data
1. Klik tombol "Edit" pada data yang ingin diubah
2. Ubah informasi yang diperlukan
3. Upload foto baru jika ingin mengganti (opsional)
4. Klik "Update Data"

### Menghapus Data
1. Klik tombol "Delete" pada data yang ingin dihapus
2. Konfirmasi penghapusan
3. Data dan foto akan dihapus permanen

## ✅ Checklist Implementasi

- [x] Migration table profiles
- [x] Model Profile dengan fillable dan scopes
- [x] ProfileController dengan CRUD lengkap
- [x] View index dengan DataTables
- [x] View create dengan upload foto
- [x] View edit dengan preview foto
- [x] Routes untuk profiles
- [x] Update URL menu profil
- [x] Validation rules
- [x] File upload handling
- [x] Delete foto saat hapus data
- [x] Tailwind CSS styling
- [x] Responsive design
- [x] Drag & drop upload

## 🚀 Status
✅ **IMPLEMENTASI SELESAI** - Siap digunakan!

---
**Dibuat**: 1 Desember 2025
**Versi**: 1.0.0
