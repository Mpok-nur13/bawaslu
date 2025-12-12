<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PageForm;
use App\Models\PageFormField;
use App\Models\Page;
use Illuminate\Http\Request;

class PageFormController extends Controller
{
    public function index()
    {
        $forms = PageForm::with('page')->withCount('submissions')->latest()->paginate(10);
        return view('admin.forms.index', compact('forms'));
    }

    public function create()
    {
        $pages = Page::all();
        return view('admin.forms.create', compact('pages'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'page_id' => 'nullable|exists:pages,id',
            'submit_button_text' => 'required|string|max:255',
            'success_message' => 'required|string',
            'email_notification' => 'nullable|email',
            'is_active' => 'boolean',
        ]);

        $form = PageForm::create($validated);

        return redirect()->route('admin.forms.fields', $form)
            ->with('success', 'Form created successfully! Now add fields.');
    }

    public function edit(PageForm $form)
    {
        $pages = Page::all();
        return view('admin.forms.edit', compact('form', 'pages'));
    }

    public function update(Request $request, PageForm $form)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'page_id' => 'nullable|exists:pages,id',
            'submit_button_text' => 'required|string|max:255',
            'success_message' => 'required|string',
            'email_notification' => 'nullable|email',
            'is_active' => 'boolean',
        ]);

        $form->update($validated);

        return redirect()->route('admin.forms.index')
            ->with('success', 'Form updated successfully!');
    }

    public function destroy(PageForm $form)
    {
        $form->delete();
        return redirect()->route('admin.forms.index')
            ->with('success', 'Form deleted successfully!');
    }

    // Field Management
    public function fields(PageForm $form)
    {
        $form->load('fields');
        $fieldTypes = PageFormField::getFieldTypes();
        return view('admin.forms.fields', compact('form', 'fieldTypes'));
    }

    public function storeField(Request $request, PageForm $form)
    {
        $validated = $request->validate([
            'label' => 'required|string|max:255',
            'type' => 'required|string',
            'placeholder' => 'nullable|string',
            'is_required' => 'boolean',
            'options' => 'nullable|string',
        ]);

        $validated['name'] = \Str::slug($validated['label']);
        $validated['order'] = $form->fields()->max('order') + 1;
        
        if (!empty($validated['options'])) {
            $validated['options'] = array_map('trim', explode(',', $validated['options']));
        }

        $form->fields()->create($validated);

        return redirect()->route('admin.forms.fields', $form)
            ->with('success', 'Field added successfully!');
    }

    public function destroyField(PageFormField $field)
    {
        $formId = $field->page_form_id;
        $field->delete();
        
        return redirect()->route('admin.forms.fields', $formId)
            ->with('success', 'Field deleted successfully!');
    }
}
