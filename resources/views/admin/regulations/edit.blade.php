@extends('layouts.admin')

@section('title', 'Edit Regulasi')
@section('page-title', 'Edit Regulasi')
@section('page-subtitle', 'Perbarui informasi regulasi')

@section('content')
<div class="container-fluid px-4">
    <x-back-button :url="route('regulations.index')" text="Kembali ke Daftar Regulasi" />

    <div class="bg-white rounded-lg shadow-lg p-6">
        <form action="{{ route('regulations.update', $regulation) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="space-y-6">
                <!-- Jenis Regulasi & Nomor -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="type" class="block text-sm font-semibold text-gray-700 mb-2">
                            Jenis Regulasi <span class="text-red-600">*</span>
                        </label>
                        <select name="type" id="type" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-600 @error('type') border-red-500 @enderror">
                            <option value="">-- Pilih Jenis Regulasi --</option>
                            <option value="undang-undang" {{ old('type', $regulation->type) == 'undang-undang' ? 'selected' : '' }}>Undang-Undang</option>
                            <option value="pkpu" {{ old('type', $regulation->type) == 'pkpu' ? 'selected' : '' }}>PKPU</option>
                            <option value="perbawaslu" {{ old('type', $regulation->type) == 'perbawaslu' ? 'selected' : '' }}>PERBAWASLU</option>
                            <option value="kpt" {{ old('type', $regulation->type) == 'kpt' ? 'selected' : '' }}>KPT</option>
                            <option value="putusan-mk" {{ old('type', $regulation->type) == 'putusan-mk' ? 'selected' : '' }}>Putusan MK</option>
                            <option value="peraturan-lain" {{ old('type', $regulation->type) == 'peraturan-lain' ? 'selected' : '' }}>Peraturan Lain</option>
                        </select>
                        @error('type')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="number" class="block text-sm font-semibold text-gray-700 mb-2">
                            Nomor Regulasi
                        </label>
                        <input type="text" name="number" id="number" 
                            value="{{ old('number', $regulation->number) }}"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-600 @error('number') border-red-500 @enderror"
                            placeholder="Contoh: UU No. 7 Tahun 2017">
                        @error('number')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Judul Regulasi -->
                <div>
                    <label for="title" class="block text-sm font-semibold text-gray-700 mb-2">
                        Judul Regulasi <span class="text-red-600">*</span>
                    </label>
                    <input type="text" name="title" id="title" 
                        value="{{ old('title', $regulation->title) }}"
                        required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-600 @error('title') border-red-500 @enderror"
                        placeholder="Masukkan judul lengkap regulasi">
                    @error('title')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Deskripsi -->
                <div>
                    <label for="description" class="block text-sm font-semibold text-gray-700 mb-2">
                        Deskripsi
                    </label>
                    <textarea name="description" id="description" rows="5" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-600 @error('description') border-red-500 @enderror"
                        placeholder="Masukkan deskripsi singkat tentang regulasi ini (opsional)">{{ old('description', $regulation->description) }}</textarea>
                    @error('description')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tanggal Terbit & Diterbitkan Oleh -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="issued_date" class="block text-sm font-semibold text-gray-700 mb-2">
                            Tanggal Terbit
                        </label>
                        <input type="date" name="issued_date" id="issued_date" 
                            value="{{ old('issued_date', $regulation->issued_date?->format('Y-m-d')) }}"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-600 @error('issued_date') border-red-500 @enderror">
                        @error('issued_date')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="issued_by" class="block text-sm font-semibold text-gray-700 mb-2">
                            Diterbitkan Oleh
                        </label>
                        <input type="text" name="issued_by" id="issued_by" 
                            value="{{ old('issued_by', $regulation->issued_by) }}"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-600 @error('issued_by') border-red-500 @enderror"
                            placeholder="Contoh: Presiden RI, Ketua Bawaslu">
                        @error('issued_by')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Current File Info -->
                @if($regulation->file_path)
                    <div class="p-4 bg-blue-50 border border-blue-200 rounded-lg">
                        <p class="text-sm text-blue-800 mb-2 font-semibold">File saat ini:</p>
                        <div class="flex items-center space-x-2">
                            <i class="fas fa-file-pdf text-red-600 text-xl"></i>
                            <span class="text-sm text-gray-700">{{ $regulation->file_name }}</span>
                            <span class="text-xs bg-gray-200 text-gray-700 px-2 py-1 rounded">{{ $regulation->file_size_human }}</span>
                        </div>
                    </div>
                @endif

                <!-- Upload File -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        {{ $regulation->file_path ? 'Ganti File PDF' : 'Upload File PDF' }}
                    </label>
                    <div class="text-center">
                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 hover:border-red-500 transition cursor-pointer" 
                             id="uploadArea">
                            <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            <p class="mt-2 text-sm font-medium text-gray-700">Klik untuk upload file atau drag & drop</p>
                            <p class="mt-1 text-xs text-gray-500">PDF (Max: 10MB) - Kosongkan jika tidak ingin mengubah</p>
                            <input type="file" name="file" id="file" 
                                class="hidden @error('file') border-red-500 @enderror" 
                                accept=".pdf">
                            <div id="fileName" class="mt-3 text-red-600 font-medium"></div>
                        </div>
                        @error('file')
                            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Status -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Status
                    </label>
                    <label class="flex items-center mt-2">
                        <input type="checkbox" name="is_active" value="1"
                            {{ old('is_active', $regulation->is_active) ? 'checked' : '' }}
                            class="w-4 h-4 text-red-600 border-gray-300 rounded focus:ring-red-600">
                        <span class="ml-2 text-sm text-gray-700">Aktif (tampilkan di website)</span>
                    </label>
                </div>
            </div>

            <!-- Buttons -->
            <div class="flex items-center space-x-4 pt-6 mt-6 border-t">
                <button type="submit" 
                    class="bg-red-600 text-white px-6 py-3 rounded-lg hover:bg-red-700 transition font-medium">
                    Update Data
                </button>
                <a href="{{ route('regulations.index') }}" 
                    class="bg-gray-300 text-gray-800 px-6 py-3 rounded-lg hover:bg-gray-400 transition font-medium">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('extra-scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const uploadArea = document.getElementById('uploadArea');
    const fileInput = document.getElementById('file');
    const fileName = document.getElementById('fileName');

    // Click to upload
    uploadArea.addEventListener('click', function() {
        fileInput.click();
    });

    // File selected
    fileInput.addEventListener('change', function() {
        if (this.files && this.files[0]) {
            const file = this.files[0];
            const size = (file.size / 1024 / 1024).toFixed(2);
            fileName.innerHTML = `
                <i class="fas fa-file-pdf text-red-600"></i> 
                ${file.name} 
                <span class="text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded">${size} MB</span>
            `;
        }
    });

    // Drag and drop
    uploadArea.addEventListener('dragover', function(e) {
        e.preventDefault();
        this.classList.add('border-red-500', 'bg-red-50');
    });

    uploadArea.addEventListener('dragleave', function(e) {
        e.preventDefault();
        this.classList.remove('border-red-500', 'bg-red-50');
    });

    uploadArea.addEventListener('drop', function(e) {
        e.preventDefault();
        this.classList.remove('border-red-500', 'bg-red-50');
        
        const files = e.dataTransfer.files;
        if (files.length > 0) {
            fileInput.files = files;
            const event = new Event('change');
            fileInput.dispatchEvent(event);
        }
    });
});
</script>
@endpush
