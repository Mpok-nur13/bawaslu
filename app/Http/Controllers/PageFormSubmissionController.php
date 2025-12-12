<?php

namespace App\Http\Controllers;

use App\Models\PageForm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class PageFormSubmissionController extends Controller
{
    public function store(Request $request, PageForm $form)
    {
        // Build validation rules from form fields
        $rules = [];
        foreach ($form->fields as $field) {
            $fieldRules = [];
            if ($field->is_required) {
                $fieldRules[] = 'required';
            }
            if ($field->type === 'email') {
                $fieldRules[] = 'email';
            }
            if ($field->type === 'file') {
                $fieldRules[] = 'file';
                $fieldRules[] = 'max:2048'; // 2MB max
            }
            $rules[$field->name] = $fieldRules;
        }

        $validated = $request->validate($rules);

        // Handle file uploads
        foreach ($form->fields as $field) {
            if ($field->type === 'file' && $request->hasFile($field->name)) {
                $path = $request->file($field->name)->store('forms', 'public');
                $validated[$field->name] = $path;
            }
        }

        // Create submission
        $submission = $form->submissions()->create([
            'data' => $validated,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        // Send email notification if configured
        if ($form->email_notification) {
            try {
                Mail::raw(
                    "New form submission received:\n\n" . json_encode($validated, JSON_PRETTY_PRINT),
                    function ($message) use ($form) {
                        $message->to($form->email_notification)
                                ->subject('New Form Submission: ' . $form->name);
                    }
                );
            } catch (\Exception $e) {
                // Log error but don't fail submission
                \Log::error('Failed to send form notification: ' . $e->getMessage());
            }
        }

        return back()->with('form_success', $form->success_message);
    }
}
