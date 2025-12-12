# Implementasi Tombol Back

## Komponen Back Button

Telah dibuat komponen reusable untuk tombol back di:
`resources/views/components/back-button.blade.php`

### Penggunaan

```blade
<!-- Default: Kembali ke home -->
<x-back-button />

<!-- Custom URL -->
<x-back-button :url="route('documents.index')" />

<!-- Custom URL dan Text -->
<x-back-button :url="route('documents.index')" text="Kembali ke Daftar Dokumen" />
```

## Posisi Tombol

- **Index Pages**: Tombol back diletakkan di **bawah tabel/konten** (sebelum @endsection)
- **Create/Edit Pages**: Tombol back diletakkan di **atas form** untuk navigasi cepat

## View yang Sudah Ditambahkan Tombol Back

### Documents
- ✅ `resources/views/admin/documents/index.blade.php`
- ✅ `resources/views/admin/documents/create.blade.php`
- ✅ `resources/views/admin/documents/edit.blade.php`

### Profiles
- ✅ `resources/views/admin/profiles/index.blade.php`
- ✅ `resources/views/admin/profiles/create.blade.php`
- ✅ `resources/views/admin/profiles/edit.blade.php`

### Regulations
- ✅ `resources/views/admin/regulations/index.blade.php`
- ✅ `resources/views/admin/regulations/create.blade.php`
- ✅ `resources/views/admin/regulations/edit.blade.php`

### Menus
- ✅ `resources/views/admin/menus/index.blade.php`

### Forms
- ✅ `resources/views/admin/forms/index.blade.php`

### Banners
- ✅ `resources/views/admin/banners/index.blade.php`

### Users
- ✅ `resources/views/admin/users/index.blade.php`

### Posts
- ✅ `resources/views/admin/posts/index.blade.php`

## Fitur

- Icon arrow left (←) untuk indikasi visual
- Default URL: route('home') - kembali ke beranda
- Default text: "Kembali ke Beranda"
- Styling Bootstrap: `btn btn-secondary mb-3`
- Mudah dikustomisasi per halaman

## Contoh Implementasi

```blade
<!-- Di halaman edit document -->
<x-back-button 
    :url="route('documents.index', ['menu_id' => $document->menu_id])" 
    text="Kembali ke Daftar Dokumen" 
/>

<!-- Di halaman create profile -->
<x-back-button 
    :url="route('profiles.index', ['type' => $type])" 
    text="Kembali ke Daftar" 
/>

<!-- Default ke home -->
<x-back-button />
```

## Manfaat

1. **Navigasi Mudah**: User dapat dengan cepat kembali ke halaman sebelumnya
2. **Konsisten**: Semua halaman memiliki tombol back dengan style yang sama
3. **Reusable**: Komponen dapat digunakan di semua view
4. **Fleksibel**: URL dan text dapat dikustomisasi sesuai kebutuhan
