# Table Pagination, Filter, dan Search Implementation

## Fitur yang Ditambahkan

### 1. Pagination
- ✅ **Laravel Pagination**: Menggunakan `paginate()` method
- ✅ **Customizable Per Page**: 15, 25, 50, 100 items per halaman
- ✅ **Pagination Info**: Menampilkan "Menampilkan X sampai Y dari Z dokumen"
- ✅ **Query Preservation**: Parameter search dan filter dipertahankan di pagination links

### 2. Search Functionality
- ✅ **Multi-field Search**: Pencarian di title, document_number, description
- ✅ **User Search**: Pencarian berdasarkan nama pengunggah (admin view)
- ✅ **Real-time**: Form search dengan input text yang responsive
- ✅ **Placeholder Text**: Guidance untuk user tentang apa yang bisa dicari

### 3. Filter System
- ✅ **Category Filter**: Filter berdasarkan menu/kategori dokumen
- ✅ **Status Filter**: Filter berdasarkan status aktif/nonaktif
- ✅ **Dynamic Options**: Filter kategori menampilkan hanya kategori yang memiliki dokumen
- ✅ **Reset Function**: Tombol reset untuk menghapus semua filter

## Implementation Details

### Controller Changes

#### RegulationDocumentController (Admin)
```php
public function index(Request $request)
{
    $menuId = $request->get('menu_id');
    $search = $request->get('search');
    $status = $request->get('status');
    $perPage = $request->get('per_page', 15);
    
    $query = RegulationDocument::with(['menu', 'user']);
    
    // Filter by menu
    if ($menuId && $menu) {
        $menuIds = $menu->getAllDescendantIds();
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

    // Pagination with query preservation
    $documents = $query->latest()->paginate($perPage);
    $documents->appends($request->query());
    
    return view('admin.regulation-documents.index', compact('documents', 'menu', 'allMenus', 'search', 'status', 'perPage'));
}
```

#### DocumentController (Admin)
```php
public function index(Request $request)
{
    $menuId = $request->get('menu_id');
    $search = $request->get('search');
    $status = $request->get('status');
    $perPage = $request->get('per_page', 15);
    
    $query = Document::with('menu');
    
    // Similar implementation dengan search dan filter
    // ...
    
    $documents = $query->latest()->paginate($perPage);
    $documents->appends($request->query());
}
```

#### Anggota RegulationDocumentController
```php
public function index(Request $request)
{
    // Similar implementation tapi hanya untuk dokumen user yang login
    $query = RegulationDocument::with(['menu', 'user'])
        ->where('user_id', auth()->id());
    
    // Search dan filter implementation sama
    // ...
}
```

### View Implementation

#### Search and Filter Form
```php
<div class="bg-white rounded-lg shadow-lg p-6 mb-6">
    <form method="GET" action="{{ route('regulation-documents.index') }}" class="space-y-4">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <!-- Search Input -->
            <div>
                <label for="search" class="block text-sm font-medium text-gray-700 mb-1">Cari Dokumen</label>
                <input type="text" 
                       name="search" 
                       value="{{ $search }}" 
                       placeholder="Cari judul, nomor, atau pengunggah..."
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-red-500 focus:border-red-500">
            </div>

            <!-- Category Filter -->
            <div>
                <label for="menu_id_filter" class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                <select name="menu_id" class="w-full border border-gray-300 rounded-lg px-3 py-2">
                    <option value="">Semua Kategori</option>
                    @foreach($allMenus as $menuOption)
                        <option value="{{ $menuOption->id }}" {{ request('menu_id') == $menuOption->id ? 'selected' : '' }}>
                            {{ $menuOption->title }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Status Filter -->
            <div>
                <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                <select name="status" class="w-full border border-gray-300 rounded-lg px-3 py-2">
                    <option value="">Semua Status</option>
                    <option value="1" {{ $status === '1' ? 'selected' : '' }}>Aktif</option>
                    <option value="0" {{ $status === '0' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>

            <!-- Per Page -->
            <div>
                <label for="per_page" class="block text-sm font-medium text-gray-700 mb-1">Tampilkan</label>
                <select name="per_page" class="w-full border border-gray-300 rounded-lg px-3 py-2">
                    <option value="15" {{ $perPage == 15 ? 'selected' : '' }}>15 per halaman</option>
                    <option value="25" {{ $perPage == 25 ? 'selected' : '' }}>25 per halaman</option>
                    <option value="50" {{ $perPage == 50 ? 'selected' : '' }}>50 per halaman</option>
                    <option value="100" {{ $perPage == 100 ? 'selected' : '' }}>100 per halaman</option>
                </select>
            </div>
        </div>

        <div class="flex justify-between items-center">
            <div class="flex space-x-2">
                <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition font-medium">
                    <i class="fas fa-search mr-2"></i> Cari
                </button>
                <a href="{{ route('regulation-documents.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600 transition font-medium">
                    <i class="fas fa-times mr-2"></i> Reset
                </a>
            </div>
            <div class="text-sm text-gray-600">
                Total: {{ $documents->total() }} dokumen
            </div>
        </div>
    </form>
</div>
```

#### Pagination Display
```php
<div class="px-6 py-4 border-t border-gray-200">
    <div class="flex justify-between items-center">
        <div class="text-sm text-gray-700">
            Menampilkan {{ $documents->firstItem() ?? 0 }} sampai {{ $documents->lastItem() ?? 0 }} dari {{ $documents->total() }} dokumen
        </div>
        {{ $documents->links() }}
    </div>
</div>
```

## Features Summary

### Admin Regulation Documents
- ✅ Search: title, document_number, description, user name
- ✅ Filter: category (all menus with documents), status
- ✅ Pagination: 15/25/50/100 per page
- ✅ Total count display
- ✅ Reset functionality

### Admin Documents  
- ✅ Search: title, document_number, description
- ✅ Filter: category (predefined menu IDs), status
- ✅ Pagination: 15/25/50/100 per page
- ✅ Total count display
- ✅ Reset functionality

### Anggota Documents
- ✅ Search: title, document_number, description (own documents only)
- ✅ Filter: category (only categories with user's documents), status
- ✅ Pagination: 15/25/50/100 per page
- ✅ Total count display
- ✅ Reset functionality

## Technical Benefits

1. **Performance**: Pagination mengurangi load time untuk dataset besar
2. **User Experience**: Search dan filter memudahkan menemukan dokumen
3. **Scalability**: Sistem dapat handle ribuan dokumen dengan baik
4. **Consistency**: Implementasi yang konsisten di semua tabel
5. **Responsive**: Form yang responsive untuk mobile dan desktop
6. **Query Preservation**: Parameter dipertahankan saat navigasi pagination

## Usage Examples

### Search Examples:
- "LHP" → Mencari dokumen dengan judul mengandung "LHP"
- "2024" → Mencari dokumen dengan nomor atau deskripsi mengandung "2024"
- "Robi" → Mencari dokumen yang diupload oleh user bernama "Robi"

### Filter Combinations:
- Category: "SK" + Status: "Aktif" → Hanya SK yang aktif
- Search: "laporan" + Category: "LHP" → Laporan dalam kategori LHP
- Per Page: 50 → Menampilkan 50 dokumen per halaman