<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\PostCategory;
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posts = Post::with('author', 'categories')
                     ->latest('published_at')
                     ->get();
        
        return view('admin.posts.index', compact('posts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = PostCategory::all();
        return view('admin.posts.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'excerpt' => 'nullable|string|max:500',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'required|in:draft,published,archived',
            'is_featured' => 'nullable|boolean',
            'categories' => 'nullable|array',
            'categories.*' => 'exists:post_categories,id',
        ]);

        $validated['user_id'] = auth()->id();
        $validated['is_featured'] = $request->has('is_featured');

        // Handle featured image upload
        if ($request->hasFile('featured_image')) {
            $file = $request->file('featured_image');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->storeAs('posts', $filename, 'public');
            $validated['featured_image'] = 'posts/' . $filename;
        }

        $post = Post::create($validated);

        // Attach categories
        if (isset($validated['categories'])) {
            $post->categories()->sync($validated['categories']);
        }

        return redirect()->route('posts.index')
                        ->with('success', 'Postingan berhasil dibuat.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        return view('admin.posts.show', compact('post'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        $categories = PostCategory::all();
        $selectedCategories = $post->categories->pluck('id')->toArray();
        
        return view('admin.posts.edit', compact('post', 'categories', 'selectedCategories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'excerpt' => 'nullable|string|max:500',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'required|in:draft,published,archived',
            'is_featured' => 'nullable|boolean',
            'categories' => 'nullable|array',
            'categories.*' => 'exists:post_categories,id',
        ]);

        $validated['is_featured'] = $request->has('is_featured');

        // Handle featured image upload
        if ($request->hasFile('featured_image')) {
            // Delete old image if exists
            if ($post->featured_image && \Storage::disk('public')->exists($post->featured_image)) {
                \Storage::disk('public')->delete($post->featured_image);
            }

            $file = $request->file('featured_image');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->storeAs('posts', $filename, 'public');
            $validated['featured_image'] = 'posts/' . $filename;
        }

        $post->update($validated);

        // Sync categories
        if (isset($validated['categories'])) {
            $post->categories()->sync($validated['categories']);
        } else {
            $post->categories()->detach();
        }

        return redirect()->route('posts.index')
                        ->with('success', 'Postingan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        // Delete featured image
        if ($post->featured_image && \Storage::disk('public')->exists($post->featured_image)) {
            \Storage::disk('public')->delete($post->featured_image);
        }

        $post->delete();

        return redirect()->route('posts.index')
                        ->with('success', 'Postingan berhasil dihapus.');
    }

    /**
     * Toggle featured status
     */
    public function toggleFeatured(Post $post)
    {
        $post->update(['is_featured' => !$post->is_featured]);

        return redirect()->route('posts.index')
                        ->with('success', 'Status featured postingan berhasil diubah.');
    }

    /**
     * Publish a post
     */
    public function publish(Post $post)
    {
        $post->update([
            'status' => 'published',
            'published_at' => now(),
        ]);

        return redirect()->route('posts.index')
                        ->with('success', 'Postingan berhasil dipublikasikan.');
    }

    /**
     * Archive a post
     */
    public function archive(Post $post)
    {
        $post->update(['status' => 'archived']);

        return redirect()->route('posts.index')
                        ->with('success', 'Postingan berhasil diarsipkan.');
    }

    /**
     * Front-end: Display all published posts
     */
    public function frontendIndex()
    {
        $featured = Post::featured()->limit(3)->get();
        $posts = Post::published()->paginate(10);
        
        return view('posts.index', compact('featured', 'posts'));
    }

    /**
     * Front-end: Display a single post
     */
    public function frontendShow($slug)
    {
        $post = Post::where('slug', $slug)
                    ->published()
                    ->firstOrFail();

        $relatedPosts = Post::published()
                           ->where('id', '!=', $post->id)
                           ->limit(3)
                           ->get();

        return view('posts.show', compact('post', 'relatedPosts'));
    }

    /**
     * Front-end: Display posts by category
     */
    public function frontendCategory($slug)
    {
        $category = PostCategory::where('slug', $slug)->firstOrFail();
        $posts = $category->posts()
                         ->wherePivot('post_id', '!=', null)
                         ->where('status', 'published')
                         ->paginate(10);

        return view('posts.category', compact('category', 'posts'));
    }
}
