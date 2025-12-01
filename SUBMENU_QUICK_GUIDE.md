# Quick Guide: Submenu Feature

## 🎉 Fitur Submenu Sudah Aktif!

Menu sekarang bisa memiliki **submenu/dropdown** dengan jumlah tidak terbatas.

## 🚀 Cara Cepat Membuat Submenu

### Step 1: Buat Menu Parent
1. Login admin → Klik **"Menus"**
2. Klik **"+ Buat Menu Baru"**
3. Isi:
   - Judul: **"Tentang"**
   - Parent Menu: **"-- Menu Utama (Tanpa Parent) --"**
   - Tipe Link: Pilih URL atau Halaman
   - Isi URL/Halaman
4. Klik **"Simpan Menu"**

### Step 2: Buat Submenu Pertama
1. Klik **"+ Buat Menu Baru"** lagi
2. Isi:
   - Judul: **"Profil"**
   - Parent Menu: **"Tentang"** ← Pilih menu parent
   - Tipe Link: Pilih URL atau Halaman
   - Isi URL/Halaman
3. Klik **"Simpan Menu"**

### Step 3: Buat Submenu Lainnya
Ulangi Step 2 untuk submenu lain:
- "Visi Misi" → Parent: Tentang
- "Struktur Organisasi" → Parent: Tentang
- dst...

## 📱 Hasil di Website

### Desktop
Hover menu "Tentang" → Dropdown muncul dengan submenu

### Mobile
Klik menu "Tentang" → Submenu expand/collapse

## 💡 Tips

✅ **DO:**
- Buat parent menu dulu, baru submenu
- Max 5-7 submenu per parent
- Gunakan nama singkat

❌ **DON'T:**
- Jangan buat submenu dari submenu (max 1 level)
- Jangan terlalu banyak submenu

## 🎯 Contoh Struktur

```
Home
Tentang ▼
  ├─ Profil
  ├─ Visi Misi
  └─ Struktur Organisasi
Berita
Kontak
```

## ⚠️ Penting!

Jika hapus menu parent, **semua submenu juga terhapus!**

## ✅ Selesai!

Fitur submenu siap digunakan. Selamat mencoba! 🎊
