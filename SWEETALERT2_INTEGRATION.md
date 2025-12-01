# SweetAlert2 Integration - Dokumentasi

## ✅ SweetAlert2 Berhasil Diintegrasikan

Alert confirmation default browser telah diganti dengan SweetAlert2 yang lebih menarik dan modern.

## 🎯 Fitur SweetAlert2

### Tampilan Modern
- ✅ Design yang menarik dan profesional
- ✅ Animasi smooth
- ✅ Icon yang jelas (warning, success, error, info)
- ✅ Responsive di semua device
- ✅ Customizable colors dan text

### User Experience
- ✅ Lebih jelas dan informatif
- ✅ Tombol yang lebih besar dan mudah diklik
- ✅ Pesan yang dapat dikustomisasi
- ✅ Reverse buttons (Batal di kiri, Hapus di kanan)

## 📋 File yang Dimodifikasi

### Layout Admin
✅ **resources/views/layouts/admin.blade.php**
   - Tambah SweetAlert2 CSS
   - Tambah SweetAlert2 JS
   - Tambah fungsi global `confirmDelete()`
   - Auto-attach ke semua form dengan class `delete-form`

### Views yang Diupdate
✅ **resources/views/admin/pages/index.blade.php**
✅ **resources/views/admin/menus/index.blade.php**
✅ **resources/views/admin/categories/index.blade.php**
✅ **resources/views/admin/posts/index.blade.php**
✅ **resources/views/admin/users/index.blade.php**
✅ **resources/views/admin/users/show.blade.php**
✅ **resources/views/admin/banners/index.blade.php**

## 💻 Cara Penggunaan

### 1. Automatic (Recommended)
Tambahkan class `delete-form` dan attribute `data-message` ke form:

```html
<form action="{{ route('model.destroy', $id) }}" 
      method="POST" 
      class="inline delete-form" 
      data-message="Data ini akan dihapus permanen!">
    @csrf
    @method('DELETE')
    <button type="submit" class="text-red-600">Hapus</button>
</form>
```

### 2. Manual (Custom)
Panggil fungsi `confirmDelete()` secara manual:

```html
<form action="{{ route('model.destroy', $id) }}" 
      method="POST" 
      onsubmit="confirmDelete(event, 'Pesan custom Anda')">
    @csrf
    @method('DELETE')
    <button type="submit">Hapus</button>
</form>
```

### 3. Custom SweetAlert2
Untuk kebutuhan khusus, gunakan SweetAlert2 langsung:

```javascript
Swal.fire({
    title: 'Judul Custom',
    text: 'Pesan custom',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#dc2626',
    cancelButtonColor: '#6b7280',
    confirmButtonText: 'Ya!',
    cancelButtonText: 'Tidak'
}).then((result) => {
    if (result.isConfirmed) {
        // Action here
    }
});
```

## 🎨 Tampilan SweetAlert2

### Before (Browser Default)
```
┌─────────────────────────────┐
│ Yakin ingin menghapus?      │
│                             │
│    [OK]    [Cancel]         │
└─────────────────────────────┘
```

### After (SweetAlert2)
```
┌─────────────────────────────────────┐
│         ⚠️                          │
│                                     │
│   Apakah Anda yakin?                │
│                                     │
│   Data ini akan dihapus permanen!   │
│                                     │
│   [Batal]        [Ya, Hapus!]       │
└─────────────────────────────────────┘
```

## 🔧 Konfigurasi

### Global Function
```javascript
function confirmDelete(event, message = 'Data ini akan dihapus permanen!') {
    event.preventDefault();
    
    Swal.fire({
        title: 'Apakah Anda yakin?',
        text: message,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc2626',  // Red
        cancelButtonColor: '#6b7280',   // Gray
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal',
        reverseButtons: true            // Batal di kiri
    }).then((result) => {
        if (result.isConfirmed) {
            event.target.submit();
        }
    });
}
```

### Auto-attach Script
```javascript
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.delete-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            const message = this.dataset.message || 'Data ini akan dihapus permanen!';
            confirmDelete(e, message);
        });
    });
});
```

## 📦 CDN yang Digunakan

### CSS
```html
<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
```

### JavaScript
```html
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
```

## 🎯 Contoh Pesan Custom

### Menu dengan Submenu
```html
<form class="delete-form" 
      data-message="Menu ini memiliki submenu! Semua submenu juga akan terhapus!">
```

### User dengan Data Terkait
```html
<form class="delete-form" 
      data-message="User ini akan dihapus permanen! Semua postingan user akan tetap ada.">
```

### Data Biasa
```html
<form class="delete-form" 
      data-message="Halaman ini akan dihapus permanen!">
```

## 💡 Icon yang Tersedia

SweetAlert2 mendukung berbagai icon:

- `success` - ✅ Checkmark hijau
- `error` - ❌ X merah
- `warning` - ⚠️ Triangle kuning
- `info` - ℹ️ Info biru
- `question` - ❓ Question mark

## 🎨 Customization Options

### Colors
```javascript
confirmButtonColor: '#dc2626',  // Red
cancelButtonColor: '#6b7280',   // Gray
```

### Buttons
```javascript
confirmButtonText: 'Ya, Hapus!',
cancelButtonText: 'Batal',
reverseButtons: true  // Swap button positions
```

### Animation
```javascript
showClass: {
    popup: 'animate__animated animate__fadeInDown'
},
hideClass: {
    popup: 'animate__animated animate__fadeOutUp'
}
```

## 🚀 Advanced Usage

### Success Callback
```javascript
Swal.fire({
    title: 'Berhasil!',
    text: 'Data telah dihapus',
    icon: 'success',
    timer: 2000,
    showConfirmButton: false
});
```

### Loading State
```javascript
Swal.fire({
    title: 'Menghapus...',
    text: 'Mohon tunggu',
    allowOutsideClick: false,
    didOpen: () => {
        Swal.showLoading();
    }
});
```

### Input Dialog
```javascript
Swal.fire({
    title: 'Masukkan alasan',
    input: 'textarea',
    inputPlaceholder: 'Tulis alasan...',
    showCancelButton: true
}).then((result) => {
    if (result.isConfirmed) {
        console.log(result.value);
    }
});
```

## 📱 Responsive Design

SweetAlert2 otomatis responsive:
- Desktop: Modal center dengan width optimal
- Tablet: Menyesuaikan lebar layar
- Mobile: Full width dengan padding

## ✨ Keuntungan

### 1. **User Experience**
- Lebih jelas dan informatif
- Design modern dan menarik
- Animasi smooth

### 2. **Developer Experience**
- Easy to implement
- Highly customizable
- Good documentation

### 3. **Consistency**
- Semua alert menggunakan style yang sama
- Branding consistent (red color)
- Professional look

## 🎉 Kesimpulan

✅ SweetAlert2 berhasil diintegrasikan
✅ Semua form delete menggunakan SweetAlert2
✅ Pesan dapat dikustomisasi per form
✅ Tampilan modern dan menarik
✅ User experience lebih baik
✅ Easy to maintain dan extend

Sekarang semua confirmation dialog terlihat lebih profesional dan user-friendly! 🎊
