@extends('layouts.auth')

@section('title', 'Login - SIPADU')

@section('content')
    <!-- Main Content -->
    <div class="pt-20 min-h-screen flex items-center justify-center px-4 py-12 bg-gradient-to-br from-gray-50 to-gray-100">
        <div class="w-full max-w-md">
            <!-- Card -->
            <div class="bg-white rounded-2xl shadow-2xl p-8 fade-in-up">
                <!-- Header -->
                <div class="text-center mb-8 delay-1 fade-in-up">
                    <div class="w-16 h-16 bg-gradient-to-br from-red-600 to-red-800 rounded-lg flex items-center justify-center mx-auto mb-4">
                        <span class="text-white font-bold text-2xl">S</span>
                    </div>
                    <h1 class="text-3xl font-bold text-gray-800 mb-2">Login</h1>
                    <p class="text-gray-600">Masuk ke akun Anda</p>
                    
                    <!-- Role Info -->
                    <div class="mt-4 flex justify-center gap-2">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                            <i class="fas fa-user-shield mr-1"></i> Admin
                        </span>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                            <i class="fas fa-user mr-1"></i> Anggota
                        </span>
                    </div>
                </div>

                <!-- Form -->
                <form method="POST" action="{{ route('login') }}" class="space-y-6 delay-2 fade-in-up">
                    @csrf

                    <!-- Session Status -->
                    @if ($errors->any())
                        <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <svg class="h-5 w-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4v.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm font-medium text-red-800">
                                        @if ($errors->has('email'))
                                            {{ $errors->first('email') }}
                                        @else
                                            Login gagal. Periksa kembali email dan password Anda.
                                        @endif
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                            Email
                        </label>
                        <input 
                            type="email" 
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-600 focus:border-transparent transition"
                            placeholder="Masukkan email Anda"
                        >
                    </div>

                    <!-- Password -->
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <label for="password" class="block text-sm font-semibold text-gray-700">
                                Password
                            </label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-sm text-red-600 hover:text-red-700 font-medium">
                                    Lupa Password?
                                </a>
                            @endif
                        </div>
                        <input 
                            type="password" 
                            id="password"
                            name="password"
                            required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-600 focus:border-transparent transition"
                            placeholder="Masukkan password Anda"
                        >
                    </div>

                    <!-- Remember Me -->
                    <div class="flex items-center">
                        <input 
                            type="checkbox" 
                            id="remember" 
                            name="remember"
                            {{ old('remember') ? 'checked' : '' }}
                            class="w-4 h-4 text-red-600 bg-gray-100 border-gray-300 rounded focus:ring-2 focus:ring-red-600"
                        >
                        <label for="remember" class="ml-2 text-sm text-gray-600">
                            Ingat saya
                        </label>
                    </div>

                    <!-- Buttons -->
                    <div class="flex gap-4">
                        <a 
                            href="/"
                            class="flex-1 bg-gray-200 text-gray-700 font-bold py-3 rounded-lg hover:bg-gray-300 transition text-center"
                        >
                            Batal
                        </a>
                        <button 
                            type="submit"
                            class="flex-1 bg-gradient-to-r from-red-600 to-red-700 text-white font-bold py-3 rounded-lg hover:from-red-700 hover:to-red-800 transition shadow-lg transform hover:scale-105"
                        >
                            Login
                        </button>
                    </div>
                </form>

                <!-- Divider -->
                <div class="flex items-center my-6">
                    <div class="flex-1 border-t border-gray-300"></div>
                    <div class="px-3 text-gray-500 text-sm">atau</div>
                    <div class="flex-1 border-t border-gray-300"></div>
                </div>

                <!-- Role Info Box -->
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 delay-3 fade-in-up">
                    <h3 class="text-sm font-semibold text-blue-800 mb-2">ℹ️ Informasi Login:</h3>
                    <ul class="text-xs text-blue-700 space-y-1 text-left">
                        <li>• <strong>Admin:</strong> Akses penuh ke semua fitur sistem</li>
                        <li>• <strong>Anggota:</strong> Dapat menambahkan dokumen regulasi</li>
                        <li>• Gunakan email dan password yang diberikan oleh admin</li>
                        <li>• Untuk membuat akun baru, hubungi administrator</li>
                    </ul>
                </div>
            </div>

            <!-- Footer Info -->
            <div class="mt-8 text-center text-gray-600 text-sm">
                <p>Untuk informasi lebih lanjut, hubungi admin@sipadu.go.id</p>
            </div>
        </div>
    </div>

@endsection

@push('extra-scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const elements = document.querySelectorAll('.delay-1, .delay-2, .delay-3');
        elements.forEach(el => {
            el.classList.add('fade-in-up');
        });
    });
</script>
@endpush
