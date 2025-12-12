<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PageForm extends Model
{
    protected $fillable = [
        'page_id',
        'name',
        'description',
        'submit_button_text',
        'success_message',
        'email_notification',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Get the page that owns the form
     */
    public function page()
    {
        return $this->belongsTo(Page::class);
    }

    /**
     * Get the fields for the form
     */
    public function fields()
    {
        return $this->hasMany(PageFormField::class)->orderBy('order');
    }

    /**
     * Get the submissions for the form
     */
    public function submissions()
    {
        return $this->hasMany(PageFormSubmission::class);
    }

    /**
     * Scope to get only active forms
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Get total submissions count
     */
    public function getTotalSubmissionsAttribute()
    {
        return $this->submissions()->count();
    }

    /**
     * Get pending submissions count
     */
    public function getPendingSubmissionsAttribute()
    {
        return $this->submissions()->where('status', 'pending')->count();
    }
}
