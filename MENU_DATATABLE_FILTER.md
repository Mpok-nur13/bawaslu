# 📊 DataTable & Filter Menu - Dokumentasi

## ✅ Fitur Baru yang Ditambahkan

### 1. **DataTables Integration**
Tabel menu sekarang menggunakan DataTables dengan fitur:
- ✅ Pagination (10, 25, 50, 100, Semua)
- ✅ Search/Pencarian real-time
- ✅ Sorting per kolom
- ✅ Responsive design
- ✅ Info jumlah data
- ✅ Bahasa Indonesia

### 2. **Filter Buttons**
Tiga tombol filter untuk melihat:
- **Semua Menu** - Tampilkan semua menu (default)
- **Menu Utama Saja** - Hanya menu tanpa parent (Level 0)
- **Submenu Saja** - Hanya menu yang punya parent (Level 1+)

### 3. **Level Badge**
Setiap menu menampilkan badge level:
- 🟢 **Utama** - Menu utama (hijau)
- 🟠 **Level 1, 2, 3...** - Submenu (orange)

---

## 🎨 Tampilan

### Filter Buttons
```
┌─────────────────────────────────────────────────────────────┐
│ [📋 Semua Menu] [📚 Menu Utama Saja] [🗂️ Submenu Saja]     │
└─────────────────────────────────────────────────────────────┘
```

### DataTable Features
```
┌─────────────────────────────────────────────────────────────┐
│ Tampilkan [25 ▼] data          Cari: [____________] 🔍     │
├─────────────────────────────────────────────────────────────┤
│ Urutan │ Struktur Menu      │ Level  │ Tipe │ Status │ Aksi│
├─────────────────────────────────────────────────────────────┤
│   0    │ Beranda            │ Utama  │ URL  │ Aktif  │ ✏️🗑️│
│   1    │ Tentang Kami       │ Utama  │ URL  │ Aktif  │ ✏️🗑️│
│   2    │ ── Visi & Misi     │ Level 1│ Page │ Aktif  │ ✏️🗑️│
│   3    │ ──── Detail Visi   │ Level 2│ Page │ Aktif  │ ✏️🗑️│
├─────────────────────────────────────────────────────────────┤
│ Menampilkan 1 sampai 4 dari 4 menu        [◀ 1 ▶]         │
└─────────────────────────────────────────────────────────────┘
```

---

## 💻 Cara Menggunakan

### 1. **Pencarian**
Ketik di kotak "Cari" untuk mencari menu berdasarkan:
- Nama menu
- Tipe (URL/Halaman)
- Status (Aktif/Tidak Aktif)
- Level

### 2. **Filter Menu Utama**
Klik tombol **"Menu Utama Saja"** untuk:
- Melihat hanya menu tanpa parent
- Sembunyikan semua submenu
- Fokus pada struktur utama

### 3. **Filter Submenu**
Klik tombol **"Submenu Saja"** untuk:
- Melihat hanya menu yang punya parent
- Sembunyikan menu utama
- Fokus pada submenu

### 4. **Lihat Semua**
Klik tombol **"Semua Menu"** untuk:
- Reset filter
- Tampilkan semua menu
- Kembali ke tampilan default

### 5. **Sorting**
Klik header kolom untuk sorting:
- Urutan (ascending/descending)
- Struktur Menu (A-Z / Z-A)
- Level (Utama → Submenu / Submenu → Utama)

### 6. **Pagination**
- Pilih jumlah data per halaman: 10, 25, 50, 100, atau Semua
- Navigasi halaman dengan tombol ◀ ▶
- Info jumlah data ditampilkan di bawah tabel

---

## 🎯 Use Cases

### Use Case 1: Cari Menu Tertentu
```
1. Ketik "visi" di kotak pencarian
2. DataTable akan filter dan tampilkan menu yang mengandung "visi"
3. Hasil: "Visi & Misi", "Detail Visi", dll.
```

### Use Case 2: Lihat Struktur Menu Utama
```
1. Klik tombol "Menu Utama Saja"
2. Tabel hanya menampilkan menu level 0
3. Hasil: Beranda, Tentang Kami, Layanan, dll.
```

### Use Case 3: Audit Semua Submenu
```
1. Klik tombol "Submenu Saja"
2. Tabel hanya menampilkan menu level 1+
3. Hasil: Semua submenu dengan parent-nya
```

### Use Case 4: Sort by Level
```
1. Klik header kolom "Level"
2. Menu akan diurutkan: Utama → Level 1 → Level 2 → dst.
3. Atau sebaliknya jika klik lagi
```

---

## 🛠️ Technical Details

### DataTables Configuration
```javascript
$('#menusTable').DataTable({
    responsive: true,
    pageLength: 25,
    lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, "Semua"]],
    order: [[0, 'asc']], // Sort by order column
    language: {
        // Indonesian language
    }
});
```

### Filter Function
```javascript
function filterMenus(type) {
    if (type === 'all') {
        table.column(2).search('').draw();
    } else if (type === 'parent') {
        table.column(2).search('Utama', true, false).draw();
    } else if (type === 'submenu') {
        table.column(2).search('Level', true, false).draw();
    }
}
```

### Column Structure
```
0: Urutan (sortable)
1: Struktur Menu (sortable)
2: Level (sortable, filterable)
3: Tipe (sortable)
4: Link (sortable)
5: Status (sortable)
6: Aksi (not sortable)
```

---

## 🎨 Styling

### Filter Button States
```css
.filter-btn {
    background: #f3f4f6;  /* Gray */
    color: #4b5563;
}

.filter-btn.active {
    background: #3b82f6;  /* Blue */
    color: white;
}
```

### Level Badges
```blade
@if($menu->depth == 0)
    <span class="bg-green-100 text-green-800">
        <i class="fas fa-home"></i> Utama
    </span>
@else
    <span class="bg-orange-100 text-orange-800">
        <i class="fas fa-level-down-alt"></i> Level {{ $menu->depth }}
    </span>
@endif
```

---

## 📊 Data Attributes

Setiap row memiliki data attributes:
```html
<tr data-depth="0" data-parent-id="null">     <!-- Menu Utama -->
<tr data-depth="1" data-parent-id="1">        <!-- Submenu Level 1 -->
<tr data-depth="2" data-parent-id="5">        <!-- Submenu Level 2 -->
```

Bisa digunakan untuk:
- Custom filtering
- JavaScript manipulation
- Styling conditional

---

## 🔧 Customization

### Ubah Default Page Length
```javascript
pageLength: 25,  // Ubah ke 10, 50, 100, dll.
```

### Ubah Default Sorting
```javascript
order: [[0, 'asc']],  // [column_index, 'asc'|'desc']
```

### Tambah Filter Custom
```javascript
function filterByStatus(status) {
    table.column(5).search(status).draw();
}
```

### Disable Sorting pada Kolom
```javascript
columnDefs: [
    {
        targets: [6],  // Column index
        orderable: false
    }
]
```

---

## 🐛 Troubleshooting

### DataTable tidak muncul
1. Pastikan jQuery sudah loaded
2. Pastikan DataTables JS/CSS sudah loaded
3. Check console untuk error
4. Clear cache: `Ctrl+Shift+R`

### Filter tidak bekerja
1. Pastikan column index benar (2 untuk Level)
2. Check JavaScript console untuk error
3. Pastikan text search sesuai dengan badge text

### Styling tidak sesuai
1. Pastikan `@push('styles')` ada di view
2. Check CSS conflict dengan Tailwind
3. Clear browser cache

---

## 📝 Changelog

### Version 2.1 (Current) - 28 November 2025
- ✅ Added DataTables integration
- ✅ Added filter buttons (All, Parent, Submenu)
- ✅ Added level badge column
- ✅ Added custom styling
- ✅ Added Indonesian language
- ✅ Improved UX with icons

### Version 2.0 (Previous)
- ✅ Nested menu unlimited depth
- ✅ Visual indentation
- ✅ Circular reference prevention

---

## 🎯 Best Practices

### 1. **Gunakan Filter untuk Navigasi Cepat**
- Menu Utama Saja → Lihat struktur utama
- Submenu Saja → Audit submenu

### 2. **Gunakan Search untuk Cari Spesifik**
- Ketik nama menu
- Ketik nama parent
- Ketik tipe link

### 3. **Gunakan Sorting untuk Organisasi**
- Sort by Order → Lihat urutan tampilan
- Sort by Level → Lihat hierarki

### 4. **Gunakan Pagination untuk Performa**
- Jangan tampilkan "Semua" jika data banyak
- Gunakan 25-50 untuk optimal

---

## 📚 Resources

### DataTables Documentation
- Official: https://datatables.net/
- Examples: https://datatables.net/examples/

### Icons (Font Awesome)
- `fa-list` - Semua Menu
- `fa-layer-group` - Menu Utama
- `fa-sitemap` - Submenu
- `fa-home` - Badge Utama
- `fa-level-down-alt` - Badge Level

---

## ✅ Summary

**Fitur Baru:**
1. ✅ DataTables dengan pagination, search, sorting
2. ✅ Filter buttons (All, Parent, Submenu)
3. ✅ Level badge untuk visual clarity
4. ✅ Responsive design
5. ✅ Bahasa Indonesia

**Benefits:**
- 🚀 Navigasi lebih cepat
- 🔍 Pencarian lebih mudah
- 📊 Organisasi lebih baik
- 🎨 Visual lebih jelas
- 📱 Mobile friendly

**Status:** ✅ **PRODUCTION READY**

---

**Dibuat:** 28 November 2025  
**Version:** 2.1  
**Status:** Complete ✅
