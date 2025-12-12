<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    protected $fillable = [
        'menu_id',
        'title',
        'description',
        'file_path',
        'file_type',
        'file_size',
        'document_number',
        'document_date',
        'is_active',
        'order',
    ];

    protected $casts = [
        'document_date' => 'date',
        'is_active' => 'boolean',
    ];

    /**
     * Get the menu that owns the document
     */
    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }

    /**
     * Scope to get only active documents
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('order');
    }

    /**
     * Get file URL
     */
    public function getFileUrlAttribute()
    {
        return $this->file_path ? asset('storage/' . $this->file_path) : null;
    }

    /**
     * Get formatted file size
     */
    public function getFormattedFileSizeAttribute()
    {
        if (!$this->file_size) return '-';
        
        if ($this->file_size < 1024) {
            return $this->file_size . ' KB';
        }
        
        return round($this->file_size / 1024, 2) . ' MB';
    }
}
