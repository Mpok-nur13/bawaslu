<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Regulation extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title',
        'number',
        'type',
        'description',
        'file_path',
        'file_name',
        'file_size',
        'issued_date',
        'issued_by',
        'is_active',
        'download_count',
        'user_id',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'issued_date' => 'date',
        'download_count' => 'integer',
    ];

    /**
     * Relasi ke User (uploader)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope untuk filter by type
     */
    public function scopeOfType($query, $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope untuk regulasi aktif
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Get type label
     */
    public function getTypeLabelAttribute()
    {
        $labels = [
            'undang-undang' => 'Undang-Undang',
            'pkpu' => 'PKPU',
            'perbawaslu' => 'PERBAWASLU',
            'kpt' => 'KPT',
            'putusan-mk' => 'Putusan MK',
            'peraturan-lain' => 'Peraturan Lain',
        ];

        return $labels[$this->type] ?? $this->type;
    }

    /**
     * Get file size in human readable format
     */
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

    /**
     * Increment download count
     */
    public function incrementDownload()
    {
        $this->increment('download_count');
    }
}
