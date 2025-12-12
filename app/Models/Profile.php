<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Profile extends Model
{
    protected $fillable = [
        'type',
        'name',
        'position',
        'phone',
        'email',
        'address',
        'photo',
        'description',
        'education',
        'nip',
        'order',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // Scope untuk filter berdasarkan tipe
    public function scopeProfile($query)
    {
        return $query->where('type', 'profile');
    }

    public function scopeStructure($query)
    {
        return $query->where('type', 'structure');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('order', 'asc');
    }

    // Accessor untuk URL foto
    public function getPhotoUrlAttribute()
    {
        if ($this->photo) {
            return Storage::url($this->photo);
        }
        return asset('images/default-avatar.png');
    }

    // Helper untuk delete foto
    public function deletePhoto()
    {
        if ($this->photo && Storage::exists($this->photo)) {
            Storage::delete($this->photo);
        }
    }
}
