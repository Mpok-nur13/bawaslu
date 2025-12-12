@extends('layouts.admin')

@section('page-title', 'Manajemen Postingan')
@section('page-subtitle', 'Kelola semua postingan blog')

@section('content')
<div class="container mx-auto">
        <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Manajemen Postingan</h1>
        <a href="{{ route('posts.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
            + Buat Postingan Baru
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="p-6">
            <table class="datatable w-full">
                <thead class="bg-gray-100 border-b">
                    <tr>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Judul</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Penulis</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Status</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Featured</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Tanggal</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700 no-sort">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($posts as $post)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="px-6 py-4 text-sm font-medium text-gray-900">
                            {{ Str::limit($post->title, 30) }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600">
                            {{ $post->author->name ?? 'N/A' }}
                        </td>
                        <td class="px-6 py-4 text-sm">
                            <span class="inline-block px-3 py-1 rounded-full text-sm font-medium 
                                {{ $post->status === 'published' ? 'bg-green-100 text-green-800' : ($post->status === 'draft' ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-800') }}">
                                {{ ucfirst($post->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm">
                            <form action="{{ route('posts.toggleFeatured', $post->id) }}" method="POST" class="inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="text-sm font-medium {{ $post->is_featured ? 'text-yellow-600' : 'text-gray-400' }}">
                                    ★
                                </button>
                            </form>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600">
                            {{ $post->published_at?->format('d/m/Y') ?? '-' }}
                        </td>
                        <td class="px-6 py-4 text-sm space-x-2">
                            <a href="{{ route('posts.edit', $post->id) }}" class="text-blue-600 hover:text-blue-800">Edit</a>
                            <form action="{{ route('posts.destroy', $post->id) }}" method="POST" class="inline delete-form" data-message="Postingan ini akan dihapus permanen!">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                            Tidak ada postingan. <a href="{{ route('posts.create') }}" class="text-blue-600 hover:text-blue-800">Buat postingan baru</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

    <div class="mt-6">
        <x-back-button />
    </div>
@endsection
