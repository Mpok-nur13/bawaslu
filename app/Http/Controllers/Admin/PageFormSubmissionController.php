<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PageForm;
use App\Models\PageFormSubmission;
use Illuminate\Http\Request;

class PageFormSubmissionController extends Controller
{
    public function index(PageForm $form)
    {
        $submissions = $form->submissions()->latest()->paginate(20);
        return view('admin.forms.submissions', compact('form', 'submissions'));
    }

    public function destroy(PageFormSubmission $submission)
    {
        $formId = $submission->page_form_id;
        $submission->delete();
        
        return redirect()->route('admin.forms.submissions', $formId)
            ->with('success', 'Submission deleted successfully!');
    }
}
