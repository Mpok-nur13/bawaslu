# Quick Test: Nested Menu Dropdown

## ✅ LANGKAH CEPAT

### 1. Build Assets (WAJIB!)
```bash
npm run build
```

### 2. Clear Cache (WAJIB!)
```bash
php artisan view:clear
php artisan cache:clear
```

### 3. Jalankan Server
```bash
php artisan serve
```

### 4. Buka Browser
- URL: `http://localhost:8000`
- Tekan `F12` untuk buka Developer Console
- Tekan `Ctrl + F5` untuk hard refresh (clear browser cache)

### 4. Test Menu
1. **Hover ke "Pemilu"** → Dropdown harus muncul
2. **Hover ke "2019"** → Nested dropdown harus muncul di samping kanan
3. **Hover ke "SDM"** → Nested dropdown level 3 harus muncul
4. **Lihat Console** → Harus ada log:
   ```
   🟢 showNestedDropdown called for ID: 38
   Elements found: {nested: true, arrow: true}
   ✓ Nested dropdown displayed
   ```

### 5. Jika Masih Tidak Muncul

#### A. Test File HTML Standalone
```bash
# Buka file ini di browser
test-nested-dropdown.html
```
- Jika file HTML berhasil → masalah di Laravel
- Jika file HTML gagal → masalah di browser/JavaScript

#### B. Test Manual di Console
Ketik di console browser:
```javascript
// 1. Check fungsi ada
typeof showNestedDropdown
// Output harus: "function"

// 2. Test manual
showNestedDropdown(38)
// Lihat apakah dropdown muncul

// 3. Check element
document.getElementById('nested-38')
// Output harus: <div class="nested-dropdown" ...>
// Jika null → element tidak ada di DOM
```

#### C. Check Attribute di HTML
1. Klik kanan pada menu "2019" → Inspect
2. Pastikan ada:
   ```html
   <div class="relative submenu-dropdown" 
        data-submenu-id="38" 
        onmouseenter="showNestedDropdown(38)" 
        onmouseleave="hideNestedDropdown(38)">
   ```
3. Jika tidak ada attribute `onmouseenter` → file belum ter-update

#### D. Force Refresh
1. Tutup semua tab browser
2. Buka browser baru
3. Tekan `Ctrl + Shift + Delete` → Clear cache
4. Buka `http://localhost:8000` lagi

## 🐛 Common Issues

### Issue 1: "showNestedDropdown is not defined"
**Solusi:**
- Clear browser cache (`Ctrl + F5`)
- Check file `base.blade.php` ada fungsi `showNestedDropdown`

### Issue 2: Element tidak ditemukan
**Solusi:**
- Check console: `document.getElementById('nested-38')`
- Jika null → menu tidak ada di database atau tidak aktif
- Run: `php check-nested-menus.php`

### Issue 3: Dropdown muncul tapi langsung hilang
**Solusi:**
- Check CSS z-index
- Check apakah ada JavaScript lain yang interfere
- Check console untuk error

### Issue 4: Dropdown muncul di posisi salah
**Solusi:**
- Check CSS `.nested-dropdown` position
- Check parent element position

## 📞 Jika Masih Bermasalah

Kirim screenshot:
1. Console log (F12 → Console)
2. Element inspector (klik kanan menu → Inspect)
3. Network tab (F12 → Network) untuk check file loaded

Dan info:
- Browser & versi (Chrome 120, Firefox 121, dll)
- Error message di console
- Apakah test HTML standalone berhasil?
