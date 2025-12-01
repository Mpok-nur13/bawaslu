<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TagSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tags = [
            ['name' => 'Pemilu 2024', 'slug' => 'pemilu-2024', 'description' => 'Berita seputar pemilu 2024'],
            ['name' => 'DPR', 'slug' => 'dpr', 'description' => 'Berita pemilihan DPR'],
            ['name' => 'Presiden', 'slug' => 'presiden', 'description' => 'Berita pemilihan Presiden'],
            ['name' => 'Pilkada', 'slug' => 'pilkada', 'description' => 'Berita pilihan kepala daerah'],
            ['name' => 'Transparansi', 'slug' => 'transparansi', 'description' => 'Transparansi pemilu'],
            ['name' => 'Fraud', 'slug' => 'fraud', 'description' => 'Pencegahan kecurangan pemilu'],
            ['name' => 'Demokrasi', 'slug' => 'demokrasi', 'description' => 'Edukasi demokrasi'],
            ['name' => 'HAM', 'slug' => 'ham', 'description' => 'Hak asasi manusia dalam pemilu'],
            ['name' => 'Partisipasi', 'slug' => 'partisipasi', 'description' => 'Partisipasi pemilih'],
            ['name' => 'Regulasi', 'slug' => 'regulasi', 'description' => 'Regulasi pemilu'],
        ];

        foreach ($tags as $tag) {
            \App\Models\Tag::create($tag);
        }
    }
}
