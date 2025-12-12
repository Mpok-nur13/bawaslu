# Upload Tracking Fix - Post Status Detection

## Masalah yang Diperbaiki

User yang mengupload dokumen tidak terdeteksi di dashboard admin dan table user, padahal sudah mengupload tetapi post status masih menunjukkan 0.

## Penyebab Masalah

1. **Dashboard Controller**: Menggunakan `withCount('regulationDocuments')` tetapi view menggunakan `$author->posts_count`
2. **User Index**: Menggunakan `$user->posts->count()` yang tidak efisien dan tidak menghitung regulation documents
3. **Tidak ada tracking gabungan**: Sistem tidak menggabungkan posts dan regulation documents sebagai "uploads"

## Perbaikan yang Dilakukan

### 1. Dashboard Controller (`app/Http/Controllers/DashboardController.php`)

```php
// SEBELUM
$topAuthors = User::withCount('regulationDocuments')
    ->orderBy('regulation_documents_count', 'desc')
    ->take(5)
    ->get();

// SESUDAH  
$topAuthors = User::withCount(['posts', 'regulationDocuments'])
    ->orderByRaw('(posts_count + regulation_documents_count) desc')
    ->take(5)
    ->get();
```

Menambahkan statistik baru:
```php
'total_regulation_documents' => \App\Models\RegulationDocument::count(),
'anggota_users' => User::where('role', 'anggota')->count(),
```

### 2. User Controller (`app/Http/Controllers/UserController.php`)

```php
// SEBELUM
$users = User::latest()->get();

// SESUDAH
$users = User::withCount(['posts', 'regulationDocuments'])->latest()->get();
```

### 3. Dashboard View (`resources/views/admin/dashboard.blade.php`)

- Mengubah "Top Authors" menjadi "Top Contributors"
- Menampilkan total uploads (posts + documents): `{{ $author->posts_count + $author->regulation_documents_count }}`
- Mengubah card "Banners" menjadi "Documents" dengan statistik yang relevan

### 4. User Index View (`resources/views/admin/users/index.blade.php`)

```php
// SEBELUM
<span class="px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
    {{ $user->posts->count() }} posts
</span>

// SESUDAH
<div class="text-xs space-y-1">
    <div class="px-2 py-1 font-semibold rounded-full bg-blue-100 text-blue-800">
        {{ $user->posts_count }} posts
    </div>
    <div class="px-2 py-1 font-semibold rounded-full bg-green-100 text-green-800">
        {{ $user->regulation_documents_count }} docs
    </div>
</div>
```

## Hasil Setelah Perbaikan

### Data Aktual yang Terdeteksi:
- **Robi Ridwan**: 13 uploads (0 posts + 13 docs)
- **Yuniazma Zeliana**: 10 uploads (9 posts + 1 docs)  
- **Agus Ariyanto**: 1 uploads (0 posts + 1 docs)
- **Sahidullah**: 1 uploads (0 posts + 1 docs)

### Statistik Dashboard:
- Total users: 10
- Total posts: 9
- Total regulation documents: 16
- Anggota users: 8
- Active anggota (with uploads): 3

## Verifikasi

✅ Semua upload dari anggota sekarang terdeteksi dengan benar
✅ Dashboard menampilkan top contributors berdasarkan total uploads
✅ User index menampilkan breakdown posts dan documents
✅ Tidak ada mismatch antara count dan data aktual
✅ Performance lebih baik dengan `withCount()` daripada `->count()`

## Catatan

- Sistem sekarang menggabungkan posts (biasanya dari admin) dan regulation documents (dari anggota) sebagai "uploads"
- Dashboard lebih akurat menampilkan kontribusi setiap user
- User anggota yang aktif mengupload dokumen sekarang terlihat jelas di dashboard