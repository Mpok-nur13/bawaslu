<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BannerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $banners = [
            [
                'title' => 'Menjaga Integritas Pemilu Indonesia',
                'description' => 'Badan Pengawas Pemilihan Umum berkomitmen untuk memastikan pelaksanaan pemilu yang jujur, adil, dan demokratis di seluruh Indonesia.',
                'image' => 'banners/default1.jpg',
                'button_text' => 'Baca Blog',
                'button_url' => '/blog',
                'order' => 0,
                'is_active' => true,
            ],
            [
                'title' => 'Pengawasan Pemilu yang Profesional',
                'description' => 'Kami hadir untuk memastikan setiap suara rakyat terhitung dengan benar dan transparan.',
                'image' => 'banners/default2.jpg',
                'button_text' => 'Pelajari Lebih Lanjut',
                'button_url' => '#tentang',
                'order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'Demokrasi untuk Indonesia',
                'description' => 'Bersama membangun demokrasi yang kuat dan berintegritas untuk masa depan Indonesia yang lebih baik.',
                'image' => 'banners/default3.jpg',
                'button_text' => 'Hubungi Kami',
                'button_url' => '/kontak',
                'order' => 2,
                'is_active' => true,
            ],
        ];

        foreach ($banners as $banner) {
            \App\Models\Banner::create($banner);
        }
    }
}
