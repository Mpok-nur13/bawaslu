<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    public function index(Request $request)
    {
        $menuId = $request->get('menu_id');
        $search = $request->get('search');
        $status = $request->get('status');
        $perPage = $request->get('per_page', 15);
        
        $menu = $menuId ? Menu::findOrFail($menuId) : null;
        
        // Build query with filters
        $query = Document::with('menu');
        
        // Filter by menu
        if ($menuId) {
            $query->where('menu_id', $menuId);
        }
        
        // Search functionality
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('document_number', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if ($status !== null && $status !== '') {
            $query->where('is_active', $status === '1');
        }
        
        // Get documents with pagination
        $documents = $query->latest()->paginate($perPage);
        
        // Preserve query parameters in pagination links
        $documents->appends($request->query());
        
        // Get document type menus by IDs
        $menus = Menu::whereIn('id', [66, 67, 68, 69, 70, 71, 72, 73, 74, 75, 76, 77])->get();
        
        return view('admin.documents.index', compact('documents', 'menus', 'menu', 'search', 'status', 'perPage'));
    }

    public function create(Request $request)
    {
        $menuId = $request->get('menu_id');
        $menu = $menuId ? Menu::findOrFail($menuId) : null;
        
        // Get document type menus (SK, Laporan, etc)
        $menus = Menu::whereIn('id', [66, 67, 68, 69, 70, 71, 72, 73, 74, 75, 76, 77])->get();
        
        return view('admin.documents.create', compact('menus', 'menu'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'menu_id' => 'required|exists:menus,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'file' => 'nullable|file|max:10240', // 10MB max
            'document_number' => 'nullable|string|max:255',
            'document_date' => 'nullable|date',
            'is_active' => 'boolean',
        ]);

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $path = $file->store('documents', 'public');
            $validated['file_path'] = $path;
            $validated['file_type'] = $file->getClientOriginalExtension();
            $validated['file_size'] = round($file->getSize() / 1024); // Convert to KB
        }

        $validated['order'] = Document::where('menu_id', $validated['menu_id'])->max('order') + 1;

        Document::create($validated);

        return redirect()->route('documents.index', ['menu_id' => $validated['menu_id']])
            ->with('success', 'Document created successfully!');
    }

    public function edit(Document $document)
    {
        $menus = Menu::whereIn('id', [66, 67, 68, 69, 70, 71, 72, 73, 74, 75, 76, 77])->get();
        return view('admin.documents.edit', compact('document', 'menus'));
    }

    public function update(Request $request, Document $document)
    {
        $validated = $request->validate([
            'menu_id' => 'required|exists:menus,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'file' => 'nullable|file|max:10240',
            'document_number' => 'nullable|string|max:255',
            'document_date' => 'nullable|date',
            'is_active' => 'boolean',
        ]);

        if ($request->hasFile('file')) {
            // Delete old file
            if ($document->file_path) {
                Storage::disk('public')->delete($document->file_path);
            }
            
            $file = $request->file('file');
            $path = $file->store('documents', 'public');
            $validated['file_path'] = $path;
            $validated['file_type'] = $file->getClientOriginalExtension();
            $validated['file_size'] = round($file->getSize() / 1024);
        }

        $document->update($validated);

        return redirect()->route('documents.index', ['menu_id' => $document->menu_id])
            ->with('success', 'Document updated successfully!');
    }

    public function destroy(Document $document)
    {
        $menuId = $document->menu_id;
        
        if ($document->file_path) {
            Storage::disk('public')->delete($document->file_path);
        }
        
        $document->delete();

        return redirect()->route('documents.index', ['menu_id' => $menuId])
            ->with('success', 'Document deleted successfully!');
    }

    // Frontend: Show documents by menu
    public function show(Menu $menu)
    {
        $documents = $menu->documents()->active()->get();
        return view('documents.show', compact('menu', 'documents'));
    }
}
