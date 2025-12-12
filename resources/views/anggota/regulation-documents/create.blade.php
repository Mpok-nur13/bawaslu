@extends('layouts.anggota')

@section('content')
<div class="container mx-auto px-6 py-8 max-w-3xl">
    <div class="mb-6">
        <h1 class="text-3xl font-bold">Add New Document</h1>
        <p class="text-gray-600">Upload and manage regulation documents</p>
    </div>

    <div class="bg-white shadow-md rounded-lg p-6">
        <form action="{{ route('anggota.regulation-documents.store') }}" method="POST" enctype="multipart/form-data">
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
                <input type="file" name="files[]" id="files" class="w-full border rounded px-4 py-2 @error('files') border-red-500 @enderror @error('files.*') border-red-500 @enderror" accept=".pdf" multiple required>
                <p class="text-sm text-gray-500 mt-1">Max file size: 10MB per file. Format: PDF. <strong>Bisa pilih lebih dari 1 file sekaligus.</strong></p>
                @error('files')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
                @error('files.*')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
                
                <!-- Preview selected files -->
                <div id="fileList" class="mt-3"></div>
            </div>
            
            <script>
            document.getElementById('files').addEventListener('change', function(e) {
                const fileList = document.getElementById('fileList');
                fileList.innerHTML = '';
                
                if (this.files.length > 0) {
                    const container = document.createElement('div');
                    container.className = 'border rounded p-3 bg-gray-50';
                    
                    const title = document.createElement('div');
                    title.className = 'font-medium mb-2 text-gray-700';
                    title.innerHTML = `<i class="fas fa-file-pdf text-red-500"></i> ${this.files.length} file dipilih:`;
                    container.appendChild(title);
                    
                    const ul = document.createElement('ul');
                    ul.className = 'space-y-1';
                    
                    Array.from(this.files).forEach((file, index) => {
                        const li = document.createElement('li');
                        li.className = 'flex justify-between items-center text-sm py-1 px-2 hover:bg-gray-100 rounded';
                        
                        const fileSize = (file.size / 1024 / 1024).toFixed(2);
                        const sizeClass = fileSize > 10 ? 'text-red-600 font-bold' : 'text-gray-600';
                        
                        li.innerHTML = `
                            <span class="flex-1 truncate">
                                <i class="fas fa-file-pdf text-red-400 mr-1"></i> 
                                ${file.name}
                            </span>
                            <span class="ml-2 ${sizeClass}">${fileSize} MB</span>
                        `;
                        
                        ul.appendChild(li);
                    });
                    
                    container.appendChild(ul);
                    fileList.appendChild(container);
                }
            });
            </script>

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
                <a href="{{ route('anggota.dashboard') }}" class="bg-gray-300 text-gray-700 px-6 py-2 rounded hover:bg-gray-400">
                    Cancel
                </a>
            </div>
        </form>
    </div>

    <div class="mt-6">
        <x-back-button :url="route('anggota.dashboard')" text="Kembali ke Dashboard" />
    </div>
</div>
@endsection
