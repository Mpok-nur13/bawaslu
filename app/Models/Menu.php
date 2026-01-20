<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Menu extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'parent_id',
        'title',
        'slug',
        'url',
        'page_id',
        'link_type',
        'order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Relasi ke Page
     */
    public function page()
    {
        return $this->belongsTo(Page::class);
    }

    /**
     * Relasi ke Parent Menu
     */
    public function parent()
    {
        return $this->belongsTo(Menu::class, 'parent_id');
    }

    /**
     * Relasi ke Children/Submenu
     */
    public function children()
    {
        return $this->hasMany(Menu::class, 'parent_id')->orderBy('order');
    }

    /**
     * Relasi ke Documents
     */
    public function documents()
    {
        return $this->hasMany(Document::class)->orderBy('order');
    }

    /**
     * Relasi ke Regulation Documents
     */
    public function regulationDocuments()
    {
        return $this->hasMany(RegulationDocument::class);
    }

    /**
     * Relasi ke Children yang aktif
     */
    public function activeChildren()
    {
        return $this->hasMany(Menu::class, 'parent_id')
            ->where('is_active', true)
            ->orderBy('order');
    }

    /**
     * Check if menu has children
     */
    public function hasChildren()
    {
        return $this->children()->count() > 0;
    }

    /**
     * Get the actual URL for this menu
     */
    public function getActualUrlAttribute()
    {
        if ($this->link_type === 'page' && $this->page) {
            return route('page.show', $this->page->slug);
        }
        return $this->url;
    }

    /**
     * Get smart URL based on user role
     * Converts admin URLs to anggota URLs for anggota users
     */
    public function getSmartUrlAttribute()
    {
        $url = $this->actual_url;
        
        // If user is anggota, convert admin URLs to anggota URLs
        if (auth()->check() && auth()->user()->role === 'anggota') {
            // Convert /regulation-documents to /anggota/regulation-documents
            if (str_starts_with($url, '/regulation-documents')) {
                $url = '/anggota' . $url;
            }
            // Convert /documents to /anggota/documents  
            if (str_starts_with($url, '/documents') && !str_starts_with($url, '/anggota/documents')) {
                $url = '/anggota' . $url;
            }
        }
        
        return $url;
    }

    /**
     * Scope untuk mendapatkan menu yang aktif saja
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('order', 'asc');
    }

    /**
     * Scope untuk mendapatkan menu parent saja (tanpa submenu)
     */
    public function scopeParentOnly($query)
    {
        return $query->whereNull('parent_id');
    }

    /**
     * Get all descendants (children, grandchildren, etc.)
     */
    public function descendants()
    {
        return $this->children()->with('descendants');
    }

    /**
     * Get all descendant IDs (including children, grandchildren, etc.)
     * Useful for querying documents in all sub-menus
     */
    public function getAllDescendantIds()
    {
        $ids = collect([$this->id]);
        
        foreach ($this->children as $child) {
            $ids = $ids->merge($child->getAllDescendantIds());
        }
        
        return $ids;
    }

    /**
     * Get all ancestors (parent, grandparent, etc.)
     */
    public function ancestors()
    {
        $ancestors = collect([]);
        $parent = $this->parent;
        
        while ($parent) {
            $ancestors->push($parent);
            $parent = $parent->parent;
        }
        
        return $ancestors;
    }

    /**
     * Get menu depth level (0 = root, 1 = first level submenu, etc.)
     */
    public function getDepthAttribute()
    {
        return $this->ancestors()->count();
    }

    /**
     * Get full path (Parent > Child > Grandchild)
     */
    public function getFullPathAttribute()
    {
        $path = $this->ancestors()->reverse()->pluck('title')->toArray();
        $path[] = $this->title;
        return implode(' > ', $path);
    }

    /**
     * Check if this menu can be parent of another menu (prevent circular reference)
     */
    public function canBeParentOf($menuId)
    {
        if ($this->id == $menuId) {
            return false;
        }
        
        // Check if the target menu is an ancestor of this menu
        $menu = self::find($menuId);
        if ($menu) {
            $ancestorIds = $menu->ancestors()->pluck('id')->toArray();
            if (in_array($this->id, $ancestorIds)) {
                return false;
            }
        }
        
        return true;
    }

    /**
     * Get hierarchical menu tree (only active menus)
     */
    public static function getTree($parentId = null, $activeOnly = true)
    {
        $query = self::where('parent_id', $parentId)
            ->orderBy('order');
        
        if ($activeOnly) {
            $query->where('is_active', true);
            // Eager load active children recursively
            $query->with(['activeChildren' => function($q) {
                $q->with('activeChildren');
            }]);
        } else {
            $query->with(['children' => function($q) {
                $q->with('children');
            }]);
        }
        
        return $query->get();
    }

    /**
     * Get flat list with indentation for dropdown
     */
    public static function getFlatListWithIndentation($excludeId = null, $parentId = null, $prefix = '')
    {
        $menus = self::where('parent_id', $parentId)
            ->when($excludeId, function($query) use ($excludeId) {
                return $query->where('id', '!=', $excludeId);
            })
            ->orderBy('order')
            ->get();

        $result = collect([]);

        foreach ($menus as $menu) {
            // Add current menu
            $menu->indented_title = $prefix . $menu->title;
            $result->push($menu);

            // Add children recursively
            $children = self::getFlatListWithIndentation($excludeId, $menu->id, $prefix . '── ');
            $result = $result->merge($children);
        }

        return $result;
    }

    /**
     * Check if slug is unique for parent menus only
     */
    public static function isSlugUniqueForParent($slug, $parentId = null, $excludeId = null)
    {
        $query = self::where('slug', $slug);
        
        // Only check uniqueness for parent menus (parent_id is NULL)
        if ($parentId === null) {
            $query->whereNull('parent_id');
        } else {
            // For submenus, slug can be duplicate across different parents
            // But should be unique within the same parent
            $query->where('parent_id', $parentId);
        }
        
        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }
        
        return $query->count() === 0;
    }

    /**
     * Generate slug otomatis
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (!$model->slug) {
                $baseSlug = \Str::slug($model->title);
                $slug = $baseSlug;
                $counter = 1;
                
                // For parent menus, ensure slug is unique
                // For submenus, slug can be same as long as parent is different
                while (!self::isSlugUniqueForParent($slug, $model->parent_id)) {
                    $slug = $baseSlug . '-' . $counter;
                    $counter++;
                }
                
                $model->slug = $slug;
            }
        });

        static::updating(function ($model) {
            // If title changed and slug not manually set, regenerate slug
            if ($model->isDirty('title') && !$model->isDirty('slug')) {
                $baseSlug = \Str::slug($model->title);
                $slug = $baseSlug;
                $counter = 1;
                
                while (!self::isSlugUniqueForParent($slug, $model->parent_id, $model->id)) {
                    $slug = $baseSlug . '-' . $counter;
                    $counter++;
                }
                
                $model->slug = $slug;
            }
        });

        // When deleting a menu, also delete all its children
        static::deleting(function ($model) {
            $model->children()->each(function ($child) {
                $child->delete();
            });
        });
    }
}
