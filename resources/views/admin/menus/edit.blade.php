@extends('layouts.admin')

@section('page-title', 'Edit Menu')
@section('page-subtitle', 'Perbarui menu navigasi')

@section('content')
<div class="container mx-auto max-w-2xl">
    <div class="bg-white rounded-lg shadow p-6">
        <form action="{{ route('menus.update', $menu->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label for="title" class="block text-sm font-medium text-gray-700 mb-2">Judul Menu <span class="text-red-500">*</span></label>
                <input type="text" id="title" name="title" value="{{ old('title', $menu->title) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                @error('title')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="parent_id" class="block text-sm font-medium text-gray-700 mb-2">Parent Menu (Opsional)</label>
                <select id="parent_id" name="parent_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">-- Menu Utama (Tanpa Parent) --</option>
                    @foreach($parentMenus as $parentMenu)
                        <option value="{{ $parentMenu->id }}" {{ old('parent_id', $menu->parent_id) == $parentMenu->id ? 'selected' : '' }}>
                            {{ $parentMenu->indented_title }}
                        </option>
                    @endforeach
                </select>
                @error('parent_id')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
                <p class="text-sm text-gray-500 mt-1">
                    <i class="fas fa-info-circle"></i> 
                    Pilih parent menu untuk membuat submenu. Bisa bertingkat (Menu > Submenu > Sub-submenu). Kosongkan untuk menu utama.
                </p>
                @if($menu->hasChildren())
                    <div class="mt-2 p-3 bg-yellow-50 border border-yellow-200 rounded">
                        <p class="text-sm text-yellow-800">
                            <i class="fas fa-exclamation-triangle"></i> 
                            <strong>Perhatian:</strong> Menu ini memiliki {{ $menu->children->count() }} submenu. Jika Anda mengubah parent, semua submenu akan ikut berpindah.
                        </p>
                    </div>
                @endif
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Tipe Link <span class="text-red-500">*</span></label>
                <div class="flex gap-4">
                    <label class="flex items-center">
                        <input type="radio" name="link_type" value="url" {{ old('link_type', $menu->link_type) == 'url' ? 'checked' : '' }} class="mr-2" onchange="toggleLinkType()">
                        <span>URL Manual</span>
                    </label>
                    <label class="flex items-center">
                        <input type="radio" name="link_type" value="page" {{ old('link_type', $menu->link_type) == 'page' ? 'checked' : '' }} class="mr-2" onchange="toggleLinkType()">
                        <span>Pilih Halaman</span>
                    </label>
                </div>
                @error('link_type')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div id="url-field" class="mb-4">
                <label for="url" class="block text-sm font-medium text-gray-700 mb-2">URL</label>
                <input type="text" id="url" name="url" value="{{ old('url', $menu->url) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="https://... atau /tentang">
                @error('url')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div id="page-field" class="mb-4" style="display: none;">
                <label for="page_id" class="block text-sm font-medium text-gray-700 mb-2">Pilih Halaman</label>
                <select id="page_id" name="page_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">-- Pilih Halaman --</option>
                    @foreach($pages as $page)
                        <option value="{{ $page->id }}" {{ old('page_id', $menu->page_id) == $page->id ? 'selected' : '' }}>{{ $page->title }}</option>
                    @endforeach
                </select>
                @error('page_id')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="order" class="block text-sm font-medium text-gray-700 mb-2">Urutan</label>
                <input type="number" id="order" name="order" value="{{ old('order', $menu->order) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                @error('order')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label class="flex items-center">
                    <input type="checkbox" id="is_active" name="is_active" value="1" class="rounded" {{ old('is_active', $menu->is_active) ? 'checked' : '' }}>
                    <span class="ml-2 text-sm font-medium text-gray-700">Aktifkan menu ini</span>
                </label>
            </div>

            <div class="flex gap-2">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded">
                    Perbarui Menu
                </button>
                <a href="{{ route('menus.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-6 rounded">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function toggleLinkType() {
    const linkType = document.querySelector('input[name="link_type"]:checked').value;
    const urlField = document.getElementById('url-field');
    const pageField = document.getElementById('page-field');
    
    if (linkType === 'url') {
        urlField.style.display = 'block';
        pageField.style.display = 'none';
        document.getElementById('url').required = true;
        document.getElementById('page_id').required = false;
    } else {
        urlField.style.display = 'none';
        pageField.style.display = 'block';
        document.getElementById('url').required = false;
        document.getElementById('page_id').required = true;
    }
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', toggleLinkType);
</script>
@endpush
@endsection
