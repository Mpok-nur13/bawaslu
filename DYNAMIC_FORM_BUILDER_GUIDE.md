# Dynamic Form Builder untuk Pages - Complete Guide

## 🎯 Tujuan
Membuat sistem dimana admin bisa:
1. Membuat form custom dengan field-field yang bisa diatur sendiri
2. Attach form ke page tertentu
3. User bisa submit data melalui form
4. Admin bisa melihat dan manage submissions

---

## 📊 Database Structure

### **Tables:**

1. **page_forms** - Form yang dibuat admin
   - id
   - page_id (nullable) - Link ke page
   - name - Nama form
   - description
   - submit_button_text
   - success_message
   - email_notification (email untuk notifikasi)
   - is_active
   - timestamps

2. **page_form_fields** - Field dalam form
   - id
   - page_form_id
   - label - Label field
   - name - Name attribute (slug)
   - type - text, textarea, email, number, tel, file, select, radio, checkbox
   - placeholder
   - options (JSON) - Untuk select/radio/checkbox
   - validation_rules (JSON) - required, email, min, max, dll
   - order
   - is_required
   - timestamps

3. **page_form_submissions** - Data yang disubmit
   - id
   - page_form_id
   - data (JSON) - Semua data form
   - ip_address
   - user_agent
   - status - pending, reviewed, archived
   - timestamps

---

## 🚀 Implementation Steps

### **Step 1: Create Migrations**

```bash
php artisan make:migration create_page_forms_table
php artisan make:migration create_page_form_fields_table
php artisan make:migration create_page_form_submissions_table
```

### **Step 2: Create Models**

```bash
php artisan make:model PageForm
php artisan make:model PageFormField
php artisan make:model PageFormSubmission
```

### **Step 3: Create Controllers**

```bash
php artisan make:controller Admin/PageFormController --resource
php artisan make:controller Admin/PageFormFieldController
php artisan make:controller Admin/PageFormSubmissionController
php artisan make:controller PageFormSubmissionController
```

### **Step 4: Create Views**

Admin views:
- `resources/views/admin/page-forms/index.blade.php`
- `resources/views/admin/page-forms/create.blade.php`
- `resources/views/admin/page-forms/edit.blade.php`
- `resources/views/admin/page-forms/fields.blade.php`
- `resources/views/admin/page-forms/submissions.blade.php`

Frontend views:
- `resources/views/components/page-form.blade.php`

---

## 📝 Features

### **Admin Features:**

1. **Form Management**
   - Create/Edit/Delete forms
   - Set form name, description, success message
   - Set email notification
   - Activate/Deactivate form

2. **Field Builder**
   - Add/Edit/Delete fields
   - Drag & drop to reorder
   - Set field type (text, email, textarea, select, etc)
   - Set validation rules
   - Set options for select/radio/checkbox

3. **Submission Management**
   - View all submissions
   - Filter by form, date, status
   - Export to CSV/Excel
   - Mark as reviewed/archived
   - Delete submissions

### **Frontend Features:**

1. **Form Display**
   - Render form dynamically based on fields
   - Client-side validation
   - File upload support
   - AJAX submission
   - Success/Error messages

2. **User Experience**
   - Responsive design
   - Loading states
   - Error handling
   - Success confirmation

---

## 🎨 UI/UX Design

### **Admin - Form Builder:**

```
┌─────────────────────────────────────────┐
│ Form Builder                            │
├─────────────────────────────────────────┤
│ Form Name: [Contact Us Form        ]   │
│ Description: [                      ]   │
│ Success Message: [Thank you!       ]   │
│ Email Notification: [admin@site.com]   │
│                                         │
│ ┌─ Fields ─────────────────────────┐   │
│ │ 1. Name (Text) [Edit] [Delete]   │   │
│ │ 2. Email (Email) [Edit] [Delete] │   │
│ │ 3. Message (Textarea) [Edit]     │   │
│ │ [+ Add Field]                     │   │
│ └───────────────────────────────────┘   │
│                                         │
│ [Save Form] [Preview]                   │
└─────────────────────────────────────────┘
```

### **Admin - Field Editor:**

```
┌─────────────────────────────────────────┐
│ Add/Edit Field                          │
├─────────────────────────────────────────┤
│ Label: [Full Name              ]        │
│ Type: [Text ▼]                          │
│ Placeholder: [Enter your name  ]        │
│ Required: [✓]                           │
│                                         │
│ Validation Rules:                       │
│ [✓] Required                            │
│ [ ] Min Length: [3]                     │
│ [ ] Max Length: [100]                   │
│ [ ] Email Format                        │
│                                         │
│ [Save Field] [Cancel]                   │
└─────────────────────────────────────────┘
```

### **Frontend - Form Display:**

```
┌─────────────────────────────────────────┐
│ Contact Us                              │
├─────────────────────────────────────────┤
│ Name: *                                 │
│ [                              ]        │
│                                         │
│ Email: *                                │
│ [                              ]        │
│                                         │
│ Message: *                              │
│ [                              ]        │
│ [                              ]        │
│ [                              ]        │
│                                         │
│ [Submit]                                │
└─────────────────────────────────────────┘
```

---

## 💻 Code Structure

### **Models Relationship:**

```php
// PageForm
hasMany(PageFormField)
hasMany(PageFormSubmission)
belongsTo(Page)

// PageFormField
belongsTo(PageForm)

// PageFormSubmission
belongsTo(PageForm)
```

### **Routes:**

```php
// Admin routes
Route::resource('page-forms', PageFormController::class);
Route::post('page-forms/{form}/fields', [PageFormFieldController::class, 'store']);
Route::put('page-forms/fields/{field}', [PageFormFieldController::class, 'update']);
Route::delete('page-forms/fields/{field}', [PageFormFieldController::class, 'destroy']);
Route::get('page-forms/{form}/submissions', [PageFormSubmissionController::class, 'index']);

// Frontend routes
Route::post('forms/{form}/submit', [PageFormSubmissionController::class, 'store']);
```

---

## 🔧 Technical Details

### **Field Types Supported:**

1. **text** - Single line text
2. **textarea** - Multi-line text
3. **email** - Email input
4. **number** - Number input
5. **tel** - Phone number
6. **url** - URL input
7. **date** - Date picker
8. **file** - File upload
9. **select** - Dropdown
10. **radio** - Radio buttons
11. **checkbox** - Checkboxes

### **Validation Rules:**

- required
- email
- min:X
- max:X
- numeric
- url
- mimes:jpg,png,pdf
- max_file_size:2048

### **Data Storage:**

Submissions stored as JSON:
```json
{
  "name": "John Doe",
  "email": "john@example.com",
  "message": "Hello world",
  "file": "uploads/forms/abc123.pdf"
}
```

---

## 📦 Installation Steps

### **1. Run Migrations:**
```bash
php artisan migrate
```

### **2. Seed Sample Data (Optional):**
```bash
php artisan db:seed --class=PageFormSeeder
```

### **3. Install Dependencies:**
```bash
npm install sortablejs
npm run build
```

### **4. Configure Storage:**
```bash
php artisan storage:link
```

---

## 🎯 Usage Examples

### **Example 1: Contact Form**

Fields:
- Name (text, required)
- Email (email, required)
- Phone (tel, optional)
- Message (textarea, required)

### **Example 2: Registration Form**

Fields:
- Full Name (text, required)
- Email (email, required)
- Organization (text, required)
- Position (select, required)
- CV Upload (file, required, pdf only)

### **Example 3: Survey Form**

Fields:
- Name (text, required)
- Rating (radio, required, options: 1-5)
- Feedback (textarea, optional)
- Would Recommend (checkbox)

---

## 🚀 Next Steps

1. Implement migrations
2. Create models with relationships
3. Build admin controllers
4. Create admin views with form builder UI
5. Build frontend form renderer
6. Add AJAX submission
7. Implement email notifications
8. Add export functionality
9. Add form analytics

---

## 📝 Notes

- Forms can be attached to pages or standalone
- Submissions are stored as JSON for flexibility
- File uploads stored in `storage/app/public/forms`
- Email notifications sent on each submission
- Admin can export submissions to CSV
- Support for conditional fields (future enhancement)
- Support for multi-step forms (future enhancement)

---

Apakah Anda ingin saya lanjutkan dengan implementasi lengkapnya?
Saya bisa mulai dengan:
1. Migrations
2. Models
3. Controllers
4. Views

Atau Anda ingin fokus ke bagian tertentu dulu?
