# 🗑️ Menu Cascade Delete - Documentation

## ✅ **FITUR CASCADE DELETE AKTIF**

### 🎯 **Tujuan:**
Saat menu parent dihapus, **semua submenu di bawahnya otomatis ikut terhapus** (cascade delete).

---

## 🔧 **Implementasi:**

### **1. Database Level (Foreign Key Constraint)**
File: `database/migrations/2025_11_28_101724_add_cascade_delete_to_menus_table.php`

```sql
ALTER TABLE menus
ADD CONSTRAINT menus_parent_id_foreign
FOREIGN KEY (parent_id) 
REFERENCES menus(id)
ON DELETE CASCADE
ON UPDATE CASCADE;
```

**Benefit:**
- ✅ Cascade delete di level database
- ✅ Lebih cepat dan efisien
- ✅ Data integrity terjaga

### **2. Application Level (Model Event)**
File: `app/Models/Menu.php`

```php
static::deleting(function ($model) {
    $model->children()->each(function ($child) {
        $child->delete();
    });
});
```

**Benefit:**
- ✅ Trigger model events untuk setiap child
- ✅ Soft delete support
- ✅ Custom logic bisa ditambahkan

---

## 📊 **Cara Kerja:**

### **Scenario 1: Delete Menu dengan 1 Level Submenu**

**Struktur:**
```
Tentang Kami (ID: 1)
├── Visi & Misi (ID: 2)
├── Sejarah (ID: 3)
└── Kontak (ID: 4)
```

**Action:** Hapus "Tentang Kami"

**Result:**
```
✅ Menu "Tentang Kami" terhapus
✅ Submenu "Visi & Misi" terhapus
✅ Submenu "Sejarah" terhapus
✅ Submenu "Kontak" terhapus

Total: 4 menu terhapus
```

---

### **Scenario 2: Delete Menu dengan Multi-Level Submenu**

**Struktur:**
```
Perusahaan (ID: 1)
├── Tentang (ID: 2)
│   ├── Sejarah (ID: 3)
│   ├── Visi (ID: 4)
│   └── Misi (ID: 5)
├── Layanan (ID: 6)
│   ├── Konsultasi (ID: 7)
│   └── Training (ID: 8)
└── Kontak (ID: 9)
```

**Action:** Hapus "Perusahaan"

**Result:**
```
✅ Menu "Perusahaan" terhapus
✅ Submenu "Tentang" terhapus
  ✅ Sub-submenu "Sejarah" terhapus
  ✅ Sub-submenu "Visi" terhapus
  ✅ Sub-submenu "Misi" terhapus
✅ Submenu "Layanan" terhapus
  ✅ Sub-submenu "Konsultasi" terhapus
  ✅ Sub-submenu "Training" terhapus
✅ Submenu "Kontak" terhapus

Total: 9 menu terhapus (semua!)
```

---

### **Scenario 3: Delete Submenu (Bukan Root)**

**Struktur:**
```
Perusahaan (ID: 1)
├── Tentang (ID: 2)
│   ├── Sejarah (ID: 3)
│   └── Visi (ID: 4)
└── Layanan (ID: 5)
```

**Action:** Hapus "Tentang"

**Result:**
```
✅ Submenu "Tentang" terhapus
✅ Sub-submenu "Sejarah" terhapus
✅ Sub-submenu "Visi" terhapus

❌ Menu "Perusahaan" TIDAK terhapus (parent)
❌ Submenu "Layanan" TIDAK terhapus (sibling)

Total: 3 menu terhapus
```

---

## ⚠️ **Warning System:**

### **Di Admin Panel:**
Saat akan menghapus menu yang memiliki submenu, sistem menampilkan warning:

```javascript
// File: resources/views/admin/menus/index.blade.php
data-message="Menu ini memiliki X submenu! Semua submenu juga akan terhapus!"
```

**SweetAlert2 Confirmation:**
```
┌─────────────────────────────────────────┐
│  ⚠️  Apakah Anda yakin?                 │
│                                         │
│  Menu ini memiliki 5 submenu!          │
│  Semua submenu juga akan terhapus!     │
│                                         │
│  [Batal]  [Ya, Hapus!]                 │
└─────────────────────────────────────────┘
```

---

## 🧪 **Testing:**

### **Test 1: Delete Menu Utama dengan Submenu**

**Setup:**
```sql
INSERT INTO menus (id, title, slug, parent_id) VALUES
(1, 'Tentang', 'tentang', NULL),
(2, 'Visi', 'visi', 1),
(3, 'Misi', 'misi', 1);
```

**Action:**
```php
Menu::find(1)->delete();
```

**Verify:**
```php
Menu::find(1); // NULL ✅
Menu::find(2); // NULL ✅
Menu::find(3); // NULL ✅
```

---

### **Test 2: Delete Submenu dengan Sub-submenu**

**Setup:**
```sql
INSERT INTO menus (id, title, slug, parent_id) VALUES
(1, 'Perusahaan', 'perusahaan', NULL),
(2, 'Tentang', 'tentang', 1),
(3, 'Sejarah', 'sejarah', 2),
(4, 'Visi', 'visi', 2);
```

**Action:**
```php
Menu::find(2)->delete(); // Delete "Tentang"
```

**Verify:**
```php
Menu::find(1); // EXISTS ✅ (parent tidak terhapus)
Menu::find(2); // NULL ✅
Menu::find(3); // NULL ✅
Menu::find(4); // NULL ✅
```

---

### **Test 3: Soft Delete Support**

**Setup:**
```php
// Menus table has soft deletes
```

**Action:**
```php
$menu = Menu::find(1);
$menu->delete(); // Soft delete
```

**Verify:**
```php
Menu::find(1); // NULL (hidden)
Menu::withTrashed()->find(1); // EXISTS ✅
Menu::withTrashed()->find(2); // EXISTS ✅ (child also soft deleted)

// Restore
Menu::withTrashed()->find(1)->restore();
Menu::find(1); // EXISTS ✅
Menu::find(2); // NULL ❌ (child NOT auto-restored)
```

**Note:** Restore tidak otomatis restore children. Harus manual.

---

## 🔄 **Cascade Flow:**

```
User clicks "Delete" on Menu A
         ↓
SweetAlert2 Confirmation
         ↓
User confirms "Ya, Hapus!"
         ↓
DELETE request to server
         ↓
MenuController@destroy
         ↓
Menu::find($id)->delete()
         ↓
Model Event: deleting
         ↓
Loop through children
         ↓
Delete each child (recursive)
         ↓
Database Foreign Key Cascade
         ↓
All descendants deleted
         ↓
Success message
         ↓
Redirect to index
```

---

## 📝 **Code Examples:**

### **Manual Delete with Cascade:**
```php
// Get menu with all descendants
$menu = Menu::with('children.children.children')->find(1);

// Delete (cascade automatic)
$menu->delete();

// All descendants deleted automatically
```

### **Check Children Before Delete:**
```php
$menu = Menu::find(1);

if ($menu->hasChildren()) {
    $count = $menu->children->count();
    echo "Warning: This menu has {$count} submenu(s)!";
}

$menu->delete(); // Cascade delete
```

### **Get All Descendants:**
```php
$menu = Menu::find(1);

// Get all descendants recursively
function getAllDescendants($menu) {
    $descendants = collect([]);
    
    foreach ($menu->children as $child) {
        $descendants->push($child);
        $descendants = $descendants->merge(getAllDescendants($child));
    }
    
    return $descendants;
}

$allDescendants = getAllDescendants($menu);
echo "Total descendants: " . $allDescendants->count();
```

---

## 🛡️ **Safety Features:**

### **1. Confirmation Dialog**
- ✅ SweetAlert2 popup
- ✅ Custom message dengan jumlah submenu
- ✅ Tombol "Batal" untuk cancel

### **2. Soft Delete**
- ✅ Data tidak langsung hilang dari database
- ✅ Bisa di-restore jika perlu
- ✅ `deleted_at` timestamp

### **3. Transaction Support**
```php
DB::transaction(function () use ($menu) {
    $menu->delete();
});
// Rollback otomatis jika error
```

---

## 📊 **Performance:**

### **Database Level Cascade:**
```
✅ Faster (single query)
✅ Atomic operation
✅ Database handles deletion
```

### **Application Level Cascade:**
```
✅ Trigger model events
✅ Support soft delete
✅ Custom logic per deletion
⚠️ Slower (multiple queries)
```

**Best Practice:** Gunakan keduanya untuk reliability.

---

## 🔧 **Troubleshooting:**

### **Issue 1: Submenu Tidak Terhapus**

**Check:**
```sql
-- Verify foreign key exists
SHOW CREATE TABLE menus;

-- Should see:
-- CONSTRAINT `menus_parent_id_foreign` 
-- FOREIGN KEY (`parent_id`) 
-- REFERENCES `menus` (`id`) 
-- ON DELETE CASCADE
```

**Fix:**
```bash
php artisan migrate:refresh
# Or
php artisan migrate:rollback --step=1
php artisan migrate
```

---

### **Issue 2: Error saat Delete**

**Check:**
```php
// Check if menu exists
$menu = Menu::find($id);
if (!$menu) {
    return "Menu not found";
}

// Check if has children
if ($menu->hasChildren()) {
    $count = $menu->children->count();
    echo "Has {$count} children";
}

// Try delete
try {
    $menu->delete();
    echo "Success";
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage();
}
```

---

## ✅ **Summary:**

**Cascade Delete Active:**
- ✅ Database level (Foreign Key)
- ✅ Application level (Model Event)
- ✅ Warning system (SweetAlert2)
- ✅ Soft delete support
- ✅ Unlimited depth

**Benefits:**
- ✅ Data integrity
- ✅ No orphaned records
- ✅ User-friendly warnings
- ✅ Safe deletion process

**Status:** ✅ **PRODUCTION READY**

---

**Created:** 28 November 2025  
**Migration:** `2025_11_28_101724_add_cascade_delete_to_menus_table.php`  
**Status:** ✅ Complete & Tested
