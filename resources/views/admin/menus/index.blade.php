@extends('layouts.admin')

@section('page-title', 'Manajemen Menu')
@section('page-subtitle', 'Kelola menu navigasi website')

@section('content')
<div class="container mx-auto">
        <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Manajemen Menu</h1>
        <a href="{{ route('menus.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
            <i class="fas fa-plus mr-2"></i>Buat Menu Baru
        </a>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="p-6">
            <!-- Info Box -->
            <div class="mb-4 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                <div class="flex items-start">
                    <i class="fas fa-info-circle text-blue-600 mt-1 mr-3"></i>
                    <div class="text-sm text-blue-800">
                        <p class="font-semibold mb-1">Sistem Menu Bertingkat</p>
                        <p>Menu dapat memiliki submenu tak terbatas. Contoh: <strong>Menu Utama > Submenu > Sub-submenu > dst.</strong></p>
                        <p class="mt-1">Indentasi (──) menunjukkan tingkat kedalaman menu.</p>
                    </div>
                </div>
            </div>

            <!-- Filter Buttons -->
            <div class="mb-4 flex flex-wrap gap-2">
                <button onclick="filterMenus('all')" id="btn-all" class="filter-btn active px-4 py-2 rounded-lg font-medium transition">
                    <i class="fas fa-list mr-2"></i>Semua Menu
                </button>
                <button onclick="filterMenus('parent')" id="btn-parent" class="filter-btn px-4 py-2 rounded-lg font-medium transition">
                    <i class="fas fa-layer-group mr-2"></i>Menu Utama Saja
                </button>
                <button onclick="filterMenus('submenu')" id="btn-submenu" class="filter-btn px-4 py-2 rounded-lg font-medium transition">
                    <i class="fas fa-sitemap mr-2"></i>Submenu Saja
                </button>
            </div>

            <!-- DataTable -->
            <div class="overflow-x-auto">
                <table id="menusTable" class="w-full">
                    <thead class="bg-gray-100 border-b">
                        <tr>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Urutan</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Struktur Menu</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Level</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Tipe</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Link</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Status</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700 no-sort">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($menus as $menu)
                        <tr class="border-b hover:bg-gray-50 {{ $menu->depth > 0 ? 'bg-gray-50' : '' }}" data-depth="{{ $menu->depth }}" data-parent-id="{{ $menu->parent_id ?? 'null' }}">
                            <td class="px-6 py-4 text-sm text-gray-600">{{ $menu->order }}</td>
                            <td class="px-6 py-4 text-sm">
                                <div class="flex items-center">
                                    @if($menu->depth > 0)
                                        <span class="text-gray-400 mr-2" style="font-family: monospace;">{{ $menu->indented_title }}</span>
                                    @else
                                        <span class="font-semibold text-gray-900">{{ $menu->title }}</span>
                                    @endif
                                </div>
                                @if($menu->hasChildren())
                                    <div class="mt-1">
                                        <span class="text-xs bg-indigo-100 text-indigo-800 px-2 py-1 rounded">
                                            <i class="fas fa-sitemap"></i> {{ $menu->children->count() }} submenu
                                        </span>
                                    </div>
                                @endif
                                @if($menu->depth > 0 && $menu->parent)
                                    <div class="mt-1 text-xs text-gray-500">
                                        <i class="fas fa-level-up-alt fa-rotate-90"></i> Parent: <strong>{{ $menu->parent->title }}</strong>
                                    </div>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm">
                                @if($menu->depth == 0)
                                    <span class="inline-flex items-center px-2 py-1 rounded text-xs font-medium bg-green-100 text-green-800">
                                        <i class="fas fa-home mr-1"></i> Utama
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-1 rounded text-xs font-medium bg-orange-100 text-orange-800">
                                        <i class="fas fa-level-down-alt mr-1"></i> Level {{ $menu->depth }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm">
                                <span class="inline-flex items-center px-2 py-1 rounded text-xs font-medium {{ $menu->link_type === 'page' ? 'bg-purple-100 text-purple-800' : 'bg-blue-100 text-blue-800' }}">
                                    {{ $menu->link_type === 'page' ? 'Halaman' : 'URL' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                @if($menu->link_type === 'page' && $menu->page)
                                    <span class="text-xs">{{ Str::limit($menu->page->title, 30) }}</span>
                                @else
                                    <span class="text-xs">{{ Str::limit($menu->url ?? '-', 30) }}</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm">
                                <form action="{{ route('menus.toggleStatus', $menu->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $menu->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                        {{ $menu->is_active ? 'Aktif' : 'Tidak Aktif' }}
                                    </button>
                                </form>
                            </td>
                            <td class="px-6 py-4 text-sm">
                                <div class="flex items-center space-x-2">
                                    <a href="{{ route('menus.edit', $menu->id) }}" class="text-blue-600 hover:text-blue-800" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('menus.destroy', $menu->id) }}" method="POST" class="inline delete-form" data-message="{{ $menu->hasChildren() ? 'Menu ini memiliki ' . $menu->children->count() . ' submenu! Semua submenu juga akan terhapus!' : 'Menu ini akan dihapus permanen!' }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Legend -->
    <div class="mt-4 p-4 bg-gray-50 rounded-lg border border-gray-200">
        <h3 class="text-sm font-semibold text-gray-700 mb-2">Keterangan:</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-3 text-sm text-gray-600">
            <div class="flex items-center">
                <span class="inline-flex items-center px-2 py-1 rounded text-xs font-medium bg-green-100 text-green-800 mr-2">
                    <i class="fas fa-home mr-1"></i> Utama
                </span>
                <span>Menu Utama (tanpa parent)</span>
            </div>
            <div class="flex items-center">
                <span class="inline-flex items-center px-2 py-1 rounded text-xs font-medium bg-orange-100 text-orange-800 mr-2">
                    <i class="fas fa-level-down-alt mr-1"></i> Level 1+
                </span>
                <span>Submenu (punya parent)</span>
            </div>
            <div class="flex items-center">
                <span class="font-mono mr-2">──</span>
                <span>Indentasi menunjukkan kedalaman</span>
            </div>
        </div>
    </div>
</div>

@push('styles')
<!-- DataTables CSS from CDN -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css">

<style>
    /* Filter Button Styles */
    .filter-btn {
        background: #f3f4f6;
        color: #4b5563;
        border: 2px solid transparent;
    }
    
    .filter-btn:hover {
        background: #e5e7eb;
        color: #1f2937;
    }
    
    .filter-btn.active {
        background: #3b82f6;
        color: white;
        border-color: #2563eb;
    }
    
    /* DataTable Wrapper Spacing */
    .dataTables_wrapper {
        padding-top: 1rem;
    }
    
    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dataTables_filter {
        padding: 0.75rem 0;
    }
    
    .dataTables_wrapper .dataTables_length {
        float: left;
    }
    
    .dataTables_wrapper .dataTables_filter {
        float: right;
    }
    
    .dataTables_wrapper .dataTables_length select {
        padding: 0.5rem 2rem 0.5rem 0.75rem;
        border-radius: 0.375rem;
        border: 1px solid #d1d5db;
        margin: 0 0.5rem;
        background-color: white;
    }
    
    .dataTables_wrapper .dataTables_filter input {
        padding: 0.5rem 0.75rem;
        border-radius: 0.375rem;
        border: 1px solid #d1d5db;
        margin-left: 0.5rem;
    }
    
    /* Table Header Spacing */
    #menusTable thead th {
        padding: 1rem 1.5rem !important;
        background-color: #f9fafb;
        border-bottom: 2px solid #e5e7eb;
        font-weight: 600;
        color: #374151;
        white-space: nowrap;
    }
    
    /* Table Body Spacing */
    #menusTable tbody td {
        padding: 1rem 1.5rem !important;
        vertical-align: middle;
        border-bottom: 1px solid #e5e7eb;
    }
    
    #menusTable tbody tr:hover {
        background-color: #f9fafb;
    }
    
    /* DataTable Info & Pagination */
    .dataTables_wrapper .dataTables_info {
        padding: 1.5rem 0 0.5rem 0;
        color: #6b7280;
        font-size: 0.875rem;
    }
    
    .dataTables_wrapper .dataTables_paginate {
        padding: 1.5rem 0 0.5rem 0;
        float: right;
    }
    
    .dataTables_wrapper .dataTables_paginate .paginate_button {
        padding: 0.5rem 0.75rem;
        margin: 0 0.125rem;
        border-radius: 0.375rem;
        border: 1px solid #d1d5db;
        background: white;
        color: #4b5563;
        cursor: pointer;
    }
    
    .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
        background: #f3f4f6;
        border-color: #9ca3af;
        color: #1f2937;
    }
    
    .dataTables_wrapper .dataTables_paginate .paginate_button.current {
        background: #3b82f6;
        color: white;
        border-color: #2563eb;
    }
    
    .dataTables_wrapper .dataTables_paginate .paginate_button.disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }
    
    /* Clear floats */
    .dataTables_wrapper::after {
        content: "";
        display: table;
        clear: both;
    }
    
    /* Sorting Icons Spacing */
    #menusTable thead th.sorting,
    #menusTable thead th.sorting_asc,
    #menusTable thead th.sorting_desc {
        padding-right: 2rem !important;
    }
</style>
@endpush

@push('scripts')
<!-- DataTables JS from CDN -->
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>

<script>
    console.log('📄 Menu filter script loaded');
    
    let table;
    
    // Use jQuery ready (since jQuery is already loaded from admin layout)
    $(document).ready(function() {
        console.log('🔄 Document ready, initializing DataTable...');
        
        // Check if jQuery is available
        if (typeof jQuery === 'undefined') {
            console.error('❌ jQuery not loaded!');
            alert('Error: jQuery tidak ter-load. Refresh halaman.');
            return;
        }
        console.log('✅ jQuery loaded:', jQuery.fn.jquery);
        
        // Check if DataTable is available
        if (typeof $.fn.DataTable === 'undefined') {
            console.error('❌ DataTables library not loaded!');
            alert('Error: DataTables tidak ter-load. Refresh halaman.');
            return;
        }
        console.log('✅ DataTables loaded');
        
        // Initialize DataTable
        try {
            table = $('#menusTable').DataTable({
                responsive: true,
                pageLength: 25,
                lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, "Semua"]],
                order: [[0, 'asc']], // Sort by order column
                language: {
                    search: "Cari:",
                    lengthMenu: "Tampilkan _MENU_ data",
                    info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ menu",
                    infoEmpty: "Menampilkan 0 sampai 0 dari 0 menu",
                    infoFiltered: "(difilter dari _MAX_ total menu)",
                    paginate: {
                        first: "Pertama",
                        last: "Terakhir",
                        next: "Selanjutnya",
                        previous: "Sebelumnya"
                    },
                    zeroRecords: "Tidak ada menu yang ditemukan",
                    emptyTable: "Tidak ada data menu tersedia"
                },
                columnDefs: [
                    {
                        targets: 'no-sort',
                        orderable: false
                    }
                ]
            });
            
            console.log('✅ DataTable initialized successfully');
            
            // Make table globally available
            window.menusDataTable = table;
            
        } catch (error) {
            console.error('❌ Error initializing DataTable:', error);
            alert('Error: Gagal menginisialisasi DataTable. ' + error.message);
        }
    });
    
    // Filter function - Make it globally available
    window.filterMenus = function(type) {
        console.log('🔍 Filter clicked:', type);
        
        // Get table reference
        const table = window.menusDataTable;
        
        // Check if table is initialized
        if (!table) {
            console.error('❌ DataTable not initialized yet!');
            alert('DataTable belum siap. Tunggu sebentar dan coba lagi.');
            return;
        }
        
        // Update button states
        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.classList.remove('active');
        });
        
        const activeBtn = document.getElementById('btn-' + type);
        if (activeBtn) {
            activeBtn.classList.add('active');
        }
        
        // Apply filter
        try {
            if (type === 'all') {
                // Show all - clear search
                console.log('📋 Showing all menus');
                table.column(2).search('').draw();
            } else if (type === 'parent') {
                // Show only parent menus (Level 0)
                console.log('📚 Showing parent menus only');
                table.column(2).search('Utama', true, false).draw();
            } else if (type === 'submenu') {
                // Show only submenus (Level 1+)
                console.log('🗂️ Showing submenus only');
                table.column(2).search('Level', true, false).draw();
            }
            
            console.log('✅ Filter applied successfully');
        } catch (error) {
            console.error('❌ Error applying filter:', error);
            alert('Error: Gagal menerapkan filter. ' + error.message);
        }
    };
</script>
@endpush

    <div class="mt-6">
        <x-back-button />
    </div>
@endsection
