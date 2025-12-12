# Regulation Documents System - Panduan Lengkap

## Overview

Sistem Regulation Documents dibuat untuk mengelola dokumen-dokumen regulasi yang dikategorikan berdasarkan submenu Regulasi (Pemilu, Pilkada, Undang-Undang, PKPU, PERBAWASLU, KPT, Putusan MK, Peraturan Lain).

Berbeda dengan sistem Regulation sebelumnya yang menggunakan field `type`, sistem ini menggunakan relasi dengan Menu untuk kategorisasi yang lebih fleksibel.

## Database Structure

### Table: `regulation_documents`

```sql
- id (bigint, primary key)
- menu_id (foreign key ke menus table)
- title (string)
- document_number (string, nullable)
- document_date (date, nullable)
- description (text, nullable)
- file_path (string, nullable)
- file_name (string, nullable)
- file_size (bigint, nullable)
- is_active (boolean, default: true)
- download_count (integer, default: 0)
- user_id (foreign key ke users table, nullable)
- created_at, updated_at, deleted_at (timestamps)
```

## Files Created

### 1. Migration
- `database/migrations/2025_12_03_001436_create_regulation_documents_table.php`

### 2. Model
- `app/Models/RegulationDocument.php`

### 3. Controller
- `app/Http/Controllers/RegulationDocumentController.php`

### 4. Views
- `resources/views/admin/regulation-documents/index.blade.php`
- `resources/views/admin/regulation-documents/create.blade.php`
- `resources/views/admin/regulation-documents/edit.blade.php`

### 5. Routes
Added to `routes/web.php`:
```php
Route::resource('regulation-documents', \App\Http\Controllers\RegulationDocumentController::class);
Route::get('/regulation-documents/{regulationDocument}/download', [...]);
```

### 6. Update Script
- `update-regulation-document-urls.php` - Script untuk update URL menu regulasi

## Features

### 1. Document Management
- ✅ Create, Read, Update, Delete documents
- ✅ Upload PDF files (max 10MB)
- ✅ Document metadata (number, date, description)
- ✅ Active/Inactive status
- ✅ Download tracking
- ✅ Soft deletes

### 2. Category Filtering
- ✅ Filter by regulation category (menu)
- ✅ Dropdown filter di index page
- ✅ Auto-select category saat create dari menu tertentu

### 3. File Management
- ✅ PDF upload dengan validasi
- ✅ File size display (human readable)
- ✅ Download counter
- ✅ Auto delete file saat document dihapus

## Usage

### Accessing Documents by Category

Setiap submenu regulasi sekarang mengarah ke halaman documents dengan filter:

- **Undang-Undang**: `/regulation-documents?menu_id=8`
- **PKPU**: `/regulation-documents?menu_id=9`
- **PERBAWASLU**: `/regulation-documents?menu_id=10`
- **KPT**: `/regulation-documents?menu_id=11`
- **Putusan MK**: `/regulation-documents?menu_id=12`
- **Peraturan Lain**: `/regulation-documents?menu_id=13`

### Adding Documents

1. Klik menu regulasi (misal: Pemilu)
2. Klik tombol "Add Document"
3. Form akan auto-select category sesuai menu yang diklik
4. Isi data document dan upload PDF
5. Save

### Editing Documents

1. Dari list documents, klik "Edit"
2. Update data yang diperlukan
3. Upload file baru jika ingin replace (opsional)
4. Save

### Downloading Documents

- Klik link file size di kolom FILE
- Download counter akan otomatis bertambah

## Menu URLs Updated

Script `update-regulation-document-urls.php` telah dijalankan dan berhasil update URL untuk:

✅ KPT → `/regulation-documents?menu_id=11`
✅ Peraturan Lain → `/regulation-documents?menu_id=13`
✅ PERBAWASLU → `/regulation-documents?menu_id=10`
✅ PKPU → `/regulation-documents?menu_id=9`
✅ Putusan MK → `/regulation-documents?menu_id=12`
✅ Undang-Undang → `/regulation-documents?menu_id=8`

## Model Relationships

```php
RegulationDocument
├── belongsTo Menu (menu_id)
└── belongsTo User (user_id)

Menu
└── hasMany RegulationDocument
```

## Validation Rules

### Create/Update
- `menu_id`: required, must exist in menus table
- `title`: required, max 255 characters
- `document_number`: optional, max 255 characters
- `document_date`: optional, valid date
- `description`: optional, text
- `file`: required on create, optional on update, PDF only, max 10MB
- `is_active`: boolean

## File Storage

Files disimpan di: `storage/app/public/regulation-documents/`

Format nama file: `{timestamp}_{original_filename}`

## Testing

### Test Create Document
1. Login sebagai admin
2. Akses `/regulation-documents?menu_id=8` (Undang-Undang)
3. Klik "Add Document"
4. Isi form dan upload PDF
5. Verify document muncul di list

### Test Filter
1. Akses `/regulation-documents`
2. Pilih category dari dropdown
3. Klik "Filter"
4. Verify hanya documents dari category tersebut yang muncul

### Test Download
1. Klik link file di kolom FILE
2. Verify file ter-download
3. Check download_count bertambah

## Differences from Old Regulation System

| Feature | Old System (Regulation) | New System (RegulationDocument) |
|---------|------------------------|--------------------------------|
| Categorization | Field `type` | Relasi ke Menu |
| Flexibility | Fixed types | Dynamic based on menu |
| URL Structure | `/regulations?type=xxx` | `/regulation-documents?menu_id=xxx` |
| Menu Integration | Manual mapping | Direct menu relationship |
| Scalability | Limited to predefined types | Unlimited categories via menu |

## Next Steps

1. ✅ Migration created and run
2. ✅ Model, Controller, Views created
3. ✅ Routes added
4. ✅ Menu URLs updated
5. ⏳ Test semua fitur
6. ⏳ Migrate data dari old regulation system (jika ada)
7. ⏳ Update frontend untuk display documents

## Notes

- Sistem ini lebih fleksibel karena menggunakan menu sebagai kategori
- Bisa menambah kategori baru tanpa perlu update code
- Setiap submenu regulasi bisa punya documents sendiri
- Compatible dengan sistem menu yang sudah ada
- Back button sudah terintegrasi untuk navigasi yang mudah
