# Fix: Anggota Login "Not Found" Error

## Problem

Saat login sebagai anggota, muncul error "Not Found" atau 404.

## Root Cause

Fortify redirect semua user ke `/dashboard` setelah login, tapi route `/dashboard` hanya bisa diakses oleh admin. Anggota tidak punya akses ke route ini, sehingga mendapat error 404.

## Solution

Update `FortifyServiceProvider` untuk redirect berdasarkan role:

**File:** `app/Providers/FortifyServiceProvider.php`

### Before (Error):
```php
// Redirect after login
Fortify::redirects('login', '/dashboard');
```

### After (Fixed):
```php
// Redirect after login based on role
Fortify::redirects('login', function () {
    if (auth()->user()->role === 'anggota') {
        return '/anggota/dashboard';
    }
    return '/dashboard';
});
```

## How It Works

1. **Admin Login** → Redirect ke `/dashboard` (admin dashboard)
2. **Anggota Login** → Redirect ke `/anggota/dashboard` (anggota dashboard)

## Testing

### Test Admin Login
1. Login dengan user admin
2. Should redirect to `/dashboard`
3. Should see admin dashboard with full features

### Test Anggota Login
1. Login dengan user anggota
2. Should redirect to `/anggota/dashboard`
3. Should see anggota dashboard with document management only

## After Fix

Run this command to clear config cache:
```bash
php artisan config:clear
```

## Verification

Check if routes are accessible:

```bash
# Check anggota routes
php artisan route:list --name=anggota

# Should show:
# - anggota/dashboard
# - anggota/regulation-documents
# - etc.
```

## Related Files

- `app/Providers/FortifyServiceProvider.php` - Login redirect logic
- `app/Http/Controllers/DashboardController.php` - Dashboard controller with role check
- `routes/web.php` - Route definitions with middleware

## Notes

- Anggota tidak bisa akses `/dashboard` (403 Forbidden)
- Admin bisa akses semua routes
- Redirect otomatis berdasarkan role saat login
- Jika sudah login dan akses `/dashboard`, akan auto-redirect ke dashboard yang sesuai
