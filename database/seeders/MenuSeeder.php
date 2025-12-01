<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $menus = [
            [
                'title' => 'Beranda',
                'slug' => 'beranda',
                'url' => '/',
                'order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'Tentang Kami',
                'slug' => 'tentang-kami',
                'url' => '#tentang',
                'order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'Blog',
                'slug' => 'blog',
                'url' => '/blog',
                'order' => 3,
                'is_active' => true,
            ],
            [
                'title' => 'Layanan',
                'slug' => 'layanan',
                'url' => '#layanan',
                'order' => 4,
                'is_active' => true,
            ],
            [
                'title' => 'Kontak',
                'slug' => 'kontak',
                'url' => '#kontak',
                'order' => 5,
                'is_active' => true,
            ],
            [
                'title' => 'FAQ',
                'slug' => 'faq',
                'url' => '/faq',
                'order' => 6,
                'is_active' => false,
            ],
        ];

        foreach ($menus as $menu) {
            Menu::create($menu);
        }
    }
}
