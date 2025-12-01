<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Menu;

class UpdateProfileMenuCommand extends Command
{
    protected $signature = 'menu:update-profile-urls';
    protected $description = 'Update URL untuk submenu Profil & Struktur Organisasi';

    public function handle()
    {
        $this->info('Memulai update URL menu Profil & Struktur Organisasi...');

        // Cari parent menu
        $parentMenu = Menu::where('title', 'LIKE', '%Profil%')
            ->where('title', 'LIKE', '%Struktur%')
            ->whereNull('parent_id')
            ->first();

        if (!$parentMenu) {
            $this->error('Menu parent "Profil & Struktur Organisasi" tidak ditemukan!');
            $this->info('Mencoba mencari dengan kata kunci lain...');
            
            // Coba cari dengan kata kunci berbeda
            $parentMenu = Menu::where(function($query) {
                $query->where('title', 'LIKE', '%Profil%')
                      ->orWhere('slug', 'LIKE', '%profil%');
            })
            ->whereNull('parent_id')
            ->first();
        }

        if (!$parentMenu) {
            $this->error('Menu parent tidak ditemukan. Silakan buat menu parent terlebih dahulu.');
            return 1;
        }

        $this->info("Menu parent ditemukan: {$parentMenu->title} (ID: {$parentMenu->id})");

        // Update submenu Profil Lembaga
        $updated = 0;
        
        $profilLembaga = Menu::where('parent_id', $parentMenu->id)
            ->where(function($query) {
                $query->where('title', 'LIKE', '%Profil%Lembaga%')
                      ->orWhere('slug', 'profil-lembaga')
                      ->orWhere('title', 'Profil Lembaga');
            })
            ->first();

        if ($profilLembaga) {
            $profilLembaga->update([
                'url' => '/profiles?type=profile',
                'link_type' => 'url'
            ]);
            $this->info("✓ Updated: {$profilLembaga->title} -> /profiles?type=profile");
            $updated++;
        } else {
            $this->warn('Submenu "Profil Lembaga" tidak ditemukan');
        }

        // Update submenu Profil Pimpinan
        $profilPimpinan = Menu::where('parent_id', $parentMenu->id)
            ->where(function($query) {
                $query->where('title', 'LIKE', '%Profil%Pimpinan%')
                      ->orWhere('slug', 'profil-pimpinan');
            })
            ->first();

        if ($profilPimpinan) {
            $profilPimpinan->update([
                'url' => '/profiles?type=profile',
                'link_type' => 'url'
            ]);
            $this->info("✓ Updated: {$profilPimpinan->title} -> /profiles?type=profile");
            $updated++;
        }

        // Update submenu Profil Sekertariat
        $profilSekertariat = Menu::where('parent_id', $parentMenu->id)
            ->where(function($query) {
                $query->where('title', 'LIKE', '%Profil%Sekertariat%')
                      ->orWhere('slug', 'profil-sekertariat');
            })
            ->first();

        if ($profilSekertariat) {
            $profilSekertariat->update([
                'url' => '/profiles?type=structure',
                'link_type' => 'url'
            ]);
            $this->info("✓ Updated: {$profilSekertariat->title} -> /profiles?type=structure");
            $updated++;
        }

        // Update submenu Struktur Organisasi (jika ada)
        $strukturOrganisasi = Menu::where('parent_id', $parentMenu->id)
            ->where(function($query) {
                $query->where('title', 'LIKE', '%Struktur%Organisasi%')
                      ->orWhere('slug', 'struktur-organisasi')
                      ->orWhere('title', 'Struktur Organisasi');
            })
            ->first();

        if ($strukturOrganisasi) {
            $strukturOrganisasi->update([
                'url' => '/profiles?type=structure',
                'link_type' => 'url'
            ]);
            $this->info("✓ Updated: {$strukturOrganisasi->title} -> /profiles?type=structure");
            $updated++;
        }

        // Tampilkan semua submenu yang ada
        $this->info("\nSubmenu yang tersedia di bawah '{$parentMenu->title}':");
        $submenus = Menu::where('parent_id', $parentMenu->id)->get();
        
        if ($submenus->isEmpty()) {
            $this->warn('Tidak ada submenu ditemukan!');
        } else {
            foreach ($submenus as $submenu) {
                $this->line("  - {$submenu->title} (slug: {$submenu->slug}, url: {$submenu->url})");
            }
        }

        $this->info("\n✓ Selesai! Total {$updated} menu berhasil diupdate.");
        
        return 0;
    }
}
