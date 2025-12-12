<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PageFormSubmission extends Model
{
    protected $fillable = [
        'page_form_id',
        'data',
        'ip_address',
        'user_agent',
        'status',
    ];

    protected $casts = [
        'data' => 'array',
    ];

    /**
     * Get the form that owns the submission
     */
    public function form()
    {
        return $this->belongsTo(PageForm::class, 'page_form_id');
    }

    /**
     * Scope to get pending submissions
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope to get reviewed submissions
     */
    public function scopeReviewed($query)
    {
        return $query->where('status', 'reviewed');
    }

    /**
     * Scope to get archived submissions
     */
    public function scopeArchived($query)
    {
        return $query->where('status', 'archived');
    }

    /**
     * Mark as reviewed
     */
    public function markAsReviewed()
    {
        $this->update(['status' => 'reviewed']);
    }

    /**
     * Mark as archived
     */
    public function markAsArchived()
    {
        $this->update(['status' => 'archived']);
    }

    /**
     * Get formatted submission date
     */
    public function getFormattedDateAttribute()
    {
        return $this->created_at->format('d M Y, H:i');
    }
}
