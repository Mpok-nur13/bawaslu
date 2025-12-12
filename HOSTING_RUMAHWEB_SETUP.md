# Setup Storage di RumahWeb Hosting

## Masalah
Gambar tidak muncul karena RumahWeb disable symlink di shared hosting.

## Solusi 1: Via cPanel File Manager (RECOMMENDED)

### Langkah-langkah:

1. **Login ke cPanel RumahWeb**

2. **Buka File Manager**

3. **Buat folder `storage` di dalam `public_html`**
   - Masuk ke folder `public_html`
   - Klik "New Folder"
   - Nama: `storage`

4. **Copy semua isi dari `storage/app/public/` ke `public_html/storage/`**
   - Buka folder `storage/app/public/`
   - Select All files/folders (banners, profiles, documents, dll)
   - Copy
   - Paste ke `public_html/storage/`

5. **Set Permission 755**
   - Select folder `public_html/storage/`
   - Change Permissions → 755

6. **Test** - Refresh website, gambar seharusnya muncul

---

## Solusi 2: Via Script PHP (Otomatis)

Upload file `setup-storage-link.php` yang sudah saya buat, lalu:

1. Upload ke root folder (sejajar dengan `public_html`)
2. Akses: `https://sipaduswawalusumbawa.id/setup-storage-link.php`
3. Lihat hasilnya
4. Hapus file setelah selesai

---

## Solusi 3: Ubah Konfigurasi Laravel (Permanent Fix)

Ubah filesystem config agar langsung save ke `public/storage`:

### File: `config/filesystems.php`

Cari bagian `'disks'` dan ubah `'public'`:

```php
'public' => [
    'driver' => 'local',
    'root' => public_path('storage'),  // Ubah dari storage_path('app/public')
    'url' => env('APP_URL').'/storage',
    'visibility' => 'public',
    'throw' => false,
],
```

Setelah itu:
1. Buat folder `public/storage` via cPanel
2. Upload ulang semua gambar yang sudah ada
3. Gambar baru akan langsung tersimpan di `public/storage`

---

## Maintenance: Setiap Upload Gambar Baru

Jika pakai Solusi 1 atau 2, setiap kali upload gambar baru:

**Opsi A: Manual Copy**
- Copy file dari `storage/app/public/` ke `public_html/storage/`

**Opsi B: Jalankan Script**
- Akses `copy-storage-files.php` via browser

**Opsi C: Pakai Solusi 3** (Recommended untuk jangka panjang)

---

## Troubleshooting

### Gambar masih tidak muncul?

1. **Cek permission folder:**
   - `public_html/storage/` → 755
   - Files di dalamnya → 644

2. **Cek path di database:**
   ```sql
   SELECT image FROM banners LIMIT 1;
   ```
   Harusnya: `banners/filename.jpg` (tanpa `storage/` di depan)

3. **Cek URL di browser:**
   - Buka: `https://sipaduswawalusumbawa.id/storage/banners/namafile.jpg`
   - Jika 404 → folder belum ada
   - Jika 403 → permission salah

4. **Clear cache:**
   ```bash
   php artisan cache:clear
   php artisan config:clear
   php artisan view:clear
   ```

---

## Rekomendasi

Untuk RumahWeb shared hosting, **gunakan Solusi 3** (ubah config filesystem) karena:
- Tidak perlu copy manual setiap upload
- Lebih stabil
- Tidak bergantung pada symlink
- File langsung tersimpan di tempat yang benar
