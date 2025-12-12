@extends('layouts.admin')

@section('title', $type == 'profile' ? 'Profil Lembaga' : 'Struktur Organisasi')
@section('page-title', $type == 'profile' ? 'Profil Lembaga' : 'Struktur Organisasi')
@section('page-subtitle', 'Kelola data ' . ($type == 'profile' ? 'profil pejabat' : 'struktur organisasi'))

@section('content')
        @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg mb-6">
            {{ session('success') }}
        </div>
    @endif

    <!-- Filter Tabs -->
    <div class="bg-white rounded-lg shadow-lg p-4 mb-6">
        <div class="flex justify-between items-center">
            <div class="flex space-x-2">
                <a href="{{ route('profiles.index', ['type' => 'profile']) }}" 
                   class="px-4 py-2 rounded-lg font-medium {{ $type == 'profile' ? 'bg-red-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                    Profil Lembaga
                </a>
                <a href="{{ route('profiles.index', ['type' => 'structure']) }}" 
                   class="px-4 py-2 rounded-lg font-medium {{ $type == 'structure' ? 'bg-red-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                    Struktur Organisasi
                </a>
            </div>
            <a href="{{ route('profiles.create', ['type' => $type]) }}" 
               class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition font-medium">
                <i class="fas fa-plus mr-2"></i> Tambah {{ $type == 'profile' ? 'Profil' : 'Struktur' }}
            </a>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
        @if ($profiles->count() > 0)
            <div class="p-6">
                <table class="datatable min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider no-sort">Foto</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jabatan</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kontak</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Urutan</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider no-sort">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach ($profiles as $profile)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <img src="{{ $profile->photo_url }}" 
                                     alt="{{ $profile->name }}" 
                                     class="h-12 w-12 rounded-full object-cover">
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm font-medium text-gray-900">{{ $profile->name }}</div>
                                @if($profile->nip)
                                    <div class="text-xs text-gray-500">NIP: {{ $profile->nip }}</div>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-900">{{ $profile->position ?? '-' }}</div>
                                @if($profile->education)
                                    <div class="text-xs text-gray-500">{{ $profile->education }}</div>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                @if($profile->phone)
                                    <div class="text-sm text-gray-900">📱 {{ $profile->phone }}</div>
                                @endif
                                @if($profile->email)
                                    <div class="text-xs text-gray-500">✉️ {{ $profile->email }}</div>
                                @endif
                                @if(!$profile->phone && !$profile->email)
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">
                                    {{ $profile->order }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-3 py-1 text-xs font-semibold rounded-full {{ $profile->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $profile->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                <a href="{{ route('profiles.edit', $profile) }}" class="text-blue-600 hover:text-blue-900">Edit</a>
                                <form action="{{ route('profiles.destroy', $profile) }}" method="POST" class="inline delete-form" data-message="Data ini akan dihapus permanen!">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900">Delete</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="px-6 py-4 border-t">
                {{ $profiles->links() }}
            </div>
        @else
            <div class="text-center py-12">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                </svg>
                <h3 class="mt-2 text-sm font-medium text-gray-900">Belum ada data</h3>
                <p class="mt-1 text-sm text-gray-500">Mulai dengan menambahkan {{ $type == 'profile' ? 'profil' : 'struktur organisasi' }} pertama.</p>
                <div class="mt-6">
                    <a href="{{ route('profiles.create', ['type' => $type]) }}" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-red-600 hover:bg-red-700">
                        + Tambah Data
                    </a>
                </div>
            </div>
        @endif
    </div>

    <div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
        <h3 class="text-sm font-semibold text-blue-800 mb-2">💡 Tips:</h3>
        <ul class="text-sm text-blue-700 space-y-1">
            <li>• Upload foto dengan resolusi minimal 400x400px untuk hasil terbaik</li>
            <li>• Order menentukan urutan tampilan (0 = pertama)</li>
            <li>• Hanya data dengan status "Aktif" yang akan ditampilkan di website</li>
            <li>• Maksimal ukuran foto: 5MB (support JPG, PNG, WebP)</li>
        </ul>
    </div>

    <div class="mt-6">
        <x-back-button />
    </div>
@endsection
