<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Menu;

class DebugMenuCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'menu:debug';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Debug menu hierarchy and display tree structure';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('=================================');
        $this->info('   MENU HIERARCHY DEBUG TOOL    ');
        $this->info('=================================');
        $this->newLine();

        // Get all menus
        $allMenus = Menu::orderBy('parent_id')->orderBy('order')->get();
        $this->info("Total menus in database: " . $allMenus->count());
        $this->newLine();

        // Display all menus with details
        $this->info('All Menus:');
        $this->info('----------');
        
        $headers = ['ID', 'Title', 'Parent', 'Active', 'Order', 'URL'];
        $rows = [];
        
        foreach ($allMenus as $menu) {
            $rows[] = [
                $menu->id,
                $menu->title,
                $menu->parent ? $menu->parent->title : 'ROOT',
                $menu->is_active ? '✓' : '✗',
                $menu->order,
                $menu->actual_url ?? $menu->url,
            ];
        }
        
        $this->table($headers, $rows);
        $this->newLine();

        // Get tree structure
        $tree = Menu::getTree();
        $this->info("Root menus (active only): " . $tree->count());
        $this->newLine();

        // Display tree structure
        $this->info('Menu Tree Structure:');
        $this->info('--------------------');
        $this->displayTree($tree);
        $this->newLine();

        // Check for issues
        $this->info('Checking for issues:');
        $this->info('--------------------');
        
        $issues = [];
        
        // Check for inactive menus
        $inactiveCount = Menu::where('is_active', false)->count();
        if ($inactiveCount > 0) {
            $issues[] = "⚠ Found {$inactiveCount} inactive menu(s)";
        }
        
        // Check for menus without order
        $noOrderCount = Menu::whereNull('order')->orWhere('order', 0)->count();
        if ($noOrderCount > 0) {
            $issues[] = "⚠ Found {$noOrderCount} menu(s) without proper order";
        }
        
        // Check for orphaned menus
        $orphanedMenus = Menu::whereNotNull('parent_id')
            ->whereNotIn('parent_id', Menu::pluck('id'))
            ->get();
        if ($orphanedMenus->count() > 0) {
            $issues[] = "⚠ Found {$orphanedMenus->count()} orphaned menu(s) (parent doesn't exist)";
        }
        
        if (empty($issues)) {
            $this->info('✓ No issues found!');
        } else {
            foreach ($issues as $issue) {
                $this->warn($issue);
            }
        }
        
        $this->newLine();
        $this->info('Debug complete!');
        
        return 0;
    }

    /**
     * Display menu tree recursively
     */
    private function displayTree($menus, $level = 0)
    {
        foreach ($menus as $menu) {
            $indent = str_repeat('  ', $level);
            $icon = $menu->activeChildren->count() > 0 ? '📁' : '📄';
            $status = $menu->is_active ? '✓' : '✗';
            
            $this->line(
                $indent . $icon . ' ' . 
                $menu->title . 
                " (ID: {$menu->id}, Active: {$status}, Children: {$menu->activeChildren->count()})"
            );
            
            if ($menu->activeChildren->count() > 0) {
                $this->displayTree($menu->activeChildren, $level + 1);
            }
        }
    }
}
