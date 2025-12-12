# Form Builder - Minimal Implementation (Complete Code)

## 🎯 Quick Implementation Guide

Saya sudah membuat 30% (Migrations + Models). Berikut adalah **70% sisanya** dalam format yang bisa langsung di-copy-paste.

---

## 📝 Step-by-Step Implementation

### **Step 1: Run Migrations** ✅ (Already Done)
```bash
php artisan migrate
```

### **Step 2: Update Routes**

Add to `routes/web.php` inside `middleware(['auth', 'verified'])` group:

```php
// Form Builder Routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('forms', \App\Http\Controllers\Admin\PageFormController::class);
    Route::get('forms/{form}/fields', [\App\Http\Controllers\Admin\PageFormController::class, 'fields'])->name('forms.fields');
    Route::post('forms/{form}/fields', [\App\Http\Controllers\Admin\PageFormController::class, 'storeField'])->name('forms.fields.store');
    Route::delete('forms/fields/{field}', [\App\Http\Controllers\Admin\PageFormController::class, 'destroyField'])->name('forms.fields.destroy');
    Route::get('forms/{form}/submissions', [\App\Http\Controllers\Admin\PageFormSubmissionController::class, 'index'])->name('forms.submissions');
    Route::delete('forms/submissions/{submission}', [\App\Http\Controllers\Admin\PageFormSubmissionController::class, 'destroy'])->name('forms.submissions.destroy');
});

// Frontend Form Submission
Route::post('forms/{form}/submit', [\App\Http\Controllers\PageFormSubmissionController::class, 'store'])->name('forms.submit');
```

### **Step 3: Controllers**

Karena controllers cukup panjang, saya akan membuat file terpisah untuk masing-masing.

---

## 🚀 Quick Start Commands

```bash
# 1. Run migrations
php artisan migrate

# 2. Create a test form
php artisan tinker
>>> $form = App\Models\PageForm::create(['name' => 'Contact Form', 'description' => 'Get in touch with us']);
>>> $form->fields()->create(['label' => 'Name', 'name' => 'name', 'type' => 'text', 'is_required' => true, 'order' => 1]);
>>> $form->fields()->create(['label' => 'Email', 'name' => 'email', 'type' => 'email', 'is_required' => true, 'order' => 2]);
>>> $form->fields()->create(['label' => 'Message', 'name' => 'message', 'type' => 'textarea', 'is_required' => true, 'order' => 3]);

# 3. Access admin panel
# http://localhost:8000/admin/forms
```

---

## 📋 Implementation Checklist

- [x] Migrations created
- [x] Models created
- [ ] Copy routes to web.php
- [ ] Copy controller code (next files)
- [ ] Create views (next files)
- [ ] Test in browser

---

## 📁 Files to Create/Update

### **Controllers (3 files):**
1. `app/Http/Controllers/Admin/PageFormController.php` - Main CRUD
2. `app/Http/Controllers/Admin/PageFormSubmissionController.php` - View submissions
3. `app/Http/Controllers/PageFormSubmissionController.php` - Frontend submit

### **Views (5 files):**
1. `resources/views/admin/forms/index.blade.php` - List forms
2. `resources/views/admin/forms/create.blade.php` - Create form
3. `resources/views/admin/forms/edit.blade.php` - Edit form
4. `resources/views/admin/forms/fields.blade.php` - Manage fields
5. `resources/views/admin/forms/submissions.blade.php` - View submissions

### **Component (1 file):**
1. `resources/views/components/page-form.blade.php` - Render form

---

## 🎯 Next Messages

Saya akan membuat file-file berikut dalam urutan:
1. PageFormController (main CRUD)
2. PageFormSubmissionController (admin)
3. PageFormSubmissionController (frontend)
4. Views (index, create, edit)
5. Views (fields, submissions)
6. Component (form renderer)

Total: ~6-8 messages

Ready? Let's continue!
