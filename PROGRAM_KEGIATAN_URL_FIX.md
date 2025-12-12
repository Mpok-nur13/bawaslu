# Fix Program/Kegiatan Menu URLs

## Masalah
Ketika klik submenu "Program/Kegiatan" di Pemilu dan Pilkada, tidak ada respon karena URL-nya salah (menggunakan `#program` yang merupakan anchor link).

## Penyebab
Semua menu "Program/Kegiatan" menggunakan URL `#program` atau `#program/datin` yang tidak mengarah ke halaman nyata, kecuali Pemilu 2019 > SDM > Program/Kegiatan yang sudah benar.

## Solusi
Update semua URL "Program/Kegiatan" menjadi `/regulation-documents?menu_id={id}` agar mengarah ke halaman daftar dokumen regulasi yang sesuai.

## Yang Diperbaiki
Total 41 menu yang diupdate:

### Pemilu 2019
- Penanganan Pelanggaran > Program/Kegiatan
- Pengawasan > Program/Kegiatan
- Hukum > Program/Kegiatan
- Penyelesaian Sengketa > Program/Kegiatan
- Humas > Program/Kegiatan
- Datin > Program/Kegiatan

### Pemilu 2024
- SDM > Program/Kegiatan
- Penanganan Pelanggaran > Program/Kegiatan
- Pengawasan > Program/Kegiatan
- Hukum > Program/Kegiatan
- Penyelesaian Sengketa > Program/Kegiatan
- Humas > Program/Kegiatan
- Datin > Program/Kegiatan

### Pemilu 2029
- SDM > Program/Kegiatan
- Penanganan Pelanggaran > Program/Kegiatan
- Pengawasan > Program/Kegiatan
- Hukum > Program/Kegiatan
- Penyelesaian Sengketa > Program/Kegiatan
- Humas > Program/Kegiatan
- Datin > Program/Kegiatan

### Pilkada 2020
- SDM > Program/Kegiatan
- Penanganan Pelanggaran > Program/Kegiatan
- Pengawasan > Program/Kegiatan
- Penyelesaian Sengketa > Program/Kegiatan
- Humas > Program/Kegiatan
- Datin > Program/Kegiatan

### Pilkada 2024
- SDM > Program/Kegiatan
- Penanganan Pelanggaran > Program/Kegiatan
- Pengawasan > Program/Kegiatan
- Hukum > Program/Kegiatan
- Penyelesaian Sengketa > Program/Kegiatan
- Humas > Program/Kegiatan
- Datin > Program/Kegiatan

### Pilkada 2029
- SDM > Program/Kegiatan
- Penanganan Pelanggaran > Program/Kegiatan
- Pengawasan > Program/Kegiatan
- Hukum > Program/Kegiatan
- Penyelesaian Sengketa > Program/Kegiatan
- Humas > Program/Kegiatan
- Datin > Program/Kegiatan

## Hasil
Sekarang semua menu "Program/Kegiatan" sudah berfungsi dengan baik dan mengarah ke halaman daftar dokumen regulasi yang sesuai dengan menu_id masing-masing.

## Testing
1. Refresh halaman (Ctrl + F5)
2. Klik menu Pemilu atau Pilkada
3. Pilih tahun (2019, 2020, 2024, 2029)
4. Pilih divisi (SDM, Penanganan Pelanggaran, dll)
5. Klik "Program/Kegiatan"
6. Seharusnya muncul halaman daftar dokumen regulasi
