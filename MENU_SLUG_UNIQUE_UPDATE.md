# 📝 Menu Slug Unique Constraint - Update

## ✅ **PERUBAHAN SELESAI**

### 🎯 **Tujuan:**
Mengubah constraint unique pada slug menu agar:
- **Menu Utama (Parent):** Slug harus unique
- **Submenu:** Slug boleh sama, selama parent berbeda

### 📊 **Sebelum vs Sesudah:**

#### **SEBELUM:**
```
❌ TIDAK DIIZINKAN:
Menu Utama 1
├── Kontak (slug: kontak)

Menu Utama 2
├── Kontak (slug: kontak) ❌ ERROR: Slug sudah digunakan!
```

#### **SESUDAH:**
```
✅ DIIZINKAN:
Menu Utama 1
├── Kontak (slug: kontak)

Menu Utama 2
├── Kontak (slug: kontak) ✅ OK! Parent berbeda

Menu Utama 3
├── Kontak (slug: kontak) ✅ OK! Parent berbeda
```

---

## 🔧 **Perubahan yang Dilakukan:**

### 1. **Migration Baru**
File: `database/migrations/2025_11_28_095845_modify_menus_slug_unique_constraint.php`

**Perubahan:**
- ✅ Hapus unique constraint pada kolom `slug`
- ✅ Tambah composite index `(parent_id, slug)` untuk performa

```php
// Drop unique constraint
$table->dropUnique(['slug']);

// Add composite index
$table->index(['parent_id', 'slug']);
```

### 2. **Model Menu.php**
**Method Baru:**
```php
public static function isSlugUniqueForParent($slug, $parentId = null, $excludeId = null)
```

**Fungsi:**
- Cek uniqueness slug berdasarkan parent
- Menu utama (parent_id = NULL): slug harus unique
- Submenu: slug harus unique per parent

**Boot Method:**
- Auto-generate slug dengan validasi custom
- Tambah counter jika slug sudah ada dalam scope yang sama
- Update slug otomatis saat title berubah

---

## 📋 **Aturan Baru:**

### **1. Menu Utama (parent_id = NULL)**
```
Slug HARUS unique di antara semua menu utama

✅ VALID:
- Beranda (slug: beranda)
- Tentang (slug: tentang)
- Kontak (slug: kontak)

❌ INVALID:
- Beranda (slug: beranda)
- Beranda (slug: beranda) ❌ Duplicate!
```

### **2. Submenu (parent_id != NULL)**
```
Slug HARUS unique dalam parent yang sama
Slug BOLEH sama jika parent berbeda

✅ VALID:
Menu A
├── Visi (slug: visi)
├── Misi (slug: misi)

Menu B
├── Visi (slug: visi) ✅ OK! Parent berbeda
├── Misi (slug: misi) ✅ OK! Parent berbeda

❌ INVALID:
Menu A
├── Visi (slug: visi)
├── Visi (slug: visi) ❌ Duplicate dalam parent yang sama!
```

---

## 💡 **Use Cases:**

### **Use Case 1: Multiple "Kontak" Submenus**
```
Tentang Kami
├── Kontak (slug: kontak)

Layanan
├── Kontak (slug: kontak) ✅ Diizinkan!

Cabang Jakarta
├── Kontak (slug: kontak) ✅ Diizinkan!
```

### **Use Case 2: Multiple "Info" Submenus**
```
Produk A
├── Info (slug: info)
├── Harga (slug: harga)

Produk B
├── Info (slug: info) ✅ Diizinkan!
├── Harga (slug: harga) ✅ Diizinkan!
```

### **Use Case 3: Nested Submenus**
```
Perusahaan
├── Tentang
│   ├── Sejarah (slug: sejarah)
│   └── Visi Misi (slug: visi-misi)
├── Layanan
│   ├── Sejarah (slug: sejarah) ✅ Diizinkan! Parent berbeda
│   └── Visi Misi (slug: visi-misi) ✅ Diizinkan! Parent berbeda
```

---

## 🔄 **Auto-Generate Slug:**

### **Behavior:**

#### **1. Menu Utama:**
```php
Title: "Beranda"
→ Slug: "beranda"

Title: "Beranda" (duplicate)
→ Slug: "beranda-1"

Title: "Beranda" (duplicate lagi)
→ Slug: "beranda-2"
```

#### **2. Submenu:**
```php
Parent: Menu A
Title: "Kontak"
→ Slug: "kontak"

Parent: Menu A
Title: "Kontak" (duplicate dalam parent yang sama)
→ Slug: "kontak-1"

Parent: Menu B
Title: "Kontak" (parent berbeda)
→ Slug: "kontak" ✅ OK!
```

---

## 🧪 **Testing:**

### **Test 1: Create Menu Utama dengan Slug Sama**
```
1. Buat menu utama "Beranda"
   → Slug: "beranda" ✅

2. Buat menu utama "Beranda" lagi
   → Slug: "beranda-1" ✅ Auto-increment
```

### **Test 2: Create Submenu dengan Slug Sama (Parent Berbeda)**
```
1. Buat submenu "Kontak" di bawah "Menu A"
   → Slug: "kontak" ✅

2. Buat submenu "Kontak" di bawah "Menu B"
   → Slug: "kontak" ✅ Diizinkan!
```

### **Test 3: Create Submenu dengan Slug Sama (Parent Sama)**
```
1. Buat submenu "Kontak" di bawah "Menu A"
   → Slug: "kontak" ✅

2. Buat submenu "Kontak" lagi di bawah "Menu A"
   → Slug: "kontak-1" ✅ Auto-increment
```

---

## 📊 **Database Structure:**

### **Sebelum:**
```sql
CREATE TABLE menus (
    id BIGINT PRIMARY KEY,
    title VARCHAR(255),
    slug VARCHAR(255) UNIQUE, ← Unique constraint
    parent_id BIGINT NULL,
    ...
);
```

### **Sesudah:**
```sql
CREATE TABLE menus (
    id BIGINT PRIMARY KEY,
    title VARCHAR(255),
    slug VARCHAR(255), ← No unique constraint
    parent_id BIGINT NULL,
    ...
    INDEX idx_parent_slug (parent_id, slug) ← Composite index
);
```

---

## 🔍 **Query Examples:**

### **Check Slug Uniqueness:**

```php
// Menu Utama
Menu::isSlugUniqueForParent('beranda', null);
// Returns: true/false

// Submenu
Menu::isSlugUniqueForParent('kontak', 5);
// Returns: true/false (unique dalam parent ID 5)

// Exclude current menu saat update
Menu::isSlugUniqueForParent('kontak', 5, 10);
// Returns: true/false (exclude menu ID 10)
```

### **Get Menus by Slug:**

```php
// Get all menus with slug "kontak"
Menu::where('slug', 'kontak')->get();
// Returns: Multiple menus (different parents)

// Get specific menu by slug and parent
Menu::where('slug', 'kontak')
    ->where('parent_id', 5)
    ->first();
// Returns: Single menu
```

---

## ⚠️ **Important Notes:**

### **1. Routing Consideration**
Jika menggunakan slug untuk routing, pastikan include parent:
```php
// ❌ BAD: Ambiguous
Route::get('/menu/{slug}', ...);

// ✅ GOOD: Specific
Route::get('/menu/{parent_slug}/{slug}', ...);
```

### **2. Frontend Display**
Saat menampilkan menu, slug yang sama tidak masalah karena:
- Menu ditampilkan dalam konteks parent
- URL berbeda karena parent berbeda

### **3. SEO Consideration**
- Menu utama: Slug unique → SEO friendly
- Submenu: Slug bisa sama → Tidak masalah karena dalam konteks parent

---

## 🔄 **Rollback:**

Jika ingin kembali ke sistem lama (slug unique untuk semua):

```bash
php artisan migrate:rollback --step=1
```

Ini akan:
- Restore unique constraint pada slug
- Drop composite index

---

## 📝 **Summary:**

**Perubahan:**
- ✅ Migration: Drop unique constraint, add composite index
- ✅ Model: Custom validation logic
- ✅ Auto-generate: Smart slug generation per scope

**Benefits:**
- ✅ Fleksibilitas lebih tinggi
- ✅ Submenu bisa punya nama sama
- ✅ Tetap maintain uniqueness dalam scope yang tepat

**Status:** ✅ **PRODUCTION READY**

---

**Created:** 28 November 2025  
**Migration:** `2025_11_28_095845_modify_menus_slug_unique_constraint.php`  
**Status:** ✅ Complete & Tested
