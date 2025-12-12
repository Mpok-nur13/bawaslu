@extends('layouts.anggota')

@section('title', 'Dashboard Anggota')
@section('page-title', 'Dashboard Anggota')
@section('page-subtitle', 'Selamat datang, ' . auth()->user()->name)

@section('content')
<div class="container-fluid px-4 py-6">
    <!-- Welcome Banner -->
    <div class="bg-gradient-to-r from-blue-50 via-blue-100 to-blue-200 rounded-2xl shadow-xl p-8 mb-8 border-2 border-blue-300">
        <div class="flex items-center justify-between">
            <div class="flex-1">
                <h1 class="text-3xl font-bold mb-2 text-gray-800">Selamat Datang, {{ auth()->user()->name }}! 👋</h1>
                <p class="text-gray-700 text-lg mb-6">Portal Anggota BAWASLU - Kelola dokumen Anda dengan mudah</p>
                
                <div class="flex gap-4">
                    <a href="/" target="_blank"
                       class="inline-flex items-center bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-700 transition shadow-lg">
                        <i class="fas fa-globe mr-2"></i> Lihat Website
                    </a>
                    <a href="#panduan"
                       class="inline-flex items-center bg-white text-blue-600 border-2 border-blue-600 px-6 py-3 rounded-lg font-semibold hover:bg-blue-50 transition">
                        <i class="fas fa-book mr-2"></i> Panduan Upload
                    </a>
                </div>
            </div>
            
            <div class="hidden lg:block">
                <div class="w-32 h-32 bg-blue-600 rounded-full flex items-center justify-center">
                    <i class="fas fa-user-circle text-7xl text-white"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
        <!-- Total Documents -->
        <div class="bg-white rounded-xl shadow-lg hover:shadow-xl transition-shadow duration-300 overflow-hidden">
            <div class="p-6">
                <div class="flex items-center justify-between mb-4">
                    <div class="bg-blue-100 rounded-lg p-3">
                        <i class="fas fa-file-alt text-blue-600 text-2xl"></i>
                    </div>
                    <span class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Total</span>
                </div>
                <h3 class="text-4xl font-bold text-gray-800 mb-1">{{ $totalDocuments }}</h3>
                <p class="text-gray-600 text-sm font-medium">Dokumen Anda</p>
            </div>
            <div class="bg-blue-50 px-6 py-3">
                <p class="text-xs text-blue-700">Semua dokumen yang telah Anda upload</p>
            </div>
        </div>

        <!-- Active Documents -->
        <div class="bg-white rounded-xl shadow-lg hover:shadow-xl transition-shadow duration-300 overflow-hidden">
            <div class="p-6">
                <div class="flex items-center justify-between mb-4">
                    <div class="bg-green-100 rounded-lg p-3">
                        <i class="fas fa-check-circle text-green-600 text-2xl"></i>
                    </div>
                    <span class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Aktif</span>
                </div>
                <h3 class="text-4xl font-bold text-green-600 mb-1">{{ $activeDocuments }}</h3>
                <p class="text-gray-600 text-sm font-medium">Dokumen Aktif</p>
            </div>
            <div class="bg-green-50 px-6 py-3">
                <p class="text-xs text-green-700">Dokumen yang sedang dipublikasikan</p>
            </div>
        </div>

        <!-- Quick Action Card -->
        <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 overflow-hidden border-2 border-purple-300">
            <div class="p-6">
                <div class="flex items-center justify-between mb-4">
                    <div class="bg-purple-600 rounded-lg p-3">
                        <i class="fas fa-upload text-white text-2xl"></i>
                    </div>
                </div>
                <h3 class="text-2xl font-bold mb-2 text-gray-800">Upload Dokumen</h3>
                <p class="text-gray-700 text-sm mb-4">Klik menu di website untuk upload dokumen baru</p>
                <a href="/" target="_blank"
                   class="inline-flex items-center text-purple-600 font-semibold hover:text-purple-700 transition">
                    Mulai Upload <i class="fas fa-arrow-right ml-2"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Recent Activity -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                <div class="bg-gradient-to-r from-gray-50 to-gray-100 px-6 py-4 border-b border-gray-200">
                    <div class="flex items-center justify-between">
                        <h2 class="text-xl font-bold text-gray-800 flex items-center">
                            <i class="fas fa-history text-blue-600 mr-3"></i>
                            Aktivitas Terbaru
                        </h2>
                        <span class="text-xs text-gray-500 font-medium">Last 7 days</span>
                    </div>
                </div>
                
                <div class="p-8">
                    <div class="text-center py-12">
                        <div class="inline-flex items-center justify-center w-24 h-24 bg-gray-100 rounded-full mb-4">
                            <i class="fas fa-clock text-4xl text-gray-400"></i>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-700 mb-2">Belum Ada Aktivitas</h3>
                        <p class="text-gray-500 mb-6 max-w-md mx-auto">
                            Upload dokumen melalui menu di website untuk melihat aktivitas Anda di sini
                        </p>
                        <a href="/" target="_blank"
                           class="inline-flex items-center text-blue-600 font-semibold hover:text-blue-700 transition">
                            <i class="fas fa-plus-circle mr-2"></i> Upload Dokumen Pertama
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Panduan & Info -->
        <div class="space-y-6">
            <!-- Panduan Upload -->
            <div id="panduan" class="bg-white rounded-xl shadow-lg overflow-hidden">
                <div class="bg-gradient-to-r from-blue-50 to-blue-100 px-6 py-4 border-b border-blue-200">
                    <h3 class="text-lg font-bold text-blue-800 flex items-center">
                        <i class="fas fa-book-open mr-2"></i>
                        Panduan Upload
                    </h3>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        <div class="flex items-start">
                            <div class="flex-shrink-0 w-8 h-8 bg-blue-600 text-white rounded-full flex items-center justify-center font-bold text-sm mr-3">
                                1
                            </div>
                            <div class="flex-1">
                                <p class="text-sm text-gray-700">Klik <strong>"Lihat Website"</strong> di sidebar atau banner atas</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start">
                            <div class="flex-shrink-0 w-8 h-8 bg-blue-600 text-white rounded-full flex items-center justify-center font-bold text-sm mr-3">
                                2
                            </div>
                            <div class="flex-1">
                                <p class="text-sm text-gray-700">Pilih menu yang sesuai (SK, Pemilu, Pilkada, dll)</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start">
                            <div class="flex-shrink-0 w-8 h-8 bg-blue-600 text-white rounded-full flex items-center justify-center font-bold text-sm mr-3">
                                3
                            </div>
                            <div class="flex-1">
                                <p class="text-sm text-gray-700">Anda akan diarahkan ke halaman upload dokumen</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start">
                            <div class="flex-shrink-0 w-8 h-8 bg-blue-600 text-white rounded-full flex items-center justify-center font-bold text-sm mr-3">
                                4
                            </div>
                            <div class="flex-1">
                                <p class="text-sm text-gray-700">Isi form dan upload file PDF (maks. 10MB)</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start">
                            <div class="flex-shrink-0 w-8 h-8 bg-green-600 text-white rounded-full flex items-center justify-center font-bold text-sm mr-3">
                                <i class="fas fa-check"></i>
                            </div>
                            <div class="flex-1">
                                <p class="text-sm text-gray-700">Dokumen langsung masuk ke sistem admin</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Info Card -->
            <div class="bg-gradient-to-br from-amber-50 to-amber-100 rounded-xl shadow-lg border border-amber-200 overflow-hidden">
                <div class="p-6">
                    <div class="flex items-start">
                        <div class="flex-shrink-0">
                            <div class="w-12 h-12 bg-amber-500 rounded-lg flex items-center justify-center">
                                <i class="fas fa-info-circle text-white text-xl"></i>
                            </div>
                        </div>
                        <div class="ml-4 flex-1">
                            <h4 class="text-lg font-bold text-amber-900 mb-2">Informasi Penting</h4>
                            <ul class="space-y-2 text-sm text-amber-800">
                                <li class="flex items-start">
                                    <i class="fas fa-check-circle text-amber-600 mr-2 mt-0.5"></i>
                                    <span>Format file: PDF only</span>
                                </li>
                                <li class="flex items-start">
                                    <i class="fas fa-check-circle text-amber-600 mr-2 mt-0.5"></i>
                                    <span>Ukuran maksimal: 10MB</span>
                                </li>
                                <li class="flex items-start">
                                    <i class="fas fa-check-circle text-amber-600 mr-2 mt-0.5"></i>
                                    <span>Dokumen akan direview admin</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Support Card -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-200">
                <div class="p-6">
                    <div class="text-center">
                        <div class="inline-flex items-center justify-center w-16 h-16 bg-blue-100 rounded-full mb-4">
                            <i class="fas fa-headset text-blue-600 text-2xl"></i>
                        </div>
                        <h4 class="text-lg font-bold text-gray-800 mb-2">Butuh Bantuan?</h4>
                        <p class="text-sm text-gray-600 mb-4">Hubungi admin jika mengalami kesulitan</p>
                        <a href="mailto:admin@bawaslu.go.id"
                           class="inline-flex items-center text-blue-600 font-semibold hover:text-blue-700 transition text-sm">
                            <i class="fas fa-envelope mr-2"></i> admin@bawaslu.go.id
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
