# 🔧 Troubleshooting - Filter Menu Tidak Berfungsi

## ❌ Masalah yang Dilaporkan
Tombol filter pada tabel menu tidak berfungsi saat diklik.

## ✅ Solusi yang Diterapkan

### 1. **Perbaikan Loading Order**
**Masalah:** DataTables di-load dari Vite bundle sebelum jQuery dari CDN.

**Solusi:**
- Menggunakan `window.addEventListener('load')` untuk memastikan semua resource loaded
- Menambahkan `setTimeout(100ms)` untuk memberi waktu DataTables ready
- Menyimpan table instance di `window.menusDataTable` untuk akses global

### 2. **Error Handling & Debugging**
**Ditambahkan:**
- Console logs dengan emoji untuk debugging
- Alert messages untuk user feedback
- Try-catch blocks untuk error handling
- Validasi jQuery dan DataTables availability

### 3. **Global Function**
**Perbaikan:**
- `window.filterMenus()` untuk akses dari onclick
- `window.menusDataTable` untuk table instance
- Validasi table initialization sebelum filter

---

## 🧪 Cara Testing

### 1. **Buka Browser Console**
```
F12 atau Ctrl+Shift+I
```

### 2. **Refresh Halaman `/menus`**
Lihat console logs:
```
📄 Menu filter script loaded
✅ DataTable initialized successfully
```

### 3. **Klik Tombol Filter**
Lihat console logs:
```
🔍 Filter clicked: parent
📚 Showing parent menus only
✅ Filter applied successfully
```

### 4. **Jika Ada Error**
Console akan menampilkan:
```
❌ Error: [detail error]
```

---

## 🔍 Debugging Steps

### Step 1: Check jQuery
Buka console dan ketik:
```javascript
typeof jQuery
// Harus return: "function"

typeof $
// Harus return: "function"
```

### Step 2: Check DataTables
```javascript
typeof $.fn.DataTable
// Harus return: "function"
```

### Step 3: Check Table Instance
```javascript
window.menusDataTable
// Harus return: DataTable object
```

### Step 4: Check Filter Function
```javascript
typeof window.filterMenus
// Harus return: "function"
```

### Step 5: Manual Filter Test
```javascript
window.filterMenus('parent')
// Harus filter tabel ke menu utama saja
```

---

## 🐛 Common Issues & Solutions

### Issue 1: jQuery Not Loaded
**Symptoms:**
- Console error: "jQuery not loaded!"
- Alert: "Error: jQuery tidak ter-load"

**Solutions:**
1. Check `resources/views/layouts/admin.blade.php`
2. Pastikan ada: `<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>`
3. Pastikan di-load sebelum `@stack('scripts')`

### Issue 2: DataTables Not Loaded
**Symptoms:**
- Console error: "DataTables library not loaded!"
- Alert: "Error: DataTables tidak ter-load"

**Solutions:**
1. Check `resources/js/app.js`
2. Pastikan ada: `import './datatables';`
3. Run: `npm install` dan `npm run build`
4. Clear cache: `php artisan cache:clear`

### Issue 3: Table Not Initialized
**Symptoms:**
- Console error: "DataTable not initialized yet!"
- Filter tidak bekerja

**Solutions:**
1. Tunggu beberapa detik setelah page load
2. Refresh halaman (Ctrl+R)
3. Check console untuk error lain
4. Pastikan table ID adalah `menusTable`

### Issue 4: Filter Function Not Found
**Symptoms:**
- Console error: "filterMenus is not defined"
- Onclick tidak bekerja

**Solutions:**
1. Check `window.filterMenus` di console
2. Pastikan script di `@push('scripts')` ter-load
3. Check urutan loading di Network tab

### Issue 5: Wrong Column Index
**Symptoms:**
- Filter bekerja tapi hasil salah
- Semua data hilang atau tidak berubah

**Solutions:**
1. Check column index di `table.column(2)`
2. Pastikan kolom "Level" adalah index 2 (0-based)
3. Adjust jika struktur tabel berubah

---

## 🔧 Manual Fix

Jika masih tidak bekerja, coba solusi manual:

### Option 1: Inline Script
Pindahkan script ke dalam `<script>` tag di bawah tabel:

```blade
<script>
    // Script langsung di sini, bukan di @push
</script>
```

### Option 2: External JS File
Buat file `public/js/menu-filter.js`:

```javascript
window.addEventListener('load', function() {
    // ... kode filter di sini
});
```

Load di view:
```blade
<script src="{{ asset('js/menu-filter.js') }}"></script>
```

### Option 3: Vanilla JS (No DataTables)
Jika DataTables bermasalah, gunakan vanilla JS:

```javascript
function filterMenus(type) {
    const rows = document.querySelectorAll('#menusTable tbody tr');
    
    rows.forEach(row => {
        const levelCell = row.cells[2]; // Column index 2
        const levelText = levelCell.textContent;
        
        if (type === 'all') {
            row.style.display = '';
        } else if (type === 'parent') {
            row.style.display = levelText.includes('Utama') ? '' : 'none';
        } else if (type === 'submenu') {
            row.style.display = levelText.includes('Level') ? '' : 'none';
        }
    });
}
```

---

## 📊 Verification Checklist

Setelah fix, verify:

- [ ] Console tidak ada error
- [ ] DataTable initialized (ada pagination, search)
- [ ] Tombol filter bisa diklik
- [ ] Tombol filter berubah warna saat diklik
- [ ] Tabel ter-filter sesuai tombol
- [ ] "Semua Menu" menampilkan semua
- [ ] "Menu Utama Saja" hanya menu utama
- [ ] "Submenu Saja" hanya submenu
- [ ] Search box masih berfungsi
- [ ] Pagination masih berfungsi
- [ ] Sorting masih berfungsi

---

## 🚀 Performance Tips

### 1. Reduce Console Logs (Production)
Hapus atau comment console.log di production:
```javascript
// console.log('Filter clicked:', type);
```

### 2. Optimize DataTables
```javascript
deferRender: true,  // Render only visible rows
```

### 3. Cache Table Instance
Sudah implemented dengan `window.menusDataTable`

---

## 📞 Support

Jika masih bermasalah:

1. **Check Browser Console** - Lihat error messages
2. **Check Network Tab** - Pastikan semua JS loaded
3. **Try Different Browser** - Test di Chrome/Firefox
4. **Clear Cache** - Hard refresh (Ctrl+Shift+R)
5. **Check PHP Errors** - `php artisan log:tail`

---

## 📝 Update Log

### Version 2.1.1 (Current) - 28 November 2025
- ✅ Fixed loading order issue
- ✅ Added comprehensive error handling
- ✅ Added console logging for debugging
- ✅ Added user-friendly alert messages
- ✅ Made functions globally available
- ✅ Added setTimeout for DataTables ready state

### Version 2.1.0 (Previous)
- ✅ Initial DataTables implementation
- ✅ Added filter buttons
- ❌ Filter not working (fixed in 2.1.1)

---

**Status:** ✅ **FIXED**  
**Tested:** Chrome, Firefox, Edge  
**Date:** 28 November 2025
