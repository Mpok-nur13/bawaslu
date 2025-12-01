<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pages = [
            [
                'title' => 'Tentang Kami',
                'slug' => 'tentang-kami',
                'excerpt' => 'Mengenal lebih dekat Bawaslu sebagai lembaga pengawas pemilu di Indonesia',
                'content' => "Badan Pengawas Pemilihan Umum (Bawaslu) adalah lembaga penyelenggara pemilu yang bertugas mengawasi penyelenggaraan pemilu di seluruh wilayah Negara Kesatuan Republik Indonesia.\n\nBawaslu bersifat nasional, tetap, dan mandiri dalam melaksanakan tugasnya. Bawaslu berkedudukan di ibu kota negara dan memiliki perwakilan di provinsi dan kabupaten/kota.\n\nVisi Bawaslu adalah terwujudnya Bawaslu yang profesional, berintegritas, dan dipercaya dalam mengawal pemilu yang demokratis.\n\nMisi Bawaslu:\n1. Memperkuat kelembagaan pengawas pemilu\n2. Meningkatkan kualitas pengawasan pemilu\n3. Meningkatkan partisipasi masyarakat dalam pengawasan pemilu\n4. Meningkatkan sinergi dengan pemangku kepentingan",
                'meta_title' => 'Tentang Bawaslu - Badan Pengawas Pemilihan Umum',
                'meta_description' => 'Mengenal lebih dekat Bawaslu sebagai lembaga pengawas pemilu di Indonesia',
                'is_active' => true,
            ],
            [
                'title' => 'Kontak',
                'slug' => 'kontak',
                'excerpt' => 'Hubungi kami untuk informasi lebih lanjut',
                'content' => "Hubungi Kami\n\nAlamat:\nJl. MH Thamrin No. 14\nJakarta Pusat 10350\n\nTelepon: (021) 31937223\nFax: (021) 31937224\nEmail: info@bawaslu.go.id\n\nJam Operasional:\nSenin - Jumat: 08:00 - 17:00 WIB\nSabtu - Minggu: Tutup\n\nUntuk pengaduan atau laporan pelanggaran pemilu, silakan hubungi:\nHotline: 08111-2000-985\nEmail: pengaduan@bawaslu.go.id",
                'meta_title' => 'Kontak Bawaslu',
                'meta_description' => 'Hubungi Bawaslu untuk informasi dan pengaduan',
                'is_active' => true,
            ],
            [
                'title' => 'Profil',
                'slug' => 'profil',
                'excerpt' => 'Profil lengkap Badan Pengawas Pemilihan Umum',
                'content' => "Profil Bawaslu\n\nBadan Pengawas Pemilihan Umum (Bawaslu) dibentuk berdasarkan Undang-Undang Nomor 7 Tahun 2017 tentang Pemilihan Umum.\n\nTugas Pokok:\n- Mengawasi penyelenggaraan pemilu\n- Menerima laporan pelanggaran pemilu\n- Menyelesaikan sengketa pemilu\n- Melakukan pencegahan dan penindakan pelanggaran pemilu\n\nWewenang:\n- Menerima dan menindaklanjuti laporan pelanggaran pemilu\n- Mengawasi pelaksanaan tahapan pemilu\n- Mencegah terjadinya praktik politik uang\n- Mengawasi netralitas ASN, TNI, dan Polri\n\nStruktur Organisasi:\n- Ketua\n- Wakil Ketua\n- Anggota (5 orang)\n- Sekretariat Jenderal\n- Direktorat",
                'meta_title' => 'Profil Bawaslu',
                'meta_description' => 'Profil lengkap Badan Pengawas Pemilihan Umum Indonesia',
                'is_active' => true,
            ],
        ];

        foreach ($pages as $page) {
            \App\Models\Page::create($page);
        }
    }
}
