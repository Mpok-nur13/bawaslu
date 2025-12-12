# Role System Implementation Guide

## Overview

Sistem role telah ditambahkan dengan 2 role:
1. **Admin** - Full access ke semua fitur
2. **Anggota** - Hanya bisa menambahkan dokumen regulasi, pemilu, dan pilkada

## Database Changes

### Migration: `add_role_to_users_table`

```php
Schema::table('users', function (Blueprint $table) {
    $table->string('role')->default('anggota')->after('email');
});
```

**Roles:**
- `admin` - Administrator dengan full access
- `anggota` - Member yang hanya bisa manage dokumen sendiri

## Files Created/Modified

### 1. Middleware
- `app/Http/Middleware/CheckRole.php` - Middleware untuk check role
- `bootstrap/app.php` - Register middleware alias

### 2. Models
- `app/Models/User.php` - Added `role` field and helper methods:
  - `isAdmin()` - Check if user is admin
  - `isAnggota()` - Check if user is anggota

### 3. Controllers

#### Anggota Controllers
- `app/Http/Controllers/Anggota/DashboardController.php`
- `app/Http/Controllers/Anggota/RegulationDocumentController.php`

#### Updated Controllers
- `app/Http/Controllers/DashboardController.php` - Added role-based redirect
- `app/Http/Controllers/RegulationDocumentController.php` - Admin sees all documents

### 4. Views

#### Anggota Views
- `resources/views/anggota/dashboard.blade.php`
- `resources/views/anggota/regulation-documents/index.blade.php`
- `resources/views/anggota/regulation-documents/create.blade.php`
- `resources/views/anggota/regulation-documents/edit.blade.php`

### 5. Routes

```php
// Admin Routes (protected by role:admin middleware)
Route::middleware(['role:admin'])->group(function () {
    Route::resource('regulation-documents', ...);
});

// Anggota Routes (protected by role:anggota middleware)
Route::middleware(['role:anggota'])->prefix('anggota')->name('anggota.')->group(function () {
    Route::get('/dashboard', ...);
    Route::resource('regulation-documents', ...);
});
```

## Features

### Admin Features
✅ Full access to all features
✅ Can see all documents (from all users)
✅ Can manage users, posts, menus, banners, etc.
✅ Can edit/delete any document

### Anggota Features
✅ Own dashboard with statistics
✅ Can add regulation documents (Pemilu, Pilkada, etc.)
✅ Can only see/edit/delete own documents
✅ Documents appear in admin dashboard automatically
✅ Same interface as admin (for documents)

## Access Control

### Middleware Usage

```php
// Protect route for admin only
Route::middleware(['role:admin'])->group(function () {
    // Admin routes
});

// Protect route for anggota only
Route::middleware(['role:anggota'])->group(function () {
    // Anggota routes
});

// Multiple roles
Route::middleware(['role:admin,anggota'])->group(function () {
    // Both can access
});
```

### Controller Level Check

```php
// Check if document belongs to anggota
if ($regulationDocument->user_id !== auth()->id()) {
    abort(403, 'Unauthorized action.');
}
```

## User Management

### Creating Users

#### Admin User
```php
User::create([
    'name' => 'Admin User',
    'email' => 'admin@example.com',
    'password' => bcrypt('password'),
    'role' => 'admin',
]);
```

#### Anggota User
```php
User::create([
    'name' => 'Anggota User',
    'email' => 'anggota@example.com',
    'password' => bcrypt('password'),
    'role' => 'anggota', // or leave empty (default)
]);
```

### Updating User Role

```sql
UPDATE users SET role = 'admin' WHERE email = 'user@example.com';
```

## Dashboard Redirect Logic

```php
// In DashboardController
public function index()
{
    if (auth()->user()->isAnggota()) {
        return redirect()->route('anggota.dashboard');
    }
    
    // Show admin dashboard
}
```

## Document Visibility

### Admin View
- Sees **ALL** documents from all users
- Can filter by category
- Can edit/delete any document

### Anggota View
- Sees **ONLY** own documents
- Can filter by category
- Can only edit/delete own documents

## URLs

### Admin URLs
- Dashboard: `/dashboard`
- Documents: `/regulation-documents`
- Create: `/regulation-documents/create`
- Edit: `/regulation-documents/{id}/edit`

### Anggota URLs
- Dashboard: `/anggota/dashboard`
- Documents: `/anggota/regulation-documents`
- Create: `/anggota/regulation-documents/create`
- Edit: `/anggota/regulation-documents/{id}/edit`

## Testing

### Test Admin Access
1. Login as admin
2. Go to `/dashboard`
3. Should see admin dashboard
4. Go to `/regulation-documents`
5. Should see all documents (from all users)

### Test Anggota Access
1. Login as anggota
2. Go to `/dashboard`
3. Should redirect to `/anggota/dashboard`
4. Go to `/anggota/regulation-documents`
5. Should see only own documents

### Test Unauthorized Access
1. Login as anggota
2. Try to access `/regulation-documents` (admin route)
3. Should get 403 Forbidden error

### Test Document Ownership
1. Login as anggota
2. Try to edit another user's document
3. Should get 403 Forbidden error

## Security Features

1. **Middleware Protection** - Routes protected by role middleware
2. **Ownership Check** - Anggota can only access own documents
3. **Automatic user_id** - Documents automatically tagged with creator
4. **403 Errors** - Proper error handling for unauthorized access

## Database Queries

### Admin - Get All Documents
```php
RegulationDocument::with(['menu', 'user'])->latest()->get();
```

### Anggota - Get Own Documents
```php
RegulationDocument::with(['menu', 'user'])
    ->where('user_id', auth()->id())
    ->latest()
    ->get();
```

## Future Enhancements

- [ ] Add more roles (editor, viewer, etc.)
- [ ] Add permissions system (more granular control)
- [ ] Add approval workflow (anggota submit, admin approve)
- [ ] Add activity log (track who did what)
- [ ] Add email notifications (new document added)

## Migration Steps

1. ✅ Run migration: `php artisan migrate`
2. ✅ Update existing users role to 'admin'
3. ✅ Create test anggota user
4. ✅ Test both dashboards
5. ✅ Test document creation from anggota
6. ✅ Verify documents appear in admin dashboard

## Notes

- Default role is 'anggota' for new users
- Admin can see documents from all users
- Anggota can only see/edit own documents
- Documents are shared in the same table
- user_id field tracks document creator
- Same interface for both roles (consistency)
