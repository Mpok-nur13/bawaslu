@extends('layouts.admin')

@section('page-title', 'Manajemen Halaman')
@section('page-subtitle', 'Kelola halaman website')

@section('content')
<div class="container mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Manajemen Halaman</h1>
        <a href="{{ route('pages.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
            + Buat Halaman Baru
        </a>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="p-6">
            <table class="datatable w-full">
                <thead class="bg-gray-100 border-b">
                    <tr>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Judul</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Slug</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Status</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Tanggal Dibuat</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700 no-sort">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pages as $page)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $page->title }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $page->slug }}</td>
                        <td class="px-6 py-4 text-sm">
                            <form action="{{ route('pages.toggleStatus', $page->id) }}" method="POST" class="inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $page->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                    {{ $page->is_active ? 'Aktif' : 'Tidak Aktif' }}
                                </button>
                            </form>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $page->created_at->format('d M Y') }}</td>
                        <td class="px-6 py-4 text-sm space-x-2">
                            <a href="{{ route('page.show', $page->slug) }}" target="_blank" class="text-green-600 hover:text-green-800">Lihat</a>
                            <a href="{{ route('pages.edit', $page->id) }}" class="text-blue-600 hover:text-blue-800">Edit</a>
                            <form action="{{ route('pages.destroy', $page->id) }}" method="POST" class="inline delete-form" data-message="Halaman ini akan dihapus permanen!">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-4 text-center text-gray-500">
                            Tidak ada halaman. <a href="{{ route('pages.create') }}" class="text-blue-600 hover:text-blue-800">Buat halaman baru</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
