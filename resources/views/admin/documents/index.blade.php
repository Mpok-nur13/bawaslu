@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-3xl font-bold">Documents</h1>
            @if($menu)
                <p class="text-gray-600">Category: {{ $menu->title }}</p>
            @endif
        </div>
        <a href="{{ route('documents.create', ['menu_id' => request('menu_id')]) }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            <i class="fas fa-plus mr-2"></i> Add Document
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <!-- Filter by Category -->
    <div class="bg-white p-4 rounded-lg shadow mb-4">
        <form method="GET" action="{{ route('documents.index') }}" class="flex gap-4">
            <select name="menu_id" class="border rounded px-4 py-2 flex-1">
                <option value="">All Categories</option>
                <option value="66" {{ request('menu_id') == 66 ? 'selected' : '' }}>SK</option>
                <option value="67" {{ request('menu_id') == 67 ? 'selected' : '' }}>Laporan</option>
                <option value="68" {{ request('menu_id') == 68 ? 'selected' : '' }}>Berita Acara</option>
                <option value="69" {{ request('menu_id') == 69 ? 'selected' : '' }}>LHP</option>
                <option value="70" {{ request('menu_id') == 70 ? 'selected' : '' }}>AKP</option>
                <option value="71" {{ request('menu_id') == 71 ? 'selected' : '' }}>Imbauan</option>
                <option value="72" {{ request('menu_id') == 72 ? 'selected' : '' }}>Saran Perbaikan</option>
                <option value="73" {{ request('menu_id') == 73 ? 'selected' : '' }}>Rekomendasi</option>
                <option value="74" {{ request('menu_id') == 74 ? 'selected' : '' }}>Surat Menyurat</option>
                <option value="75" {{ request('menu_id') == 75 ? 'selected' : '' }}>Program/Kegiatan</option>
                <option value="76" {{ request('menu_id') == 76 ? 'selected' : '' }}>Publikasi</option>
                <option value="77" {{ request('menu_id') == 77 ? 'selected' : '' }}>Dokumentasi</option>
            </select>
            <button type="submit" class="bg-gray-600 text-white px-6 py-2 rounded hover:bg-gray-700">
                Filter
            </button>
        </form>
    </div>

    <div class="bg-white shadow-md rounded-lg overflow-hidden">
        <table id="documentsTable" class="min-w-full datatable">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Title</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Category</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Document Number</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">File</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase no-sort">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($documents as $document)
                    <tr>
                        <td class="px-6 py-4">
                            <div class="font-medium">{{ $document->title }}</div>
                            @if($document->description)
                                <div class="text-sm text-gray-500">{{ Str::limit($document->description, 50) }}</div>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-sm">
                            {{ $document->menu->title }}
                        </td>
                        <td class="px-6 py-4 text-sm">
                            {{ $document->document_number ?? '-' }}
                        </td>
                        <td class="px-6 py-4 text-sm">
                            {{ $document->document_date ? $document->document_date->format('d M Y') : '-' }}
                        </td>
                        <td class="px-6 py-4 text-sm">
                            @if($document->file_path)
                                <a href="{{ $document->file_url }}" target="_blank" class="text-blue-600 hover:underline">
                                    <i class="fas fa-file-{{ $document->file_type }}"></i>
                                    {{ $document->formatted_file_size }}
                                </a>
                            @else
                                <span class="text-gray-400">No file</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 text-xs rounded {{ $document->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                {{ $document->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm space-x-2">
                            <a href="{{ route('documents.edit', $document) }}" class="text-indigo-600 hover:underline">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <form action="{{ route('documents.destroy', $document) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-4 text-center text-gray-500">
                            No documents yet. <a href="{{ route('documents.create', ['menu_id' => request('menu_id')]) }}" class="text-blue-600 hover:underline">Add your first document</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        <x-back-button />
    </div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css">
<style>
    .dataTables_wrapper .dataTables_filter input {
        border: 1px solid #d1d5db;
        border-radius: 0.375rem;
        padding: 0.5rem 0.75rem;
        margin-left: 0.5rem;
    }
    
    thead input {
        width: 100%;
        padding: 0.25rem 0.5rem;
        border: 1px solid #d1d5db;
        border-radius: 0.25rem;
        font-size: 0.875rem;
    }
    
    thead input:focus {
        outline: none;
        border-color: #3b82f6;
        ring: 2px;
        ring-color: #3b82f6;
    }
</style>
@endpush

@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
<script>
$(document).ready(function() {
    // Setup - add a text input to each header cell
    $('#documentsTable thead tr').clone(true).addClass('filters').appendTo('#documentsTable thead');
    
    var table = $('#documentsTable').DataTable({
        orderCellsTop: true,
        fixedHeader: true,
        responsive: true,
        pageLength: 25,
        lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, "Semua"]],
        language: {
            search: "Cari:",
            lengthMenu: "Tampilkan _MENU_ data",
            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ dokumen",
            infoEmpty: "Menampilkan 0 sampai 0 dari 0 dokumen",
            infoFiltered: "(difilter dari _MAX_ total dokumen)",
            paginate: {
                first: "Pertama",
                last: "Terakhir",
                next: "Selanjutnya",
                previous: "Sebelumnya"
            },
            zeroRecords: "Tidak ada dokumen yang ditemukan",
            emptyTable: "Tidak ada data dokumen tersedia"
        },
        columnDefs: [
            {
                targets: 'no-sort',
                orderable: false
            }
        ],
        initComplete: function () {
            var api = this.api();
            
            // For each column
            api.columns().eq(0).each(function (colIdx) {
                // Skip Actions column
                if (colIdx === 6) {
                    $('.filters th').eq(colIdx).html('');
                    return;
                }
                
                // Set the header cell to contain the input element
                var cell = $('.filters th').eq(colIdx);
                var title = $(cell).text();
                $(cell).html('<input type="text" placeholder="Cari ' + title + '" class="column-search" />');
                
                // On every keypress in this input
                $('input', $('.filters th').eq(colIdx))
                    .off('keyup change')
                    .on('change', function (e) {
                        // Get the search value
                        $(this).attr('title', $(this).val());
                        var regexr = '({search})';
                        var cursorPosition = this.selectionStart;
                        
                        // Search the column for that value
                        api.column(colIdx)
                            .search(
                                this.value != ''
                                    ? regexr.replace('{search}', '(((' + this.value + ')))')
                                    : '',
                                this.value != '',
                                this.value == ''
                            )
                            .draw();
                    })
                    .on('keyup', function (e) {
                        e.stopPropagation();
                        $(this).trigger('change');
                    });
            });
        }
    });
});
</script>
@endpush
