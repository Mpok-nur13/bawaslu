@extends('layouts.admin')

@section('title', 'Tambah Banner')
@section('page-title', 'Tambah Banner Baru')
@section('page-subtitle', 'Buat banner carousel untuk homepage')

@section('content')

    <div class="bg-white rounded-lg shadow-lg p-6">
        <form action="{{ route('banners.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <!-- Title -->
            <div class="mb-6">
                <label for="title" class="block text-sm font-semibold text-gray-700 mb-2">
                    Title <span class="text-red-600">*</span>
                </label>
                <input 
                    type="text" 
                    id="title" 
                    name="title" 
                    value="{{ old('title') }}"
                    required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-600 @error('title') border-red-500 @enderror"
                    placeholder="Judul banner"
                >
                @error('title')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Description -->
            <div class="mb-6">
                <label for="description" class="block text-sm font-semibold text-gray-700 mb-2">
                    Description
                </label>
                <textarea 
                    id="description" 
                    name="description" 
                    rows="3"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-600 @error('description') border-red-500 @enderror"
                    placeholder="Deskripsi banner (opsional)"
                >{{ old('description') }}</textarea>
                @error('description')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Image -->
            <div class="mb-6">
                <label for="image" class="block text-sm font-semibold text-gray-700 mb-2">
                    Image <span class="text-red-600">*</span>
                </label>
                <input 
                    type="file" 
                    id="image" 
                    name="image" 
                    accept="image/*"
                    required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-600 @error('image') border-red-500 @enderror"
                    onchange="previewImage(event)"
                >
                <p class="text-sm text-gray-500 mt-1">Format: JPG, PNG, GIF, WebP. Max: 10MB. Rekomendasi: 1920x1080px untuk kualitas terbaik</p>
                @error('image')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
                
                <!-- Image Preview -->
                <div id="imagePreview" class="mt-4 hidden">
                    <img id="preview" src="" alt="Preview" class="max-w-md rounded-lg shadow-lg">
                </div>
            </div>

            <!-- Button Text & URL -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label for="button_text" class="block text-sm font-semibold text-gray-700 mb-2">
                        Button Text
                    </label>
                    <input 
                        type="text" 
                        id="button_text" 
                        name="button_text" 
                        value="{{ old('button_text') }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-600"
                        placeholder="Contoh: Baca Selengkapnya"
                    >
                </div>

                <div>
                    <label for="button_url" class="block text-sm font-semibold text-gray-700 mb-2">
                        Button URL
                    </label>
                    <input 
                        type="text" 
                        id="button_url" 
                        name="button_url" 
                        value="{{ old('button_url') }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-600"
                        placeholder="/blog atau https://example.com"
                    >
                </div>
            </div>

            <!-- Order & Status -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label for="order" class="block text-sm font-semibold text-gray-700 mb-2">
                        Order
                    </label>
                    <input 
                        type="number" 
                        id="order" 
                        name="order" 
                        value="{{ old('order', 0) }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-600"
                        placeholder="0"
                    >
                    <p class="text-sm text-gray-500 mt-1">Urutan tampilan (0 = pertama)</p>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Status
                    </label>
                    <label class="flex items-center">
                        <input 
                            type="checkbox" 
                            name="is_active" 
                            value="1"
                            {{ old('is_active', true) ? 'checked' : '' }}
                            class="w-4 h-4 text-red-600 border-gray-300 rounded focus:ring-red-600"
                        >
                        <span class="ml-2 text-sm text-gray-700">Active (tampilkan di homepage)</span>
                    </label>
                </div>
            </div>

            <!-- Buttons -->
            <div class="flex items-center space-x-4 pt-6 border-t">
                <button 
                    type="submit" 
                    class="bg-red-600 text-white px-6 py-3 rounded-lg hover:bg-red-700 transition font-medium"
                >
                    Simpan Banner
                </button>
                <a 
                    href="{{ route('banners.index') }}" 
                    class="bg-gray-300 text-gray-800 px-6 py-3 rounded-lg hover:bg-gray-400 transition font-medium"
                >
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection

@push('extra-scripts')
<script>
    function previewImage(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('preview').src = e.target.result;
                document.getElementById('imagePreview').classList.remove('hidden');
            }
            reader.readAsDataURL(file);
        }
    }
</script>
@endpush
