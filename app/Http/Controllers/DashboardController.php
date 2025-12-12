<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Post;
use App\Models\PostCategory;
use App\Models\Menu;
use App\Models\Banner;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Redirect based on role
        if (auth()->user()->isAnggota()) {
            return redirect()->route('anggota.dashboard');
        }

        // Get statistics
        $stats = [
            'total_users' => User::count(),
            'total_posts' => Post::count(),
            'published_posts' => Post::where('status', 'published')->count(),
            'draft_posts' => Post::where('status', 'draft')->count(),
            'total_categories' => PostCategory::count(),
            'total_menus' => Menu::count(),
            'active_menus' => Menu::where('is_active', true)->count(),
            'total_banners' => Banner::count(),
            'active_banners' => Banner::where('is_active', true)->count(),
            'total_regulation_documents' => \App\Models\RegulationDocument::count(),
            'anggota_users' => User::where('role', 'anggota')->count(),
        ];

        // Get recent posts
        $recentPosts = Post::with('author', 'categories')
            ->latest()
            ->take(5)
            ->get();

        // Get recent users
        $recentUsers = User::latest()
            ->take(5)
            ->get();

        // Get posts by status
        $postsByStatus = [
            'published' => Post::where('status', 'published')->count(),
            'draft' => Post::where('status', 'draft')->count(),
            'archived' => Post::where('status', 'archived')->count(),
        ];

        // Get top authors (by posts and regulation documents uploaded)
        $topAuthors = User::withCount(['posts', 'regulationDocuments'])
            ->orderByRaw('(posts_count + regulation_documents_count) desc')
            ->take(5)
            ->get();

        // Get posts trend (last 7 days)
        $postsTrend = [];
        $postsTrendLabels = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $postsTrendLabels[] = $date->format('d M');
            $postsTrend[] = Post::whereDate('created_at', $date->format('Y-m-d'))->count();
        }

        return view('admin.dashboard', compact(
            'stats',
            'recentPosts',
            'recentUsers',
            'postsByStatus',
            'topAuthors',
            'postsTrend',
            'postsTrendLabels'
        ));
    }
}
