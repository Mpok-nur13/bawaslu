<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Post;
use App\Models\PostCategory;
use App\Models\Banner;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Show the home page
     */
    public function index()
    {
        $menus = Menu::active()->get();
        $banners = Banner::active()->get();
        $featuredPosts = Post::featured()->published()->latest('published_at')->take(3)->get();
        $latestPosts = Post::published()->latest('published_at')->paginate(5);
        $categories = PostCategory::withCount('posts')->get();

        return view('home', [
            'menus' => $menus,
            'banners' => $banners,
            'featuredPosts' => $featuredPosts,
            'latestPosts' => $latestPosts,
            'categories' => $categories,
        ]);
    }

    /**
     * Show blog index
     */
    public function blog(Request $request)
    {
        $query = Post::published()->latest('published_at');

        // Search by title, content
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%");
            });
        }

        // Filter by category
        if ($request->filled('category')) {
            $query->whereHas('categories', function ($q) use ($request) {
                $q->where('slug', $request->get('category'));
            });
        }

        // Filter by tag
        if ($request->filled('tag')) {
            $query->whereHas('tags', function ($q) use ($request) {
                $q->where('slug', $request->get('tag'));
            });
        }

        $posts = $query->paginate(6);
        $recentPosts = Post::published()->latest('published_at')->take(5)->get();
        $categories = PostCategory::withCount('posts')->get();
        $tags = \App\Models\Tag::withCount('posts')->get();

        return view('blog.index', [
            'posts' => $posts,
            'recentPosts' => $recentPosts,
            'categories' => $categories,
            'tags' => $tags,
        ]);
    }

    /**
     * Show single blog post
     */
    public function show($slug)
    {
        $post = Post::where('slug', $slug)->published()->firstOrFail();
        
        // Get related posts from same categories
        $relatedPosts = Post::published()
            ->where('id', '!=', $post->id)
            ->whereHas('categories', function ($query) use ($post) {
                $query->whereIn('post_categories.id', $post->categories->pluck('id'));
            })
            ->take(3)
            ->get();

        // Get navigation posts
        $previousPost = Post::published()
            ->where('published_at', '<', $post->published_at)
            ->latest('published_at')
            ->first();

        $nextPost = Post::published()
            ->where('published_at', '>', $post->published_at)
            ->oldest('published_at')
            ->first();

        return view('blog.show', [
            'post' => $post,
            'relatedPosts' => $relatedPosts,
            'previousPost' => $previousPost,
            'nextPost' => $nextPost,
        ]);
    }

    /**
     * Show posts by category
     */
    public function category($slug)
    {
        $category = PostCategory::where('slug', $slug)->firstOrFail();
        
        $posts = $category->posts()
            ->published()
            ->latest('published_at')
            ->paginate(10);

        $recentPosts = Post::published()->latest('published_at')->take(5)->get();
        $categories = PostCategory::withCount('posts')->get();

        return view('blog.index', [
            'posts' => $posts,
            'recentPosts' => $recentPosts,
            'categories' => $categories,
            'categoryTitle' => $category->name,
        ]);
    }
}
