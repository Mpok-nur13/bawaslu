@extends('layouts.anggota')

@section('content')
<div class="container mx-auto px-6 py-8 max-w-7xl">
    <div class="mb-6">
        <h1 class="text-3xl font-bold">Dokumen Saya</h1>
        @if($menu)
            <p class="text-gray-600">Kategori: {{ $menu->title }}</p>
        @endif
    </div>

    <div class="flex justify-end items-center mb-6">
        <a href="{{ route('anggota.regulation-documents.create', ['menu_id' => request('menu_id')]) }}" 
           class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            <i class="fas fa-plus mr-2"></i> Tambah Dokumen
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white shadow-md rounded-lg overflow-hidden">
        <table class="min-w-full">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">NO</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">NAMA</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">TANGGAL UPLOAD</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">NOMOR DOKUMEN</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($documents as $index => $document)
                    <tr>
                        <td class="px-6 py-4 text-sm">
                            {{ $index + 1 }}
                        </td>
                        <td class="px-6 py-4">
                            <div class="font-medium">{{ $document->title }}</div>
                        </td>
                        <td class="px-6 py-4 text-sm">
                            {{ $document->created_at->format('d M Y H:i') }}
                        </td>
                        <td class="px-6 py-4 text-sm">
                            {{ $document->document_number ?? '-' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-4 text-center text-gray-500">
                            Belum ada dokumen. <a href="{{ route('anggota.regulation-documents.create', ['menu_id' => request('menu_id')]) }}" class="text-blue-600 hover:underline">Tambah dokumen pertama</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        <x-back-button />
    </div>
</div>
@endsection
