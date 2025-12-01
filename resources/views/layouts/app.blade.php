<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard - SIPADU')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-100">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center space-x-3">
                    <a href="/menus" class="flex items-center space-x-2">
                        <div class="w-10 h-10 bg-gradient-to-br from-red-600 to-red-800 rounded flex items-center justify-center">
                            <span class="text-white font-bold text-lg">S</span>
                        </div>
                        <span class="text-gray-800 font-bold">SIPADU Admin</span>
                    </a>
                </div>
                
                <div class="flex items-center space-x-4">
                    @auth
                        <span class="text-gray-700 text-sm">{{ Auth::user()->name }}</span>
                        <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                            @csrf
                            <button type="submit" class="text-red-600 hover:text-red-700 font-medium text-sm">
                                Logout
                            </button>
                        </form>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Navigation Bar -->
    <div class="bg-gray-200 border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex space-x-8">
                <a href="{{ route('users.index') }}" class="px-1 py-4 border-b-2 {{ request()->routeIs('users.*') ? 'border-red-600 text-red-600' : 'border-transparent text-gray-700 hover:text-red-600' }} font-medium text-sm">
                    Users
                </a>
                <a href="{{ route('banners.index') }}" class="px-1 py-4 border-b-2 {{ request()->routeIs('banners.*') ? 'border-red-600 text-red-600' : 'border-transparent text-gray-700 hover:text-red-600' }} font-medium text-sm">
                    Banners
                </a>
                <a href="{{ route('posts.index') }}" class="px-1 py-4 border-b-2 {{ request()->routeIs('posts.*') ? 'border-red-600 text-red-600' : 'border-transparent text-gray-700 hover:text-red-600' }} font-medium text-sm">
                    Postingan
                </a>
                <a href="{{ route('categories.index') }}" class="px-1 py-4 border-b-2 {{ request()->routeIs('categories.*') ? 'border-red-600 text-red-600' : 'border-transparent text-gray-700 hover:text-red-600' }} font-medium text-sm">
                    Kategori
                </a>
                <a href="{{ route('menus.index') }}" class="px-1 py-4 border-b-2 {{ request()->routeIs('menus.*') ? 'border-red-600 text-red-600' : 'border-transparent text-gray-700 hover:text-red-600' }} font-medium text-sm">
                    Menu
                </a>
            </div>
        </div>
    </div>

    <!-- Content -->
    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @yield('content')
        </div>
    </div>

    <!-- Footer -->
    <div class="bg-white border-t mt-12 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-gray-600 text-sm">
            <p>&copy; 2025 SIPADU. All rights reserved.</p>
        </div>
    </div>

    @stack('extra-scripts')
</body>
</html>
