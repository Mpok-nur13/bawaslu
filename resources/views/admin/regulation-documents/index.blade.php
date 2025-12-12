@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 py-8 max-w-7xl">
        <div class="mb-6">
        <h1 class="text-3xl font-bold">Documents</h1>
        @if($menu)
            <p class="text-gray-600">Category: {{ $menu->title }}</p>
        @endif
    </div>

    <div class="flex justify-end items-center mb-6">
        <a href="{{ route('regulation-documents.create', ['menu_id' => request('menu_id')]) }}" 
           class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            <i class="fas fa-plus mr-2"></i> Add Document
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white shadow-md rounded-lg overflow-hidden">
        <table id="regulationDocumentsTable" class="min-w-full datatable">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">TITLE</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">CATEGORY</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">AUTHOR</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">DOCUMENT NUMBER</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">DATE</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">FILE</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">STATUS</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase no-sort">ACTIONS</th>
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
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-8 w-8 bg-gradient-to-br from-blue-500 to-blue-700 rounded-full flex items-center justify-center text-white font-bold text-xs mr-2">
                                    {{ strtoupper(substr($document->user->name ?? 'U', 0, 1)) }}
                                </div>
                                <div>
                                    <div class="font-medium text-gray-900">{{ $document->user->name ?? 'Unknown' }}</div>
                                    <div class="text-xs text-gray-500">{{ $document->user->role ?? 'user' }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm">
                            {{ $document->document_number ?? '-' }}
                        </td>
                        <td class="px-6 py-4 text-sm">
                            {{ $document->document_date ? $document->document_date->format('d M Y') : '-' }}
                        </td>
                        <td class="px-6 py-4 text-sm">
                            @if($document->file_path)
                                <a href="{{ route('regulation-documents.download', $document) }}" class="text-blue-600 hover:underline">
                                    <i class="fas fa-file-pdf"></i>
                                    {{ $document->file_size_human }}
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
                            <a href="{{ route('regulation-documents.edit', $document) }}" class="text-indigo-600 hover:underline">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <form action="{{ route('regulation-documents.destroy', $document) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure?')">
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
                            No documents yet. <a href="{{ route('regulation-documents.create', ['menu_id' => request('menu_id')]) }}" class="text-blue-600 hover:underline">Add your first document</a>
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
    $('#regulationDocumentsTable thead tr').clone(true).addClass('filters').appendTo('#regulationDocumentsTable thead');
    
    var table = $('#regulationDocumentsTable').DataTable({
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
                // Skip Actions column (now column 7 because we added Author)
                if (colIdx === 7) {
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
                        $(this).attr('title', $(this).val());
                        var regexr = '({search})';
                        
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
