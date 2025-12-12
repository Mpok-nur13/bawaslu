@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8 max-w-3xl">
    <x-back-button :url="route('documents.index', ['menu_id' => $document->menu_id])" text="Kembali ke Daftar Dokumen" />
    
    <div class="mb-6">
        <h1 class="text-3xl font-bold">Edit Document</h1>
        <p class="text-gray-600">Update document information</p>
    </div>

    <div class="bg-white shadow-md rounded-lg p-6">
        <form action="{{ route('documents.update', $document) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">Category *</label>
                <select name="menu_id" class="w-full border rounded px-4 py-2 @error('menu_id') border-red-500 @enderror" required>
                    <option value="">Select Category</option>
                    <option value="66" {{ old('menu_id', $document->menu_id) == 66 ? 'selected' : '' }}>SK</option>
                    <option value="67" {{ old('menu_id', $document->menu_id) == 67 ? 'selected' : '' }}>Laporan</option>
                    <option value="68" {{ old('menu_id', $document->menu_id) == 68 ? 'selected' : '' }}>Berita Acara</option>
                    <option value="69" {{ old('menu_id', $document->menu_id) == 69 ? 'selected' : '' }}>LHP</option>
                    <option value="70" {{ old('menu_id', $document->menu_id) == 70 ? 'selected' : '' }}>AKP</option>
                    <option value="71" {{ old('menu_id', $document->menu_id) == 71 ? 'selected' : '' }}>Imbauan</option>
                    <option value="72" {{ old('menu_id', $document->menu_id) == 72 ? 'selected' : '' }}>Saran Perbaikan</option>
                    <option value="73" {{ old('menu_id', $document->menu_id) == 73 ? 'selected' : '' }}>Rekomendasi</option>
                    <option value="74" {{ old('menu_id', $document->menu_id) == 74 ? 'selected' : '' }}>Surat Menyurat</option>
                    <option value="75" {{ old('menu_id', $document->menu_id) == 75 ? 'selected' : '' }}>Program/Kegiatan</option>
                    <option value="76" {{ old('menu_id', $document->menu_id) == 76 ? 'selected' : '' }}>Publikasi</option>
                    <option value="77" {{ old('menu_id', $document->menu_id) == 77 ? 'selected' : '' }}>Dokumentasi</option>
                </select>
                @error('menu_id')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">Title *</label>
                <input type="text" name="title" value="{{ old('title', $document->title) }}" class="w-full border rounded px-4 py-2 @error('title') border-red-500 @enderror" required>
                @error('title')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">Description</label>
                <textarea name="description" rows="4" class="w-full border rounded px-4 py-2 @error('description') border-red-500 @enderror">{{ old('description', $document->description) }}</textarea>
                @error('description')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Document Number</label>
                    <input type="text" name="document_number" value="{{ old('document_number', $document->document_number) }}" class="w-full border rounded px-4 py-2 @error('document_number') border-red-500 @enderror" placeholder="e.g., 001/SK/2024">
                    @error('document_number')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-gray-700 font-medium mb-2">Document Date</label>
                    <input type="date" name="document_date" value="{{ old('document_date', $document->document_date?->format('Y-m-d')) }}" class="w-full border rounded px-4 py-2 @error('document_date') border-red-500 @enderror">
                    @error('document_date')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            @if($document->file_path)
                <div class="mb-4 p-4 bg-gray-50 rounded">
                    <p class="text-sm text-gray-600 mb-2">Current File:</p>
                    <a href="{{ $document->file_url }}" target="_blank" class="text-blue-600 hover:underline">
                        <i class="fas fa-file-{{ $document->file_type }}"></i>
                        {{ basename($document->file_path) }} ({{ $document->formatted_file_size }})
                    </a>
                </div>
            @endif

            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">
                    {{ $document->file_path ? 'Replace File' : 'Upload File' }}
                </label>
                <input type="file" name="file" class="w-full border rounded px-4 py-2 @error('file') border-red-500 @enderror" accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx">
                <p class="text-sm text-gray-500 mt-1">Max file size: 10MB. Supported formats: PDF, DOC, XLS, PPT</p>
                @error('file')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label class="flex items-center">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $document->is_active) ? 'checked' : '' }} class="mr-2">
                    <span class="text-gray-700">Active (visible to public)</span>
                </label>
            </div>

            <div class="flex gap-4">
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
                    <i class="fas fa-save mr-2"></i> Update Document
                </button>
                <a href="{{ route('documents.index', ['menu_id' => $document->menu_id]) }}" class="bg-gray-300 text-gray-700 px-6 py-2 rounded hover:bg-gray-400">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
