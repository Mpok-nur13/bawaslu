@extends('layouts.admin')

@section('title', 'Profil Sekretariat')
@section('page-title', 'Profil Sekretariat')
@section('page-subtitle', 'Kelola data profil sekretariat')

@section('content')
    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg mb-6">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
        @if ($secretariats->count() > 0)
            <div class="p-6 border-b border-gray-200 flex justify-between items-center">
                <h2 class="text-xl font-bold text-gray-800">Daftar Profil Sekretariat</h2>
                <a href="{{ route('secretariats.create') }}" 
                   class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition font-medium">
                    <i class="fas fa-plus mr-2"></i> Tambah Data
                </a>
            </div>
            
            <!-- Card Layout - Centered -->
            <div class="p-6 flex justify-center">
                <div class="w-full max-w-4xl">
                @foreach ($secretariats as $secretariat)
                <div class="bg-white border-2 border-gray-200 rounded-xl shadow-lg hover:shadow-2xl transition-shadow overflow-hidden mb-8">
                    <!-- Foto - Paling Atas, Extra Besar -->
                    <div class="bg-gradient-to-b from-gray-50 to-white p-12 flex justify-center">
                        <img src="{{ $secretariat->photo_url }}" 
                             alt="Foto Sekretariat" 
                             class="w-[32rem] h-[32rem] rounded-xl object-cover border-4 border-white shadow-2xl">
                    </div>
                    
                    <!-- Content -->
                    <div class="p-8 space-y-6">
                        <!-- Email -->
                        <div class="flex items-start bg-gray-50 p-4 rounded-lg">
                            <i class="fas fa-envelope text-red-500 text-xl mt-1 mr-4 flex-shrink-0"></i>
                            <div class="flex-1">
                                <p class="text-sm text-gray-500 uppercase font-semibold mb-2">Email</p>
                                <p class="text-base text-gray-800 break-words font-medium">{{ $secretariat->email }}</p>
                            </div>
                        </div>
                        
                        <!-- Nomor HP -->
                        <div class="flex items-start bg-gray-50 p-4 rounded-lg">
                            <i class="fas fa-phone text-red-500 text-xl mt-1 mr-4 flex-shrink-0"></i>
                            <div class="flex-1">
                                <p class="text-sm text-gray-500 uppercase font-semibold mb-2">Nomor HP</p>
                                <p class="text-base text-gray-800 font-medium">{{ $secretariat->phone }}</p>
                            </div>
                        </div>
                        
                        <!-- Alamat -->
                        <div class="flex items-start bg-gray-50 p-4 rounded-lg">
                            <i class="fas fa-map-marker-alt text-red-500 text-xl mt-1 mr-4 flex-shrink-0"></i>
                            <div class="flex-1">
                                <p class="text-sm text-gray-500 uppercase font-semibold mb-2">Alamat</p>
                                <p class="text-base text-gray-800 font-medium leading-relaxed">{{ $secretariat->address }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Actions -->
                    <div class="px-8 py-6 bg-gradient-to-r from-gray-50 to-gray-100 border-t-2 border-gray-200 flex justify-center space-x-4">
                        <a href="{{ route('secretariats.edit', $secretariat) }}" 
                           class="flex-1 text-center bg-blue-600 text-white px-6 py-4 rounded-lg hover:bg-blue-700 transition font-semibold text-lg shadow-lg hover:shadow-xl border-2 border-blue-700">
                            <i class="fas fa-edit mr-2"></i> Edit Data
                        </a>
                        <form action="{{ route('secretariats.destroy', $secretariat) }}" 
                              method="POST" 
                              class="flex-1"
                              onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full bg-red-600 text-white px-6 py-4 rounded-lg hover:bg-red-700 transition font-semibold text-lg shadow-lg hover:shadow-xl border-2 border-red-700">
                                <i class="fas fa-trash mr-2"></i> Hapus Data
                            </button>
                        </form>
                    </div>
                </div>
                @endforeach
                </div>
            </div>
            
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $secretariats->links() }}
            </div>
        @else
            <div class="p-12 text-center">
                <i class="fas fa-users text-6xl text-gray-300 mb-4"></i>
                <p class="text-gray-600 text-lg mb-4">Belum ada data</p>
                <p class="text-sm text-gray-500 mb-6">Mulai dengan menambahkan data profil sekretariat pertama.</p>
                <a href="{{ route('secretariats.create') }}" 
                   class="inline-block bg-red-600 text-white px-6 py-3 rounded-lg hover:bg-red-700 transition font-medium">
                    <i class="fas fa-plus mr-2"></i> Tambah Data
                </a>
            </div>
        @endif
    </div>

    <x-back-button />
@endsection


