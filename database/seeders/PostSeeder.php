<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::first() ?? User::factory()->create(['email' => 'admin@bawaslu.go.id']);

        $posts = [
            [
                'title' => 'Persiapan Pengawasan Pemilu 2024 Masuki Fase Kritis',
                'slug' => 'persiapan-pengawasan-pemilu-2024-masuki-fase-kritis',
                'content' => '<p>BAWASLU telah menyiapkan seluruh infrastruktur pengawasan untuk memastikan pelaksanaan Pemilu 2024 yang jujur dan adil. Dengan memanfaatkan teknologi terkini dan koordinasi lintas lembaga, kami berkomitmen untuk mencegah segala bentuk kecurangan.</p><p>Tim pengawas telah diterjunkan ke seluruh wilayah Indonesia untuk memantau proses pendaftaran calon, kampanye, dan persiapan hari pemungutan suara.</p>',
                'excerpt' => 'BAWASLU telah menyiapkan seluruh infrastruktur pengawasan untuk memastikan pelaksanaan Pemilu 2024 yang jujur dan adil.',
                'status' => 'published',
                'is_featured' => true,
                'user_id' => $user->id,
                'published_at' => now()->subDays(5),
                'categories' => [1, 2],
                'tags' => [1, 5],
            ],
            [
                'title' => 'Kampanye Edukasi Pemilih Dimulai di 34 Provinsi',
                'slug' => 'kampanye-edukasi-pemilih-dimulai-di-34-provinsi',
                'content' => '<p>Dalam rangka meningkatkan kesadaran masyarakat tentang pentingnya hak pilih, BAWASLU meluncurkan kampanye edukasi pemilih yang komprehensif di seluruh nusantara.</p><p>Kampanye ini mencakup pengenalan tata cara pemungutan suara, pencegahan kecurangan, dan perlindungan hak-hak pemilih yang dijamin dalam UUD 1945.</p>',
                'excerpt' => 'Kampanye edukasi pemilih yang komprehensif di seluruh nusantara untuk meningkatkan kesadaran masyarakat.',
                'status' => 'published',
                'is_featured' => true,
                'user_id' => $user->id,
                'published_at' => now()->subDays(3),
                'categories' => [2, 5],
                'tags' => [2, 7, 9],
            ],
            [
                'title' => 'Mekanisme Pelaporan Dugaan Kecurangan Pemilu',
                'slug' => 'mekanisme-pelaporan-dugaan-kecurangan-pemilu',
                'content' => '<p>Masyarakat memiliki hak dan tanggung jawab untuk melaporkan segala dugaan kecurangan dalam penyelenggaraan pemilu. BAWASLU menyediakan berbagai saluran pelaporan yang mudah diakses.</p><p>Laporan dapat disampaikan melalui aplikasi mobile, hotline, atau langsung ke kantor BAWASLU terdekat dengan bukti-bukti yang jelas dan detail.</p>',
                'excerpt' => 'BAWASLU menyediakan saluran pelaporan yang mudah diakses untuk segala dugaan kecurangan pemilu.',
                'status' => 'published',
                'is_featured' => false,
                'user_id' => $user->id,
                'published_at' => now()->subDays(7),
                'categories' => [3, 4],
                'tags' => [5, 6, 8],
            ],
            [
                'title' => 'Panduan Lengkap untuk Pemilih Pemula',
                'slug' => 'panduan-lengkap-untuk-pemilih-pemula',
                'content' => '<p>Bagi yang pertama kali akan menggunakan hak pilihnya, kami sediakan panduan lengkap dan mudah dipahami tentang tata cara pemungutan suara.</p><p>Mulai dari verifikasi data pemilih, pengenalan surat suara, tata cara mencoblos, hingga prosedur penghitungan suara dijelaskan secara detail dan interaktif.</p>',
                'excerpt' => 'Panduan lengkap dan mudah dipahami tentang tata cara pemungutan suara untuk pemilih pemula.',
                'status' => 'published',
                'is_featured' => true,
                'user_id' => $user->id,
                'published_at' => now()->subDays(10),
                'categories' => [2],
                'tags' => [7, 9],
            ],
            [
                'title' => 'Pengumuman Hasil Verifikasi Calon Pileg 2024',
                'slug' => 'pengumuman-hasil-verifikasi-calon-pileg-2024',
                'content' => '<p>BAWASLU telah menyelesaikan proses verifikasi terhadap calon-calon anggota legislatif yang akan bertarung dalam pemilu 2024. Proses verifikasi dilakukan dengan ketat dan transparan.</p><p>Hasil verifikasi dapat dilihat secara lengkap di website resmi BAWASLU dengan pencarian berdasarkan nama, dapil, atau partai politik.</p>',
                'excerpt' => 'Proses verifikasi calon pileg telah selesai dengan hasil yang dapat diakses melalui website resmi BAWASLU.',
                'status' => 'published',
                'is_featured' => false,
                'user_id' => $user->id,
                'published_at' => now()->subDays(14),
                'categories' => [1, 4],
                'tags' => [1, 3, 10],
            ],
            [
                'title' => 'Komitmen BAWASLU terhadap Standar Internasional Pemilu',
                'slug' => 'komitmen-bawaslu-terhadap-standar-internasional-pemilu',
                'content' => '<p>Sebagai badan pengawas independen, BAWASLU berkomitmen mengikuti standar dan prinsip-prinsip internasional dalam menjalankan fungsi pengawasan pemilu.</p><p>Transparansi, akuntabilitas, dan profesionalisme menjadi fondasi dalam setiap keputusan dan tindakan yang kami ambil untuk menjaga integritas penyelenggaraan pemilu.</p>',
                'excerpt' => 'BAWASLU berkomitmen mengikuti standar dan prinsip-prinsip internasional dalam pengawasan pemilu.',
                'status' => 'published',
                'is_featured' => false,
                'user_id' => $user->id,
                'published_at' => now()->subDays(20),
                'categories' => [3],
                'tags' => [5, 8],
            ],
            [
                'title' => 'Koordinasi Lintas Negara dalam Pengawasan Pemilu',
                'slug' => 'koordinasi-lintas-negara-dalam-pengawasan-pemilu',
                'content' => '<p>BAWASLU mengundang pengamat internasional untuk memantau penyelenggaraan pemilu 2024. Koordinasi dengan observer dari berbagai negara bertujuan untuk memastikan kredibilitas dan legitimasi proses pemilu.</p><p>Pengamat internasional akan ditempatkan di berbagai lokasi untuk mencatat setiap aspek penyelenggaraan pemilu dengan objektif dan profesional.</p>',
                'excerpt' => 'BAWASLU mengundang pengamat internasional untuk memantau penyelenggaraan pemilu 2024.',
                'status' => 'published',
                'is_featured' => false,
                'user_id' => $user->id,
                'published_at' => now()->subDays(25),
                'categories' => [1],
                'tags' => [1, 5],
            ],
            [
                'title' => 'Literasi Digital untuk Mencegah Misinformasi Pemilu',
                'slug' => 'literasi-digital-untuk-mencegah-misinformasi-pemilu',
                'content' => '<p>Di era digital ini, misinformasi menjadi tantangan utama dalam proses pemilu. BAWASLU menyelenggarakan program literasi digital untuk meningkatkan kemampuan masyarakat membedakan informasi yang akurat dan yang tidak.</p><p>Program ini dirancang untuk semua kalangan, mulai dari pelajar, ibu rumah tangga, hingga kelompok usia lanjut.</p>',
                'excerpt' => 'Program literasi digital untuk meningkatkan kemampuan masyarakat membedakan informasi yang akurat.',
                'status' => 'published',
                'is_featured' => true,
                'user_id' => $user->id,
                'published_at' => now()->subDays(8),
                'categories' => [2],
                'tags' => [7, 9],
            ],
            [
                'title' => 'Perlindungan Data Pribadi Pemilih Dijamin Penuh',
                'slug' => 'perlindungan-data-pribadi-pemilih-dijamin-penuh',
                'content' => '<p>Dalam era transformasi digital, BAWASLU menjamin keamanan dan privasi data pribadi seluruh pemilih yang terdaftar. Sistem keamanan berlapis telah diterapkan untuk mencegah kebocoran data.</p><p>Setiap basis data pemilih dienkripsi dan hanya dapat diakses oleh personil yang berwenang dengan protokol keamanan yang ketat.</p>',
                'excerpt' => 'BAWASLU menjamin keamanan dan privasi data pribadi seluruh pemilih yang terdaftar.',
                'status' => 'published',
                'is_featured' => false,
                'user_id' => $user->id,
                'published_at' => now()->subDays(30),
                'categories' => [4],
                'tags' => [8],
            ],
        ];

        foreach ($posts as $postData) {
            $categories = $postData['categories'];
            $tags = $postData['tags'];
            unset($postData['categories'], $postData['tags']);

            $post = Post::create($postData);
            $post->categories()->sync($categories);
            $post->tags()->sync($tags);
        }
    }
}
