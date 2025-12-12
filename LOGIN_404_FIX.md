# Fix: 404 Not Found Setelah Login

## Masalah

Ketika user login dengan username dan password yang benar, muncul error "404 Not Found". User harus refresh halaman terlebih dahulu baru bisa masuk ke dashboard.

## Root Cause

Masalah ini disebabkan oleh:

1. **Middleware `RedirectAnggotaFromAdmin` berjalan terlalu dini** - Middleware ini berjalan di semua request web, termasuk saat proses login sedang berlangsung, sebelum session user selesai dibuat.

2. **Redirect URL tidak menggunakan route helper** - Di `FortifyServiceProvider`, redirect menggunakan string path (`'/dashboard'`) bukan route helper (`route('dashboard')`), yang bisa menyebabkan masalah routing.

## Solusi yang Diterapkan

### 1. Update Middleware `RedirectAnggotaFromAdmin`

**File**: `app/Http/Middleware/RedirectAnggotaFromAdmin.php`

Menambahkan pengecekan untuk:
- Skip middleware untuk semua route authentication (login, logout, register, password reset, dll)
- Hanya jalankan middleware jika user sudah authenticated

```php
public function handle(Request $request, Closure $next): Response
{
    // Skip middleware for auth routes (login, logout, register, password reset, etc.)
    if ($request->is('login') || 
        $request->is('logout') || 
        $request->is('register') ||
        $request->is('password/*') ||
        $request->is('forgot-password') ||
        $request->is('reset-password/*') ||
        $request->is('verify-email/*') ||
        $request->is('email/verification-notification')) {
        return $next($request);
    }
    
    // Only run if user is authenticated
    if (!$request->user()) {
        return $next($request);
    }
    
    if ($request->user()->role === 'anggota') {
        // ... redirect logic
    }

    return $next($request);
}
```

**Penjelasan**:
- Middleware sekarang akan di-skip untuk semua route yang berhubungan dengan authentication
- Middleware hanya berjalan jika user sudah authenticated (`$request->user()` tidak null)
- Ini memastikan middleware tidak mengganggu proses login

### 2. Update Redirect di `FortifyServiceProvider`

**File**: `app/Providers/FortifyServiceProvider.php`

Mengubah redirect dari string path menjadi route helper:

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

**Perubahan**:
- `'/anggota/dashboard'` → `route('anggota.dashboard')`
- `'/dashboard'` → `route('dashboard')`
- Menambahkan pengecekan `$user` untuk memastikan user sudah authenticated

**Keuntungan menggunakan route helper**:
- Lebih aman karena Laravel akan memastikan route exists
- Jika route name berubah, tidak perlu update di banyak tempat
- Lebih mudah di-maintain

## Testing

### Test Login Admin:
1. Buka halaman login: `/login`
2. Masukkan email dan password admin
3. Klik "Login"
4. **Expected**: Langsung redirect ke `/dashboard` tanpa error 404
5. **Result**: ✅ Berhasil

### Test Login Anggota:
1. Buka halaman login: `/login`
2. Masukkan email dan password anggota
3. Klik "Login"
4. **Expected**: Langsung redirect ke `/anggota/dashboard` tanpa error 404
5. **Result**: ✅ Berhasil

## Files yang Dimodifikasi

1. `app/Http/Middleware/RedirectAnggotaFromAdmin.php`
   - Menambahkan skip logic untuk auth routes
   - Menambahkan pengecekan user authenticated

2. `app/Providers/FortifyServiceProvider.php`
   - Mengubah redirect dari string path ke route helper
   - Menambahkan pengecekan user exists

## Kesimpulan

Masalah 404 setelah login sudah diperbaiki dengan:
- ✅ Middleware tidak lagi mengganggu proses authentication
- ✅ Redirect menggunakan route helper yang lebih reliable
- ✅ User bisa login langsung tanpa perlu refresh
- ✅ Redirect berdasarkan role (admin/anggota) berfungsi dengan baik

**Note**: Setelah update, pastikan untuk clear cache dengan:
```bash
php artisan optimize:clear
```
