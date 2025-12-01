<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Menu;

class UpdateRegulationMenuCommand extends Command
{
    protected $signature = 'menu:update-regulation-urls';
    protected $description = 'Update URLs for Regulation submenu items';

    public function handle()
    {
        $this->info('Updating Regulation menu URLs...');
        $this->newLine();

        // Find Regulasi parent menu
        $regulasiMenu = Menu::where('title', 'Regulasi')
            ->whereNull('parent_id')
            ->first();

        if (!$regulasiMenu) {
            $this->error('Regulasi menu not found!');
            return 1;
        }

        $this->info("Found Regulasi menu (ID: {$regulasiMenu->id})");
        $this->newLine();

        // Update URLs
        $updates = [
            'Undang-Undang' => '/regulations?type=undang-undang',
            'PKPU' => '/regulations?type=pkpu',
            'PERBAWASLU' => '/regulations?type=perbawaslu',
            'KPT' => '/regulations?type=kpt',
            'Putusan MK' => '/regulations?type=putusan-mk',
            'Peraturan Lain' => '/regulations?type=peraturan-lain',
        ];

        $updated = 0;
        $notFound = 0;

        foreach ($updates as $title => $url) {
            $menu = Menu::where('parent_id', $regulasiMenu->id)
                ->where('title', $title)
                ->first();

            if ($menu) {
                $oldUrl = $menu->url;
                $menu->update(['url' => $url]);
                $this->line("✓ {$title}: {$oldUrl} → {$url}");
                $updated++;
            } else {
                $this->warn("✗ Not found: {$title}");
                $notFound++;
            }
        }

        $this->newLine();
        $this->info("Update complete!");
        $this->info("Updated: {$updated}, Not found: {$notFound}");

        return 0;
    }
}
