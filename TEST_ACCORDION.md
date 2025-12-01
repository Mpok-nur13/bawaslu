# Test Accordion Function

## Langkah Testing

### 1. Clear Browser Cache
```
Tekan Ctrl + F5 di browser
```

### 2. Buka Developer Console
```
Tekan F12
```

### 3. Test Fungsi di Console
Ketik di console:
```javascript
// Test apakah fungsi ada
typeof toggleAccordion
// Output harus: "function"

// Test apakah fungsi lain ada
typeof showNestedDropdown
// Output harus: "function"

typeof hideNestedDropdown
// Output harus: "function"
```

### 4. Jika Output "undefined"
Berarti fungsi tidak ter-load. Solusi:
1. Hard refresh: `Ctrl + Shift + R`
2. Clear browser cache completely
3. Restart browser
4. Check apakah ada error di console saat page load

### 5. Test Accordion
1. Hover ke menu **"Pemilu"**
2. Klik pada **"2019"** (accordion button)
3. Harus expand dan menampilkan divisi (SDM, Penanganan, dll)
4. Klik lagi untuk collapse

### 6. Test Nested Dropdown (Non-Accordion)
1. Hover ke menu **"Profil & Struktur Organisasi"**
2. Harus muncul dropdown dengan submenu
3. Hover ke submenu
4. Jika ada nested submenu, harus muncul di samping

## Expected Console Output

Saat hover ke nested menu:
```
🟢 showNestedDropdown called for ID: 38
Elements found: {nested: true, arrow: true}
✓ Nested dropdown displayed
```

Saat mouse leave:
```
🔴 hideNestedDropdown called for ID: 38
✓ Nested dropdown hidden
```

## Troubleshooting

### Error: "toggleAccordion is not defined"
**Penyebab:** Browser masih menggunakan cache lama

**Solusi:**
1. Hard refresh: `Ctrl + F5`
2. Clear cache: `Ctrl + Shift + Delete`
3. Restart browser
4. Check Network tab (F12 → Network) untuk memastikan file JS ter-load

### Error: "showNestedDropdown is not defined"
**Penyebab:** File base.blade.php tidak ter-load atau ada syntax error

**Solusi:**
1. Check console untuk syntax error
2. View page source (Ctrl + U) dan search "showNestedDropdown"
3. Jika tidak ada, berarti file tidak ter-include

### Dropdown tidak muncul tapi tidak ada error
**Penyebab:** CSS z-index atau position issue

**Solusi:**
1. Inspect element (klik kanan → Inspect)
2. Check apakah element ada di DOM
3. Check CSS `display` property
4. Check z-index dan position
