<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Post extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title',
        'slug',
        'content',
        'excerpt',
        'featured_image',
        'status',
        'is_featured',
        'user_id',
        'published_at',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'published_at' => 'datetime',
    ];

    /**
     * Get the author of the post
     */
    public function author()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Get all categories for this post
     */
    public function categories()
    {
        return $this->belongsToMany(PostCategory::class, 'post_category');
    }

    /**
     * Get all tags for this post
     */
    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'post_tag');
    }

    /**
     * Scope untuk mendapatkan postingan yang published
     */
    public function scopePublished($query)
    {
        return $query->where('status', 'published')
                     ->whereNotNull('published_at')
                     ->orderBy('published_at', 'desc');
    }

    /**
     * Scope untuk mendapatkan postingan featured
     */
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true)
                     ->published();
    }

    /**
     * Scope untuk mendapatkan postingan terbaru
     */
    public function scopeLatest($query)
    {
        return $query->published()
                     ->orderBy('published_at', 'desc');
    }

    /**
     * Generate slug otomatis
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (!$model->slug) {
                $model->slug = \Str::slug($model->title);
            }
            
            // Auto set published_at jika status adalah published
            if ($model->status === 'published' && !$model->published_at) {
                $model->published_at = now();
            }
        });

        static::updating(function ($model) {
            // Auto set published_at jika status berubah menjadi published
            if ($model->status === 'published' && !$model->published_at) {
                $model->published_at = now();
            }
        });
    }

    /**
     * Get excerpt atau substring dari content
     */
    public function getExcerptAttribute($value)
    {
        if ($value) {
            return $value;
        }

        return \Str::limit(strip_tags($this->content), 200, '...');
    }
}
