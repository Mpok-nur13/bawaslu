@extends('layouts.admin')

@section('title', 'Edit Profil Sekretariat')
@section('page-title', 'Edit Profil Sekretariat')
@section('page-subtitle', 'Perbarui data profil sekretariat')

@section('content')
    <x-back-button :url="route('secretariats.index')" text="Kembali ke Daftar" />

    <div class="bg-white rounded-lg shadow-lg p-8">
        <form action="{{ route('secretariats.update', $secretariat) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- Photo Section - Top Center -->
            <div class="mb-8">
                <label class="block text-sm font-semibold text-gray-700 mb-4 text-center">
                    Foto Profil
                </label>
                <div class="text-center">
                    <div class="mb-6">
                        <img id="photoPreview" 
                             src="{{ $secretariat->photo_url }}" 
                             alt="Preview" 
                             class="w-64 h-64 mx-auto rounded-lg object-cover border-4 border-gray-300 shadow-lg">
                    </div>
                    <div class="max-w-md mx-auto border-2 border-dashed border-gray-300 rounded-lg p-8 hover:border-red-500 transition cursor-pointer" 
                         id="uploadArea">
                        <svg class="mx-auto h-16 w-16 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                            <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <p class="mt-3 text-base font-medium text-gray-700">Klik atau drag & drop untuk ubah foto</p>
                        <p class="mt-2 text-sm text-gray-500">JPG, PNG, WebP (Max: 5MB)</p>
                        <p class="mt-1 text-xs text-gray-400">Kosongkan jika tidak ingin mengubah foto</p>
                        <input type="file" name="photo" id="photo" 
                            class="hidden @error('photo') border-red-500 @enderror" 
                            accept="image/*">
                    </div>
                    @error('photo')
                        <p class="text-red-500 text-sm mt-3">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Form Fields -->
            <div class="max-w-2xl mx-auto space-y-6">
                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                        Email <span class="text-red-600">*</span>
                    </label>
                    <input type="email" name="email" id="email" 
                        value="{{ old('email', $secretariat->email) }}"
                        required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-600 @error('email') border-red-500 @enderror"
                        placeholder="email@example.com">
                    @error('email')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Nomor HP -->
                <div>
                    <label for="phone" class="block text-sm font-semibold text-gray-700 mb-2">
                        Nomor HP <span class="text-red-600">*</span>
                    </label>
                    <input type="text" name="phone" id="phone" 
                        value="{{ old('phone', $secretariat->phone) }}"
                        required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-600 @error('phone') border-red-500 @enderror"
                        placeholder="08123456789">
                    @error('phone')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Alamat -->
                <div>
                    <label for="address" class="block text-sm font-semibold text-gray-700 mb-2">
                        Alamat <span class="text-red-600">*</span>
                    </label>
                    <textarea name="address" id="address" rows="5" 
                        required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-600 @error('address') border-red-500 @enderror"
                        placeholder="Masukkan alamat lengkap">{{ old('address', $secretariat->address) }}</textarea>
                    @error('address')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Hidden fields -->
                <input type="hidden" name="name" value="{{ $secretariat->name }}">
                <input type="hidden" name="is_active" value="1">
                <input type="hidden" name="order" value="{{ $secretariat->order }}">
            </div>

            <!-- Buttons -->
            <div class="max-w-2xl mx-auto flex items-center justify-center space-x-4 pt-8 mt-8 border-t">
                <button type="submit" 
                    class="bg-red-600 text-white px-8 py-3 rounded-lg hover:bg-red-700 transition font-medium text-lg">
                    <i class="fas fa-save mr-2"></i> Update Data
                </button>
                <a href="{{ route('secretariats.index') }}" 
                    class="bg-gray-300 text-gray-800 px-8 py-3 rounded-lg hover:bg-gray-400 transition font-medium text-lg">
                    <i class="fas fa-times mr-2"></i> Batal
                </a>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script>
(function() {
    'use strict';
    
    window.addEventListener('load', function() {
        const uploadArea = document.getElementById('uploadArea');
        const photoInput = document.getElementById('photo');
        const photoPreview = document.getElementById('photoPreview');

        if (!uploadArea || !photoInput || !photoPreview) {
            console.error('Elements not found');
            return;
        }

        // Click on upload area
        uploadArea.onclick = function() {
            photoInput.click();
        };

        // Click on photo preview
        photoPreview.onclick = function() {
            photoInput.click();
        };

        // Add cursor pointer to photo
        photoPreview.style.cursor = 'pointer';

        // File input change
        photoInput.onchange = function() {
            if (this.files && this.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    photoPreview.src = e.target.result;
                };
                reader.readAsDataURL(this.files[0]);
            }
        };

        // Drag and drop
        uploadArea.ondragover = function(e) {
            e.preventDefault();
            this.classList.add('border-red-500', 'bg-red-50');
        };

        uploadArea.ondragleave = function(e) {
            e.preventDefault();
            this.classList.remove('border-red-500', 'bg-red-50');
        };

        uploadArea.ondrop = function(e) {
            e.preventDefault();
            this.classList.remove('border-red-500', 'bg-red-50');
            
            const files = e.dataTransfer.files;
            if (files.length > 0) {
                photoInput.files = files;
                photoInput.onchange();
            }
        };
    });
})();
</script>
@endpush
