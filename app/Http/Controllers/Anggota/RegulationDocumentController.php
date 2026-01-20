<?php

namespace App\Http\Controllers\Anggota;

    use App\Http\Controllers\Controller;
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
            
            $menu = $menuId ? Menu::find($menuId) : null;

            // Only show documents created by this anggota
            $query = RegulationDocument::with(['menu', 'user'])
                ->where('user_id', auth()->id());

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

            // Get menus that have documents from this user
            $allMenus = Menu::whereHas('regulationDocuments', function($q) {
                $q->where('user_id', auth()->id());
            })->orderBy('title')->get();

            return view('anggota.regulation-documents.index', compact('documents', 'menu', 'allMenus', 'search', 'status', 'perPage'));
        }
        
        public function create(Request $request)
        {
            $menuId = $request->get('menu_id');
            $menu = $menuId ? Menu::find($menuId) : null;

            // Get parent menu and its children
            if ($menu) {
                // If menu has parent, get siblings (same parent)
                if ($menu->parent_id) {
                    $parentMenu = Menu::find($menu->parent_id);
                    $regulationMenus = $parentMenu ? $parentMenu->children()->orderBy('order')->get() : collect();
                } else {
                    // If no parent, get children of this menu
                    $regulationMenus = $menu->children()->orderBy('order')->get();
                }
            } else {
                // Default: get submenu dari Regulasi
                $regulationMenus = Menu::where('parent_id', function($query) {
                    $query->select('id')
                        ->from('menus')
                        ->where('title', 'Regulasi')
                        ->limit(1);
                })->orderBy('order')->get();
            }

            return view('anggota.regulation-documents.create', compact('menu', 'menuId', 'regulationMenus'));
        }

        public function store(Request $request)
        {
            $validated = $request->validate([
                'menu_id' => 'required|exists:menus,id',
                'title' => 'required|string|max:255',
                'document_number' => 'nullable|string|max:255',
                'document_date' => 'nullable|date',
                'description' => 'nullable|string',
                'files' => 'required|array|min:1',
                'files.*' => 'required|file|mimes:pdf|max:10240',
                'is_active' => 'boolean',
            ]);

            $validated['is_active'] = $request->has('is_active');
            $validated['user_id'] = auth()->id();

            $uploadedCount = 0;

            if ($request->hasFile('files')) {
                foreach ($request->file('files') as $index => $file) {
                    $fileName = time() . '_' . $index . '_' . $file->getClientOriginalName();
                    $filePath = $file->storeAs('regulation-documents', $fileName, 'public');
                    
                    // Create document for each file
                    $documentData = [
                        'menu_id' => $validated['menu_id'],
                        'title' => $validated['title'] . ($index > 0 ? ' (' . ($index + 1) . ')' : ''),
                        'document_number' => $validated['document_number'],
                        'document_date' => $validated['document_date'],
                        'description' => $validated['description'],
                        'file_path' => $filePath,
                        'file_name' => $file->getClientOriginalName(),
                        'file_size' => $file->getSize(),
                        'is_active' => $validated['is_active'],
                        'user_id' => $validated['user_id'],
                    ];

                    RegulationDocument::create($documentData);
                    $uploadedCount++;
                }
            }

            return redirect()
                ->route('anggota.regulation-documents.index', ['menu_id' => $validated['menu_id']])
                ->with('success', "$uploadedCount dokumen berhasil ditambahkan!");
        }

        // Index, Edit, Delete, and Download functions removed - Anggota can only upload documents
    }
