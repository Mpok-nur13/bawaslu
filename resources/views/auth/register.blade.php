@extends('layouts.auth')

@section('title', 'Daftar - SIPADU')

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
                    <h1 class="text-3xl font-bold text-gray-800 mb-2">Daftar</h1>
                    <p class="text-gray-600">Buat akun baru Anda</p>
                </div>

                <!-- Form -->
                <form method="POST" action="{{ route('register') }}" class="space-y-4 delay-2 fade-in-up">
                    @csrf

                    <!-- Error Messages -->
                    @if ($errors->any())
                        <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-4">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <svg class="h-5 w-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4v.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    <ul class="list-disc list-inside text-sm text-red-800">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Name -->
                    <div>
                        <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                            Nama Lengkap
                        </label>
                        <input 
                            type="text" 
                            id="name"
                            name="name"
                            value="{{ old('name') }}"
                            required
                            autofocus
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-600 focus:border-transparent transition"
                            placeholder="Masukkan nama lengkap Anda"
                        >
                    </div>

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
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-600 focus:border-transparent transition"
                            placeholder="Masukkan email Anda"
                        >
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">
                            Password
                        </label>
                        <input 
                            type="password" 
                            id="password"
                            name="password"
                            required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-600 focus:border-transparent transition"
                            placeholder="Minimal 8 karakter"
                        >
                        <p class="text-xs text-gray-500 mt-1">Password harus minimal 8 karakter dengan kombinasi huruf, angka, dan simbol</p>
                    </div>

                    <!-- Confirm Password -->
                    <div>
                        <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-2">
                            Konfirmasi Password
                        </label>
                        <input 
                            type="password" 
                            id="password_confirmation"
                            name="password_confirmation"
                            required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-600 focus:border-transparent transition"
                            placeholder="Ulangi password Anda"
                        >
                    </div>

                    <!-- Terms -->
                    <div class="flex items-start mt-4">
                        <input 
                            type="checkbox" 
                            id="terms" 
                            name="terms"
                            {{ old('terms') ? 'checked' : '' }}
                            class="w-4 h-4 text-red-600 bg-gray-100 border-gray-300 rounded focus:ring-2 focus:ring-red-600 mt-1"
                        >
                        <label for="terms" class="ml-2 text-sm text-gray-600">
                            Saya setuju dengan 
                            <a href="#" class="text-red-600 hover:text-red-700 font-medium">Syarat dan Ketentuan</a>
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <button 
                        type="submit"
                        class="w-full bg-gradient-to-r from-red-600 to-red-700 text-white font-bold py-2 rounded-lg hover:from-red-700 hover:to-red-800 transition shadow-lg transform hover:scale-105 mt-6"
                    >
                        Daftar
                    </button>
                </form>

                <!-- Divider -->
                <div class="flex items-center my-4">
                    <div class="flex-1 border-t border-gray-300"></div>
                    <div class="px-3 text-gray-500 text-sm">atau</div>
                    <div class="flex-1 border-t border-gray-300"></div>
                </div>

                <!-- Login Link -->
                <div class="text-center delay-3 fade-in-up">
                    <p class="text-gray-600 text-sm">
                        Sudah memiliki akun? 
                        <a href="{{ route('login') }}" class="text-red-600 font-bold hover:text-red-700 transition">
                            Login di sini
                        </a>
                    </p>
                </div>
            </div>

            <!-- Footer Info -->
            <div class="mt-8 text-center text-gray-600 text-sm">
                <p>Untuk bantuan, hubungi support@sipadu.go.id</p>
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
