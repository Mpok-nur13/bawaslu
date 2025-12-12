# Test Homepage Access

## Perubahan yang Dilakukan

1. **Config Fortify** (`config/fortify.php`)
   - Mengubah `'home' => '/dashboard'` menjadi `'home' => '/'`
   - Ini mengatur fallback redirect path ke homepage publik

2. **FortifyServiceProvider** (sudah ada)
   - Sudah ada custom redirect logic setelah login
   - Admin → `/dashboard`
   - Anggota → `/anggota/dashboard`

## Cara Test

1. **Logout dulu** dari aplikasi (klik profile → Logout)
2. **Akses** `http://bawaslu.test/` atau `http://localhost/bawaslu/public/`
3. **Seharusnya** muncul halaman publik (homepage dengan banner)
4. **Klik Login** untuk masuk ke sistem
5. **Setelah login** akan diarahkan ke dashboard sesuai role

## Penjelasan

Sebelumnya, ketika Anda akses aplikasi dan masih ada session login aktif, Laravel Fortify akan redirect ke path yang didefinisikan di `'home'` yaitu `/dashboard`.

Sekarang sudah diubah ke `/` sehingga:
- User yang belum login → lihat homepage publik
- User yang sudah login dan akses `/` → tetap lihat homepage publik (tidak auto-redirect)
- User yang login → diarahkan ke dashboard sesuai role (via FortifyServiceProvider)

## Catatan

Jika masih redirect ke dashboard setelah logout dan akses ulang, kemungkinan:
1. Browser cache masih menyimpan redirect lama → Hard refresh (Ctrl + Shift + R)
2. Session masih aktif → Clear browser cookies untuk domain ini
