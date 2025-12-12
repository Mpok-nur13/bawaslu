# Fix: Page Expired on Login

## Problem
Saat login, muncul "Page Expired" dan harus logout dulu baru bisa login.

## Root Causes
1. CSRF token expired
2. Session configuration issue
3. Cookie same-site policy

## Solutions

### Solution 1: Update .env File

Add/Update these lines in `.env`:

```env
SESSION_DRIVER=file
SESSION_LIFETIME=120
SESSION_ENCRYPT=false
SESSION_PATH=/
SESSION_DOMAIN=null
SESSION_SECURE_COOKIE=false
SESSION_SAME_SITE=lax
```

### Solution 2: Clear Cache

Run these commands:

```bash
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear
php artisan session:table
php artisan migrate
```

### Solution 3: Update Middleware Priority

Check `bootstrap/app.php` - ensure session middleware runs before auth.

### Solution 4: Add Meta Tag to Login Page

Add this to login page head section:

```html
<meta name="csrf-token" content="{{ csrf_token() }}">
```

## Quick Fix Commands

Run these in order:

```bash
# 1. Clear all caches
php artisan optimize:clear

# 2. Recreate session table
php artisan session:table
php artisan migrate:fresh --path=database/migrations/*_create_sessions_table.php

# 3. Clear browser cookies
# User must clear browser cookies manually

# 4. Test login
```

## Testing

1. Clear browser cache and cookies
2. Go to login page
3. Enter credentials
4. Should redirect directly to dashboard
5. No "Page Expired" error

## Prevention

1. Set proper session lifetime
2. Use file or database session driver
3. Ensure CSRF token is fresh
4. Clear cache after config changes
