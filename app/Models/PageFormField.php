<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PageFormField extends Model
{
    protected $fillable = [
        'page_form_id',
        'label',
        'name',
        'type',
        'placeholder',
        'options',
        'validation_rules',
        'order',
        'is_required',
    ];

    protected $casts = [
        'options' => 'array',
        'validation_rules' => 'array',
        'is_required' => 'boolean',
    ];

    /**
     * Get the form that owns the field
     */
    public function form()
    {
        return $this->belongsTo(PageForm::class, 'page_form_id');
    }

    /**
     * Get validation rules as Laravel validation string
     */
    public function getValidationRulesStringAttribute()
    {
        $rules = [];
        
        if ($this->is_required) {
            $rules[] = 'required';
        }
        
        if ($this->validation_rules) {
            foreach ($this->validation_rules as $rule => $value) {
                if ($value === true) {
                    $rules[] = $rule;
                } elseif ($value) {
                    $rules[] = "$rule:$value";
                }
            }
        }
        
        return implode('|', $rules);
    }

    /**
     * Get field types
     */
    public static function getFieldTypes()
    {
        return [
            'text' => 'Text',
            'textarea' => 'Textarea',
            'email' => 'Email',
            'number' => 'Number',
            'tel' => 'Phone',
            'url' => 'URL',
            'date' => 'Date',
            'file' => 'File Upload',
            'select' => 'Select Dropdown',
            'radio' => 'Radio Buttons',
            'checkbox' => 'Checkboxes',
        ];
    }
}
