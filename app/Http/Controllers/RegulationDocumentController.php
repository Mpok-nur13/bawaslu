<?php

namespace App\Http\Controllers;

use App\Models\RegulationDocument;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class RegulationDocumentController extends Controller
{
    public function index(Request $request)
    {
        $menuId = $request->get('menu_id');
        $search = $request->get('search');
        $status = $request->get('status');
        $perPage = $request->get('per_page', 15);
        
        $menu = $menuId ? Menu::with('children')->find($menuId) : null;

        // Admin can see all documents (from all users including anggota)
        $query = RegulationDocument::with(['menu', 'user']);

        // Filter by menu
        if ($menuId && $menu) {
            // Get all descendant menu IDs (including children and grandchildren)
            $menuIds = $menu->getAllDescendantIds();
            
            // Query documents in this menu and all its descendants
            $query->whereIn('menu_id', $menuIds);
        }

        // Search functionality
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('document_number', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhereHas('user', function($userQuery) use ($search) {
                      $userQuery->where('name', 'like', "%{$search}%");
                  });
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

        // Get all menus for filter dropdown
        $allMenus = Menu::whereHas('regulationDocuments')->orderBy('title')->get();

        return view('admin.regulation-documents.index', compact('documents', 'menu', 'allMenus', 'search', 'status', 'perPage'));
    }

    public function create(Request $request)
    {
        $menuId = $request->get('menu_id');
        $menu = $menuId ? Menu::find($menuId) : null;

        // Get sibling menus (same parent) for dropdown
        if ($menu && $menu->parent_id) {
            // Get siblings (menus with same parent)
            $regulationMenus = Menu::where('parent_id', $menu->parent_id)
                ->orderBy('order')
                ->get();
        } else {
            // Fallback: Get submenu dari Regulasi
            $regulationParent = Menu::where('title', 'Regulasi')->first();
            $regulationMenus = $regulationParent 
                ? Menu::where('parent_id', $regulationParent->id)->orderBy('order')->get()
                : collect([]);
        }

        return view('admin.regulation-documents.create', compact('menu', 'menuId', 'regulationMenus'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'menu_id' => 'required|exists:menus,id',
            'title' => 'required|string|max:255',
            'document_number' => 'nullable|string|max:255',
            'document_date' => 'nullable|date',
            'description' => 'nullable|string',
            'file' => 'required|file|mimes:pdf|max:10240',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');
        $validated['user_id'] = auth()->id();

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('regulation-documents', $fileName, 'public');
            
            $validated['file_path'] = $filePath;
            $validated['file_name'] = $file->getClientOriginalName();
            $validated['file_size'] = $file->getSize();
        }

        RegulationDocument::create($validated);

        return redirect()
            ->route('regulation-documents.index', ['menu_id' => $validated['menu_id']])
            ->with('success', 'Document berhasil ditambahkan!');
    }

    public function edit(RegulationDocument $regulationDocument)
    {
        // Get sibling menus (same parent as current document's menu)
        $currentMenu = $regulationDocument->menu;
        
        if ($currentMenu && $currentMenu->parent_id) {
            // Get siblings (menus with same parent)
            $regulationMenus = Menu::where('parent_id', $currentMenu->parent_id)
                ->orderBy('order')
                ->get();
        } else {
            // Fallback: Get submenu dari Regulasi
            $regulationParent = Menu::where('title', 'Regulasi')->first();
            $regulationMenus = $regulationParent 
                ? Menu::where('parent_id', $regulationParent->id)->orderBy('order')->get()
                : collect([]);
        }

        return view('admin.regulation-documents.edit', compact('regulationDocument', 'regulationMenus'));
    }

    public function update(Request $request, RegulationDocument $regulationDocument)
    {
        $validated = $request->validate([
            'menu_id' => 'required|exists:menus,id',
            'title' => 'required|string|max:255',
            'document_number' => 'nullable|string|max:255',
            'document_date' => 'nullable|date',
            'description' => 'nullable|string',
            'file' => 'nullable|file|mimes:pdf|max:10240',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        if ($request->hasFile('file')) {
            // Delete old file
            if ($regulationDocument->file_path) {
                Storage::disk('public')->delete($regulationDocument->file_path);
            }

            $file = $request->file('file');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('regulation-documents', $fileName, 'public');
            
            $validated['file_path'] = $filePath;
            $validated['file_name'] = $file->getClientOriginalName();
            $validated['file_size'] = $file->getSize();
        }

        $regulationDocument->update($validated);

        return redirect()
            ->route('regulation-documents.index', ['menu_id' => $regulationDocument->menu_id])
            ->with('success', 'Document berhasil diupdate!');
    }

    public function destroy(RegulationDocument $regulationDocument)
    {
        $menuId = $regulationDocument->menu_id;

        if ($regulationDocument->file_path) {
            Storage::disk('public')->delete($regulationDocument->file_path);
        }

        $regulationDocument->delete();

        return redirect()
            ->route('regulation-documents.index', ['menu_id' => $menuId])
            ->with('success', 'Document berhasil dihapus!');
    }

    public function download(RegulationDocument $regulationDocument)
    {
        if (!$regulationDocument->file_path || !Storage::disk('public')->exists($regulationDocument->file_path)) {
            abort(404, 'File tidak ditemukan');
        }

        $regulationDocument->incrementDownload();

        return Storage::disk('public')->download(
            $regulationDocument->file_path,
            $regulationDocument->file_name
        );
    }
}
