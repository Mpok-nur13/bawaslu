# Multiple File Upload - Regulation Documents

## ✅ Fitur Baru: Upload Lebih dari 1 File Sekaligus

Sekarang anggota bisa upload **multiple PDF files** dalam satu kali submit!

---

## Cara Pakai

### 1. Buka Form Upload Document
- Login sebagai **Anggota**
- Klik menu **LHP** atau kategori dokumen lainnya
- Klik tombol **"Add New Document"**

### 2. Pilih Multiple Files
- Isi **Title**, **Description**, dll seperti biasa
- Di bagian **"Upload File"**:
  - Klik tombol **"Choose File"**
  - **Tekan CTRL** (Windows) atau **CMD** (Mac) sambil klik file-file yang mau diupload
  - Atau **drag & drop** multiple files sekaligus
  
### 3. Preview Files
- Setelah pilih files, akan muncul **preview list**:
  ```
  📄 3 file dipilih:
  - dokumen1.pdf (2.5 MB)
  - dokumen2.pdf (1.8 MB)
  - dokumen3.pdf (3.2 MB)
  ```

### 4. Submit
- Klik **"Save Document"**
- Semua file akan diupload sekaligus
- Muncul notifikasi: **"3 dokumen berhasil ditambahkan!"**

---

## Perubahan Teknis

### 1. View: `resources/views/anggota/regulation-documents/create.blade.php`
```html
<!-- BEFORE -->
<input type="file" name="file" accept=".pdf" required>

<!-- AFTER -->
<input type="file" name="files[]" accept=".pdf" multiple required>
```

### 2. Controller: `app/Http/Controllers/Anggota/RegulationDocumentController.php`
```php
// BEFORE: Upload 1 file
'file' => 'required|file|mimes:pdf|max:10240'

// AFTER: Upload multiple files
'files' => 'required|array|min:1',
'files.*' => 'required|file|mimes:pdf|max:10240'
```

### 3. Logic
- Loop semua files yang diupload
- Setiap file jadi 1 document record
- Title otomatis ditambah nomor: "Judul (2)", "Judul (3)", dst
- File name: `timestamp_index_originalname.pdf`

---

## Validasi

✅ **Yang Diperbolehkan:**
- Format: PDF only
- Size: Max 10MB per file
- Jumlah: Unlimited (tapi bijak ya, jangan ratusan sekaligus)

❌ **Yang Ditolak:**
- File bukan PDF
- File lebih dari 10MB
- Tidak ada file yang dipilih

---

## Contoh Use Case

### Upload LHP Bulanan
```
Title: LHP Januari 2024
Files:
- LHP_Januari_Bagian1.pdf
- LHP_Januari_Bagian2.pdf
- LHP_Januari_Lampiran.pdf

Result:
✅ LHP Januari 2024
✅ LHP Januari 2024 (2)
✅ LHP Januari 2024 (3)
```

### Upload Dokumen Terkait
```
Title: Peraturan Daerah No. 5 Tahun 2024
Files:
- Perda_05_2024.pdf
- Lampiran_A.pdf
- Lampiran_B.pdf
- Penjelasan.pdf

Result: 4 dokumen tersimpan dengan title yang sama
```

---

## Tips

1. **Penamaan File:**
   - Gunakan nama file yang jelas
   - Contoh: `LHP_2024_01_Bagian1.pdf`

2. **Ukuran File:**
   - Kompres PDF jika terlalu besar
   - Gunakan tools online seperti ilovepdf.com

3. **Organisasi:**
   - Upload file yang related dalam 1 batch
   - Gunakan title yang sama untuk dokumen yang berkaitan

4. **Browser Support:**
   - Chrome ✅
   - Firefox ✅
   - Edge ✅
   - Safari ✅

---

## Troubleshooting

### File tidak muncul di preview?
- Pastikan browser support JavaScript
- Refresh halaman dan coba lagi

### Upload gagal?
- Cek ukuran file (max 10MB per file)
- Pastikan format PDF
- Cek koneksi internet

### Hanya 1 file yang terupload?
- Pastikan pakai `name="files[]"` (dengan `[]`)
- Pastikan ada attribute `multiple` di input

---

## Database Structure

Setiap file disimpan sebagai record terpisah:

```
regulation_documents table:
+----+----------+------------------+------------------+
| id | menu_id  | title            | file_name        |
+----+----------+------------------+------------------+
| 1  | 37       | LHP Jan 2024     | lhp_part1.pdf    |
| 2  | 37       | LHP Jan 2024 (2) | lhp_part2.pdf    |
| 3  | 37       | LHP Jan 2024 (3) | lhp_lampiran.pdf |
+----+----------+------------------+------------------+
```

---

## Next Steps (Optional Enhancement)

Jika mau lebih advanced, bisa tambahkan:

1. **Progress Bar** saat upload
2. **Drag & Drop Zone** yang lebih visual
3. **File Preview** (thumbnail PDF)
4. **Batch Delete** untuk hapus multiple files
5. **Folder/Category** untuk grouping documents

Tapi untuk sekarang, fitur multiple upload sudah jalan! 🎉
