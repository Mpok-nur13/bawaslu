# Session Expire on Browser Close

## Masalah
Ketika membuka project lewat Laragon dan masuk ke dashboard, kemudian langsung close browser tanpa logout, saat dibuka ulang masih tetap login dan langsung masuk ke halaman terakhir yang dibuka.

## Penyebab
Default Laravel menyimpan session dengan lifetime 120 menit (2 jam) dan tidak expire ketika browser ditutup. Session disimpan di database dan tetap valid sampai expire time-nya habis.

## Solusi
Mengubah konfigurasi session agar expire ketika browser ditutup dengan mengatur `expire_on_close` menjadi `true`.

## Perubahan

### 1. File `config/session.php`
```php
'expire_on_close' => env('SESSION_EXPIRE_ON_CLOSE', true),
```

### 2. File `.env`
```env
SESSION_EXPIRE_ON_CLOSE=true
```

## Hasil
Sekarang ketika:
1. **Login** → Masuk ke dashboard
2. **Close browser** (klik X tanpa logout)
3. **Buka browser lagi** → Harus login ulang

Session akan otomatis expire ketika browser ditutup, sehingga setiap kali buka aplikasi harus login lagi.

## Testing
1. Login ke aplikasi
2. Masuk ke dashboard
3. **Tutup browser** (close semua tab atau close browser)
4. **Buka browser lagi**
5. Akses `http://bawaslu.test/dashboard`
6. Seharusnya redirect ke halaman login

## Catatan
- Jika hanya close tab (bukan close browser), session mungkin masih aktif tergantung browser
- Untuk benar-benar test, close semua window browser atau gunakan Incognito mode
- Session tetap akan expire setelah 120 menit jika tidak ada aktivitas
