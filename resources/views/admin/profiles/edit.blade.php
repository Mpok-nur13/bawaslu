@extends('layouts.admin')

@section('title', 'Edit ' . ($profile->type == 'profile' ? 'Profil Lembaga' : 'Struktur Organisasi'))
@section('page-title', 'Edit ' . ($profile->type == 'profile' ? 'Profil Lembaga' : 'Struktur Organisasi'))
@section('page-subtitle', 'Perbarui informasi data')

@section('content')
    <x-back-button :url="route('profiles.index', ['type' => $profile->type])" text="Kembali ke Daftar" />

    <div class="bg-white rounded-lg shadow-lg p-6">
        <form action="{{ route('profiles.update', $profile) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <input type="hidden" name="type" value="{{ $profile->type }}">

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Left Column - Photo -->
                <div class="lg:col-span-1">
                    <div class="sticky top-6">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Foto Profil
                        </label>
                        <div class="text-center">
                            <div class="mb-4">
                                <img id="photoPreview" 
                                     src="{{ $profile->photo_url }}" 
                                     alt="{{ $profile->name }}" 
                                     class="w-48 h-48 mx-auto rounded-full object-cover border-4 border-gray-200">
                            </div>
                            <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 hover:border-red-500 transition cursor-pointer" 
                                 id="uploadArea">
                                <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                    <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                <p class="mt-2 text-sm font-medium text-gray-700">Klik untuk ganti foto</p>
                                <p class="mt-1 text-xs text-gray-500">JPG, PNG, WebP (Max: 5MB)</p>
                                <input type="file" name="photo" id="photo" 
                                    class="hidden @error('photo') border-red-500 @enderror" 
                                    accept="image/*">
                            </div>
                            @error('photo')
                                <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                            @enderror
                            <p class="text-xs text-gray-500 mt-2">Kosongkan jika tidak ingin mengubah foto</p>
                        </div>
                    </div>
                </div>

                <!-- Right Column - Form Fields -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Nama Lengkap -->
                    <div>
                        <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                            Nama Lengkap <span class="text-red-600">*</span>
                        </label>
                        <input type="text" name="name" id="name" 
                            value="{{ old('name', $profile->name) }}"
                            required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-600 @error('name') border-red-500 @enderror"
                            placeholder="Masukkan nama lengkap">
                        @error('name')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Jabatan & NIP -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="position" class="block text-sm font-semibold text-gray-700 mb-2">
                                Jabatan
                            </label>
                            <input type="text" name="position" id="position" 
                                value="{{ old('position', $profile->position) }}"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-600 @error('position') border-red-500 @enderror"
                                placeholder="Contoh: Ketua, Sekretaris">
                            @error('position')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="nip" class="block text-sm font-semibold text-gray-700 mb-2">
                                NIP
                            </label>
                            <input type="text" name="nip" id="nip" 
                                value="{{ old('nip', $profile->nip) }}"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-600 @error('nip') border-red-500 @enderror"
                                placeholder="Nomor Induk Pegawai">
                            @error('nip')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Pendidikan -->
                    <div>
                        <label for="education" class="block text-sm font-semibold text-gray-700 mb-2">
                            Pendidikan
                        </label>
                        <input type="text" name="education" id="education" 
                            value="{{ old('education', $profile->education) }}"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-600 @error('education') border-red-500 @enderror"
                            placeholder="Contoh: S1 Hukum, S2 Administrasi Publik">
                        @error('education')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Nomor HP & Email -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="phone" class="block text-sm font-semibold text-gray-700 mb-2">
                                Nomor HP
                            </label>
                            <input type="text" name="phone" id="phone" 
                                value="{{ old('phone', $profile->phone) }}"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-600 @error('phone') border-red-500 @enderror"
                                placeholder="08123456789">
                            @error('phone')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                                Email
                            </label>
                            <input type="email" name="email" id="email" 
                                value="{{ old('email', $profile->email) }}"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-600 @error('email') border-red-500 @enderror"
                                placeholder="email@example.com">
                            @error('email')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Alamat -->
                    <div>
                        <label for="address" class="block text-sm font-semibold text-gray-700 mb-2">
                            Alamat
                        </label>
                        <textarea name="address" id="address" rows="3" 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-600 @error('address') border-red-500 @enderror"
                            placeholder="Masukkan alamat lengkap">{{ old('address', $profile->address) }}</textarea>
                        @error('address')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Deskripsi -->
                    <div>
                        <label for="description" class="block text-sm font-semibold text-gray-700 mb-2">
                            Deskripsi / Biografi
                        </label>
                        <textarea name="description" id="description" rows="5" 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-600 @error('description') border-red-500 @enderror"
                            placeholder="Masukkan deskripsi atau biografi singkat (opsional)">{{ old('description', $profile->description) }}</textarea>
                        @error('description')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Order & Status -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="order" class="block text-sm font-semibold text-gray-700 mb-2">
                                Urutan Tampilan
                            </label>
                            <input type="number" name="order" id="order" 
                                value="{{ old('order', $profile->order) }}"
                                min="0"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-600 @error('order') border-red-500 @enderror"
                                placeholder="0">
                            <p class="text-sm text-gray-500 mt-1">Semakin kecil angka, semakin atas posisinya</p>
                            @error('order')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Status
                            </label>
                            <label class="flex items-center mt-2">
                                <input type="checkbox" name="is_active" value="1"
                                    {{ old('is_active', $profile->is_active) ? 'checked' : '' }}
                                    class="w-4 h-4 text-red-600 border-gray-300 rounded focus:ring-red-600">
                                <span class="ml-2 text-sm text-gray-700">Aktif (tampilkan di website)</span>
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Buttons -->
            <div class="flex items-center space-x-4 pt-6 mt-6 border-t">
                <button type="submit" 
                    class="bg-red-600 text-white px-6 py-3 rounded-lg hover:bg-red-700 transition font-medium">
                    Update Data
                </button>
                <a href="{{ route('profiles.index', ['type' => $profile->type]) }}" 
                    class="bg-gray-300 text-gray-800 px-6 py-3 rounded-lg hover:bg-gray-400 transition font-medium">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script>
    const uploadArea = document.getElementById('uploadArea');
    const photoInput = document.getElementById('photo');
    const photoPreview = document.getElementById('photoPreview');

    uploadArea.addEventListener('click', function() {
        photoInput.click();
    });

    photoInput.addEventListener('change', function() {
        if (this.files && this.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                photoPreview.src = e.target.result;
            };
            reader.readAsDataURL(this.files[0]);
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
            photoInput.files = files;
            const event = new Event('change');
            photoInput.dispatchEvent(event);
        }
    });
</script>
@endpush
