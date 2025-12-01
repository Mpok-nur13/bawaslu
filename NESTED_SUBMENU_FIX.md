# Perbaikan Nested Submenu Dropdown

## Masalah
Dropdown dari submenu > submenu tidak muncul saat di-hover. Nested submenu level 2 dan seterusnya tidak berfungsi dengan baik.

Contoh struktur yang bermasalah:
- **Pemilu** > **2019** > **SDM** > **SK/Laporan/dll** (4 levels)
- **Pilkada** > **2020** > **SDM** > **SK/Laporan/dll** (4 levels)

## Penyebab
1. Event listener untuk nested submenu hanya diinisialisasi sekali saat page load
2. Submenu yang di-generate secara rekursif tidak mendapat event listener yang tepat
3. Fungsi `initSubmenuDropdowns()` tidak menangani nested submenu yang lebih dalam

## Solusi
1. **Menambahkan inline event handler** pada komponen `dropdown-menu.blade.php`:
   - `onmouseenter="showNestedDropdown({{ $child->id }})"`
   - `onmouseleave="hideNestedDropdown({{ $child->id }})"`

2. **Menambahkan fungsi global** di `base.blade.php`:
   - `showNestedDropdown(menuId)` - Menampilkan nested dropdown saat hover
   - `hideNestedDropdown(menuId)` - Menyembunyikan nested dropdown saat mouse leave

3. **Menambahkan console.log** untuk debugging

## File yang Diubah
1. `resources/views/components/dropdown-menu.blade.php`
   - Menambahkan inline event handler pada setiap submenu dropdown
   - Menambahkan `style="display: none;"` pada nested dropdown

2. `resources/views/layouts/base.blade.php`
   - Menambahkan fungsi `showNestedDropdown()` dan `hideNestedDropdown()` dengan debugging
   - Fungsi ini bekerja untuk semua level nested submenu

## Cara Kerja
1. Saat mouse masuk ke submenu yang memiliki children, fungsi `showNestedDropdown()` dipanggil
2. Fungsi ini menampilkan nested dropdown dan memutar arrow
3. Saat mouse keluar, fungsi `hideNestedDropdown()` dipanggil
4. Fungsi ini menyembunyikan nested dropdown dan semua nested dropdown di dalamnya
5. Karena menggunakan inline event handler, ini bekerja untuk semua level nested submenu

## LANGKAH-LANGKAH TESTING

### 1. Clear Cache
```bash
php artisan view:clear
php artisan cache:clear
```

### 2. Clear Browser Cache
- Tekan `Ctrl + Shift + Delete` di browser
- Atau tekan `Ctrl + F5` untuk hard refresh

### 3. Test dengan File HTML Sederhana
- Buka file `test-nested-dropdown.html` di browser
- Hover ke "2019" → harus muncul dropdown dengan "SDM"
- Hover ke "SDM" → harus muncul dropdown dengan "SK, Laporan, Berita Acara"
- Lihat console log di halaman

### 4. Test Aplikasi Laravel
```bash
php artisan serve
```
- Buka `http://localhost:8000`
- Buka **Developer Console** (F12)
- Hover ke menu **Pemilu** → **2019** → **SDM**
- Lihat console log:
  - Harus ada: `🟢 showNestedDropdown called for ID: 38`
  - Harus ada: `✓ Nested dropdown displayed`
- Jika ada error, screenshot dan kirim ke developer

### 5. Debug Manual di Console
Jika masih tidak muncul, test di console browser:
```javascript
// Test apakah fungsi ada
typeof showNestedDropdown  // harus return "function"

// Test manual show dropdown
showNestedDropdown(41)  // ID dari menu SDM

// Check apakah element ada
document.getElementById('nested-41')  // harus return element, bukan null
```

### 6. Check Struktur Menu di Database
```bash
php check-nested-menus.php
```
Pastikan ada menu dengan nested children (level 3 atau lebih)

## Troubleshooting

### Jika dropdown masih tidak muncul:

1. **Check Console untuk Error**
   - Buka F12 → Console
   - Lihat apakah ada error JavaScript

2. **Check Element di Inspector**
   - Klik kanan pada menu → Inspect
   - Pastikan ada attribute `onmouseenter` dan `onmouseleave`
   - Pastikan ada element dengan id `nested-{menuId}`

3. **Check CSS**
   - Pastikan tidak ada CSS yang override `display: block`
   - Check z-index tidak tertutup element lain

4. **Check Browser Compatibility**
   - Test di browser lain (Chrome, Firefox, Edge)
   - Pastikan JavaScript enabled

## Struktur Menu yang Ditest
```
📁 Pemilu (ID: 37)
  └─ 2019 (ID: 38)
     └─ SDM (ID: 41)
        └─ SK (ID: 66)
        └─ Laporan (ID: 67)
        └─ Berita Acara (ID: 68)
        └─ LHP (ID: 69)
        └─ AKP (ID: 70)
        └─ Imbauan (ID: 71)
        └─ Saran Perbaikan (ID: 72)
        └─ Rekomendasi (ID: 73)
        └─ Surat Menyurat (ID: 74)
        └─ Program/Kegiatan (ID: 75)
        └─ Publikasi (ID: 76)
        └─ Dokumentasi (ID: 77)
```

## Catatan
- Solusi ini mendukung **unlimited nesting levels**
- Menggunakan inline event handler untuk memastikan setiap element yang di-generate secara rekursif mendapat event handler
- Lebih efisien karena tidak perlu re-initialize event listener setiap kali ada perubahan DOM
- Console.log ditambahkan untuk debugging, bisa dihapus setelah testing selesai
