@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 py-8 max-w-3xl">
    <div class="mb-6">
        <h1 class="text-3xl font-bold">Add New Document</h1>
        <p class="text-gray-600">Upload and manage regulation documents</p>
    </div>

    <div class="bg-white shadow-md rounded-lg p-6">
        <form action="{{ route('regulation-documents.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">Category *</label>
                <select name="menu_id" class="w-full border rounded px-4 py-2 @error('menu_id') border-red-500 @enderror" required>
                    <option value="">Select Category</option>
                    @foreach($regulationMenus as $regMenu)
                        <option value="{{ $regMenu->id }}" {{ old('menu_id', $menuId) == $regMenu->id ? 'selected' : '' }}>
                            {{ $regMenu->title }}
                        </option>
                    @endforeach
                </select>
                @error('menu_id')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">Title *</label>
                <input type="text" name="title" value="{{ old('title') }}" class="w-full border rounded px-4 py-2 @error('title') border-red-500 @enderror" required>
                @error('title')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">Description</label>
                <textarea name="description" rows="4" class="w-full border rounded px-4 py-2 @error('description') border-red-500 @enderror">{{ old('description') }}</textarea>
                @error('description')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Document Number</label>
                    <input type="text" name="document_number" value="{{ old('document_number') }}" class="w-full border rounded px-4 py-2 @error('document_number') border-red-500 @enderror" placeholder="e.g., 01/SK/2019">
                    @error('document_number')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-gray-700 font-medium mb-2">Document Date</label>
                    <input type="date" name="document_date" value="{{ old('document_date') }}" class="w-full border rounded px-4 py-2 @error('document_date') border-red-500 @enderror">
                    @error('document_date')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">Upload File *</label>
                <input type="file" name="file" class="w-full border rounded px-4 py-2 @error('file') border-red-500 @enderror" accept=".pdf" required>
                <p class="text-sm text-gray-500 mt-1">Max file size: 10MB. Supported format: PDF</p>
                @error('file')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label class="flex items-center">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} class="mr-2">
                    <span class="text-gray-700">Active (visible to public)</span>
                </label>
            </div>

            <div class="flex gap-4">
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
                    <i class="fas fa-save mr-2"></i> Save Document
                </button>
                <a href="{{ route('regulation-documents.index', ['menu_id' => $menuId]) }}" class="bg-gray-300 text-gray-700 px-6 py-2 rounded hover:bg-gray-400">
                    Cancel
                </a>
            </div>
        </form>
    </div>

    <div class="mt-6">
        <x-back-button :url="route('regulation-documents.index', ['menu_id' => $menuId])" text="Kembali ke Daftar Dokumen" />
    </div>
</div>
@endsection
