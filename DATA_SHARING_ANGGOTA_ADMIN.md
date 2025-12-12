# Data Sharing: Anggota → Admin

## Overview

Sistem sudah dikonfigurasi agar **data yang diupload anggota otomatis muncul di dashboard admin** sesuai kategori.

## Cara Kerja

### 1. Anggota Upload Dokumen

**Flow:**
```
Anggota Login → Dashboard Anggota → Tambah Dokumen → Pilih Kategori → Upload → Save
```

**Data Tersimpan:**
- Table: `regulation_documents`
- `user_id`: ID anggota yang upload
- `menu_id`: Kategori yang dipilih (Pemilu, Pilkada, dll)
- `title`, `file_path`, dll: Data dokumen

### 2. Admin Lihat Semua Data

**Flow:**
```
Admin Login → Dashboard Admin → Menu Regulasi → Pilih Kategori → Lihat Semua Dokumen
```

**Data Ditampilkan:**
- ✅ Dokumen dari admin
- ✅ Dokumen dari anggota
- ✅ Semua dokumen dalam kategori yang sama

## Database Structure

### Table: `regulation_documents`

```sql
- id
- menu_id (kategori: Pemilu, Pilkada, dll)
- user_id (siapa yang upload: admin atau anggota)
- title
- document_number
- document_date
- description
- file_path
- is_active
- created_at
- updated_at
```

## Controller Logic

### Anggota Controller
**File:** `app/Http/Controllers/Anggota/RegulationDocumentController.php`

```php
public function index()
{
    // Anggota HANYA lihat dokumen sendiri
    $documents = RegulationDocument::where('user_id', auth()->id())->get();
}

public function store()
{
    // Simpan dengan user_id anggota
    $data['user_id'] = auth()->id();
    RegulationDocument::create($data);
}
```

### Admin Controller
**File:** `app/Http/Controllers/RegulationDocumentController.php`

```php
public function index()
{
    // Admin lihat SEMUA dokumen (dari semua user)
    $documents = RegulationDocument::with(['menu', 'user'])->get();
}
```

## View Features

### Admin View
**File:** `resources/views/admin/regulation-documents/index.blade.php`

**Columns:**
1. Title
2. Category
3. **Author** (NEW) - Menampilkan siapa yang upload
4. Document Number
5. Date
6. File
7. Status
8. Actions

**Author Column Shows:**
- Avatar dengan initial nama
- Nama user yang upload
- Role user (admin/anggota)

### Anggota View
**File:** `resources/views/anggota/regulation-documents/index.blade.php`

**Columns:**
1. Title
2. Category
3. Document Number
4. Date
5. File
6. Status
7. Actions

**Note:** Anggota hanya lihat dokumen sendiri

## Testing

### Test 1: Anggota Upload Dokumen

1. **Login sebagai Anggota**
2. **Go to:** `/anggota/dashboard`
3. **Click:** "Tambah Dokumen"
4. **Fill Form:**
   - Category: Pemilu
   - Title: Test Document Anggota
   - Upload PDF file
5. **Save**
6. **Verify:** Document muncul di list anggota

### Test 2: Admin Lihat Dokumen Anggota

1. **Logout dari anggota**
2. **Login sebagai Admin**
3. **Go to:** Menu Regulasi → Pemilu
4. **Verify:** 
   - ✅ Document "Test Document Anggota" muncul
   - ✅ Kolom Author menampilkan nama anggota
   - ✅ Role "anggota" terlihat

### Test 3: Filter by Category

1. **Anggota upload ke kategori Pilkada**
2. **Admin buka:** Menu Regulasi → Pilkada
3. **Verify:** Document muncul di kategori Pilkada
4. **Admin buka:** Menu Regulasi → Pemilu
5. **Verify:** Document TIDAK muncul (karena beda kategori)

## Data Flow Diagram

```
┌─────────────┐
│   ANGGOTA   │
│   Upload    │
│  Document   │
└──────┬──────┘
       │
       ▼
┌─────────────────────────────┐
│  regulation_documents       │
│  Table (Shared Database)    │
│  - user_id = anggota_id     │
│  - menu_id = category       │
└──────┬──────────────────────┘
       │
       ▼
┌─────────────┐
│    ADMIN    │
│  View All   │
│  Documents  │
└─────────────┘
```

## Benefits

1. **Centralized Data** - Semua dokumen dalam satu database
2. **Easy Management** - Admin bisa manage semua dokumen
3. **Clear Ownership** - Terlihat siapa yang upload
4. **Category Organization** - Dokumen terorganisir per kategori
5. **Access Control** - Anggota hanya edit dokumen sendiri

## Security

### Anggota Restrictions
- ❌ Tidak bisa lihat dokumen user lain
- ❌ Tidak bisa edit dokumen user lain
- ❌ Tidak bisa delete dokumen user lain
- ✅ Hanya bisa manage dokumen sendiri

### Admin Privileges
- ✅ Bisa lihat semua dokumen
- ✅ Bisa edit semua dokumen
- ✅ Bisa delete semua dokumen
- ✅ Bisa lihat siapa yang upload

## Ownership Check

**In Anggota Controller:**
```php
public function edit(RegulationDocument $document)
{
    // Check ownership
    if ($document->user_id !== auth()->id()) {
        abort(403, 'Unauthorized');
    }
    
    return view('anggota.regulation-documents.edit', compact('document'));
}
```

## Future Enhancements

- [ ] Approval workflow (anggota submit → admin approve)
- [ ] Email notification to admin when anggota uploads
- [ ] Activity log (track who uploaded what)
- [ ] Bulk actions for admin
- [ ] Export documents by author
- [ ] Statistics per user

## Troubleshooting

### Dokumen Anggota Tidak Muncul di Admin

**Check:**
1. Apakah `user_id` tersimpan saat upload?
2. Apakah admin controller query semua dokumen?
3. Apakah kategori sama?

**Solution:**
```php
// In Anggota Controller store method
$validated['user_id'] = auth()->id(); // MUST SET

// In Admin Controller index method
$documents = RegulationDocument::with(['menu', 'user'])->get(); // NO WHERE user_id
```

### Author Column Tidak Muncul

**Check:**
1. Apakah relasi `user()` ada di model?
2. Apakah eager loading `with('user')` digunakan?

**Solution:**
```php
// In Model
public function user()
{
    return $this->belongsTo(User::class);
}

// In Controller
$documents = RegulationDocument::with('user')->get();
```

## Summary

✅ **Sistem sudah berfungsi otomatis!**

- Anggota upload → Data masuk database
- Admin buka kategori → Semua data muncul (termasuk dari anggota)
- Kolom Author menunjukkan siapa yang upload
- Data terorganisir per kategori
- Access control tetap terjaga
