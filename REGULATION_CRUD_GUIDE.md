# CRUD Regulasi - Panduan Lengkap

## ✅ Fitur yang Sudah Dibuat

### 1. Database
- **Table:** `regulations`
- **Fields:**
  - title (judul regulasi)
  - number (nomor regulasi, misal: UU No. 7 Tahun 2017)
  - type (jenis: undang-undang, pkpu, perbawaslu, kpt, putusan-mk, peraturan-lain)
  - description (deskripsi)
  - file_path, file_name, file_size (file PDF)
  - issued_date (tanggal terbit)
  - issued_by (diterbitkan oleh)
  - is_active (status aktif)
  - download_count (jumlah download)
  - user_id (uploader)
  - timestamps, soft_deletes

### 2. Model
- **File:** `app/Models/Regulation.php`
- **Features:**
  - Relasi ke User
  - Scopes: ofType(), active()
  - Attributes: type_label, file_size_human
  - Method: incrementDownload()

### 3. Controller
- **File:** `app/Http/Controllers/RegulationController.php`
- **Methods:**
  - index() - List dengan filter & search
  - create() - Form tambah
  - store() - Simpan data + upload file
  - edit() - Form edit
  - update() - Update data + replace file
  - destroy() - Hapus data + file
  - download() - Download file + increment counter
  - toggleStatus() - Toggle aktif/nonaktif

### 4. Routes
```php
// CRUD
Route::resource('regulations', RegulationController::class);

// Additional
Route::get('/regulations/{regulation}/download', 'download');
Route::patch('/regulations/{regulation}/toggle-status', 'toggleStatus');
```

### 5. Views
- `resources/views/admin/regulations/index.blade.php` - List data
- `resources/views/admin/regulations/create.blade.php` - Form tambah
- `resources/views/admin/regulations/edit.blade.php` - Form edit

## 📋 Cara Menggunakan

### Akses Menu
1. Login ke admin dashboard
2. Klik menu "Regulasi" di sidebar
3. URL: `/regulations`

### Tambah Regulasi
1. Klik tombol "Tambah Regulasi"
2. Isi form:
   - Jenis Regulasi (required)
   - Judul (required)
   - Nomor (optional)
   - Deskripsi (optional)
   - File PDF (required, max 10MB)
   - Tanggal Terbit (optional)
   - Diterbitkan Oleh (optional)
   - Status Aktif (checkbox)
3. Klik "Simpan"

### Edit Regulasi
1. Klik tombol "Edit" (icon pensil)
2. Ubah data yang diperlukan
3. Upload file baru jika perlu (optional)
4. Klik "Update"

### Hapus Regulasi
1. Klik tombol "Hapus" (icon trash)
2. Konfirmasi penghapusan
3. Data dan file akan terhapus

### Download Regulasi
1. Klik tombol "Download" (icon download)
2. File PDF akan terdownload
3. Counter download otomatis bertambah

### Toggle Status
1. Klik tombol status (hijau/abu-abu)
2. Status akan berubah aktif/nonaktif
3. Hanya regulasi aktif yang tampil di frontend

### Filter & Search
1. Pilih jenis regulasi di dropdown
2. Ketik keyword di search box
3. Klik "Filter"

## 🎨 Integrasi dengan Menu Frontend

Untuk menampilkan regulasi di frontend (menu Regulasi), buat controller dan view baru:

### Frontend Controller
```php
// app/Http/Controllers/RegulationFrontendController.php
public function index($type)
{
    $regulations = Regulation::ofType($type)
        ->active()
        ->latest()
        ->paginate(20);
    
    return view('frontend.regulations', compact('regulations', 'type'));
}
```

### Frontend Routes
```php
Route::get('/regulasi/{type}', [RegulationFrontendController::class, 'index'])
    ->name('frontend.regulations');
```

### Update Menu URL
Di admin menu management, update URL submenu regulasi:
- Undang-Undang: `/regulasi/undang-undang`
- PKPU: `/regulasi/pkpu`
- PERBAWASLU: `/regulasi/perbawaslu`
- KPT: `/regulasi/kpt`
- Putusan MK: `/regulasi/putusan-mk`
- Peraturan Lain: `/regulasi/peraturan-lain`

## 📊 Statistik

Dashboard bisa menampilkan:
- Total regulasi per jenis
- Total download
- Regulasi terbaru
- Regulasi paling banyak didownload

## 🔒 Security

- ✅ Authentication required (middleware auth)
- ✅ File validation (PDF only, max 10MB)
- ✅ CSRF protection
- ✅ Soft delete (data bisa di-restore)
- ✅ User tracking (siapa yang upload)

## 📝 Next Steps

1. Tambahkan menu "Regulasi" di sidebar admin
2. Buat frontend view untuk menampilkan regulasi
3. Tambahkan search & filter di frontend
4. Buat widget "Regulasi Terbaru" di homepage
5. Tambahkan breadcrumb di detail regulasi

---

**Created:** 1 Desember 2025
**Status:** ✅ Ready to Use
