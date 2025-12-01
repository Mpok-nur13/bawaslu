<?php

namespace Database\Seeders;

use App\Models\PostCategory;
use Illuminate\Database\Seeder;

class PostCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Berita Pemilu',
                'slug' => 'berita-pemilu',
                'description' => 'Berita dan informasi terkini seputar pemilu',
                'icon' => 'fas fa-newspaper',
            ],
            [
                'name' => 'Edukasi Pemilih',
                'slug' => 'edukasi-pemilih',
                'description' => 'Materi edukasi untuk pemilih cerdas',
                'icon' => 'fas fa-graduation-cap',
            ],
            [
                'name' => 'Pengawasan',
                'slug' => 'pengawasan',
                'description' => 'Laporan pengawasan pemilu',
                'icon' => 'fas fa-search',
            ],
            [
                'name' => 'Regulasi',
                'slug' => 'regulasi',
                'description' => 'Peraturan dan hukum terkait pemilu',
                'icon' => 'fas fa-gavel',
            ],
            [
                'name' => 'Pengumuman',
                'slug' => 'pengumuman',
                'description' => 'Pengumuman resmi dari BAWASLU',
                'icon' => 'fas fa-bullhorn',
            ],
        ];

        foreach ($categories as $category) {
            PostCategory::create($category);
        }
    }
}
