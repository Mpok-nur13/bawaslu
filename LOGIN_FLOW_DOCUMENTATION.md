# Login Flow Documentation

## Current Login Flow (Sudah Benar)

### 1. User Belum Login
- Akses `/` → Menampilkan **homepage publik** (website)
- Akses `/login` → Menampilkan **halaman login**
- Akses `/dashboard` → Redirect ke **halaman login**

### 2. User Login
Setelah submit form login, user akan diarahkan ke dashboard sesuai role:

#### Admin Login
1. Input email & password di `/login`
2. Submit form
3. **Redirect otomatis ke `/dashboard`** (Admin Dashboard)

#### Anggota Login
1. Input email & password di `/login`
2. Submit form
3. **Redirect otomatis ke `/anggota/dashboard`** (Anggota Dashboard)

### 3. User Sudah Login
- Akses `/` → Menampilkan **homepage publik** (bisa diakses)
- Akses `/dashboard` → Menampilkan **dashboard sesuai role**
- Klik "View Website" / "Lihat Website" → Buka **homepage publik** di tab baru

### 4. User Logout
- Klik tombol Logout
- Session dihapus
- Redirect ke **halaman login** (`/login`)

### 5. Browser Ditutup
- Session otomatis expire (karena `SESSION_EXPIRE_ON_CLOSE=true`)
- Saat buka browser lagi dan akses aplikasi → Harus **login ulang**

## Konfigurasi

### File: `app/Providers/FortifyServiceProvider.php`
```php
// Redirect after login based on role
Fortify::redirects('login', function () {
    $user = auth()->user();
    
    if ($user && $user->role === 'anggota') {
        return route('anggota.dashboard');
    }
    
    return route('dashboard');
});
```

### File: `config/fortify.php`
```php
'home' => '/',
```

### File: `.env`
```env
SESSION_EXPIRE_ON_CLOSE=true
```

## Summary

✅ **Login** → Langsung ke **Dashboard** (sesuai role)
✅ **Logout** → Kembali ke **Login**
✅ **Close Browser** → Session expire, harus **Login ulang**
✅ **View Website** → Buka **Homepage publik** di tab baru
✅ **Akses `/` saat sudah login** → Tetap bisa lihat **Homepage publik**

Flow sudah benar dan sesuai dengan best practice aplikasi web modern.
