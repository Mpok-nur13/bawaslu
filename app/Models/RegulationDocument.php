<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class RegulationDocument extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'menu_id',
        'title',
        'document_number',
        'document_date',
        'description',
        'file_path',
        'file_name',
        'file_size',
        'is_active',
        'download_count',
        'user_id',
    ];

    protected $casts = [
        'document_date' => 'date',
        'is_active' => 'boolean',
        'download_count' => 'integer',
    ];

    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getFileUrlAttribute()
    {
        return $this->file_path ? Storage::url($this->file_path) : null;
    }

    public function getFileSizeHumanAttribute()
    {
        if (!$this->file_size) return '-';
        
        $units = ['B', 'KB', 'MB', 'GB'];
        $size = $this->file_size;
        $unit = 0;
        
        while ($size >= 1024 && $unit < count($units) - 1) {
            $size /= 1024;
            $unit++;
        }
        
        return round($size, 2) . ' ' . $units[$unit];
    }

    public function getFileTypeAttribute()
    {
        if (!$this->file_path) return null;
        
        $extension = pathinfo($this->file_path, PATHINFO_EXTENSION);
        return strtolower($extension);
    }

    public function incrementDownload()
    {
        $this->increment('download_count');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByMenu($query, $menuId)
    {
        return $query->where('menu_id', $menuId);
    }
}
