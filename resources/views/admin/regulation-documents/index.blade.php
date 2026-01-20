@extends('layouts.admin')

@section('title', 'Regulation Documents')
@section('page-title', 'Regulation Documents')
@section('page-subtitle', 'Kelola dokumen regulasi dan peraturan')

@section('content')
    <div class="mb-6">
        <div class="flex justify-between items-center">
            <div>
                @if($menu)
                    <h2 class="text-xl font-semibold text-gray-800">{{ $menu->title }}</h2>
                    <p class="text-gray-600 mt-1">Dokumen dalam kategori ini</p>
                @else
                    <h2 class="text-xl font-semibold text-gray-800">Semua Dokumen</h2>
                    <p class="text-gray-600 mt-1">Kelola semua dokumen regulasi</p>
                @endif
            </div>
            <a href="{{ route('regulation-documents.create', ['menu_id' => request('menu_id')]) }}" 
               class="bg-red-600 text-white px-6 py-3 rounded-lg hover:bg-red-700 transition font-medium">
                <i class="fas fa-plus mr-2"></i> Tambah Dokumen
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg mb-6">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg mb-6">
            {{ session('error') }}
        </div>
    @endif

    <!-- Search and Filter Form -->
    <div class="bg-white rounded-lg shadow-lg p-6 mb-6">
        <form method="GET" action="{{ route('regulation-documents.index') }}" class="space-y-4">
            <!-- Preserve menu_id if exists -->
            @if(request('menu_id'))
                <input type="hidden" name="menu_id" value="{{ request('menu_id') }}">
            @endif
            
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <!-- Search -->
                <div>
                    <label for="search" class="block text-sm font-medium text-gray-700 mb-1">Cari Dokumen</label>
                    <input type="text" 
                           name="search" 
                           id="search"
                           value="{{ $search }}" 
                           placeholder="Cari judul, nomor, atau pengunggah..."
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-red-500 focus:border-red-500">
                </div>

                <!-- Menu Filter -->
                <div>
                    <label for="menu_id_filter" class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                    <select name="menu_id" id="menu_id_filter" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-red-500 focus:border-red-500">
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
                    <select name="status" id="status" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-red-500 focus:border-red-500">
                        <option value="">Semua Status</option>
                        <option value="1" {{ $status === '1' ? 'selected' : '' }}>Aktif</option>
                        <option value="0" {{ $status === '0' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>

                <!-- Per Page -->
                <div>
                    <label for="per_page" class="block text-sm font-medium text-gray-700 mb-1">Tampilkan</label>
                    <select name="per_page" id="per_page" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-red-500 focus:border-red-500">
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

    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
        @if ($documents->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Judul</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pengunggah</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No. Dokumen</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">File</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach ($documents as $document)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ Str::limit($document->title, 40) }}</div>
                                @if($document->description)
                                    <div class="text-sm text-gray-500">{{ Str::limit($document->description, 60) }}</div>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                                    {{ $document->menu->title }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10">
                                        <div class="h-10 w-10 rounded-full bg-gradient-to-br from-red-600 to-red-800 flex items-center justify-center text-white font-bold">
                                            {{ strtoupper(substr($document->user->name ?? 'U', 0, 1)) }}
                                        </div>
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">{{ $document->user->name ?? 'Unknown' }}</div>
                                        <div class="text-sm text-gray-500">{{ ucfirst($document->user->role ?? 'user') }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $document->document_number ?? '-' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <div>{{ $document->document_date ? $document->document_date->format('d M Y') : '-' }}</div>
                                <div class="text-xs">{{ $document->created_at->diffForHumans() }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                @if($document->file_path)
                                    <a href="{{ route('regulation-documents.download', $document) }}" class="text-blue-600 hover:text-blue-900 flex items-center">
                                        <i class="fas fa-file-pdf mr-1"></i>
                                        <span>{{ $document->file_size_human }}</span>
                                    </a>
                                    <div class="text-xs text-gray-500 mt-1">{{ $document->download_count }} downloads</div>
                                @else
                                    <span class="text-gray-400">No file</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $document->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                    {{ $document->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                <a href="{{ route('regulation-documents.edit', $document) }}" class="text-blue-600 hover:text-blue-900">Edit</a>
                                <form action="{{ route('regulation-documents.destroy', $document) }}" method="POST" class="inline delete-form" data-message="Dokumen ini akan dihapus permanen!">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900">Delete</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <div class="px-6 py-4 border-t border-gray-200">
                <div class="flex justify-between items-center">
                    <div class="text-sm text-gray-700">
                        Menampilkan {{ $documents->firstItem() ?? 0 }} sampai {{ $documents->lastItem() ?? 0 }} dari {{ $documents->total() }} dokumen
                    </div>
                    {{ $documents->links() }}
                </div>
            </div>
        @else
            <div class="text-center py-12">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                <h3 class="mt-2 text-sm font-medium text-gray-900">Belum ada dokumen</h3>
                <p class="mt-1 text-sm text-gray-500">Mulai dengan menambahkan dokumen pertama.</p>
                <div class="mt-6">
                    <a href="{{ route('regulation-documents.create', ['menu_id' => request('menu_id')]) }}" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-red-600 hover:bg-red-700">
                        <i class="fas fa-plus mr-2"></i> Tambah Dokumen
                    </a>
                </div>
            </div>
        @endif
    </div>

    <div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
        <h3 class="text-sm font-semibold text-blue-800 mb-2">💡 Tips:</h3>
        <ul class="text-sm text-blue-700 space-y-1">
            <li>• Dokumen dapat diupload oleh anggota dan dikelola oleh admin</li>
            <li>• File yang didukung: PDF, DOC, DOCX (maksimal 10MB)</li>
            <li>• Status aktif menentukan apakah dokumen ditampilkan di frontend</li>
            <li>• Gunakan filter pencarian untuk menemukan dokumen dengan cepat</li>
        </ul>
    </div>

    <div class="mt-6">
        <x-back-button />
    </div>
@endsection


