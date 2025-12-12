@extends('layouts.base')

@section('title', 'Blog - SIPADU')

@section('content')
    <!-- Hero Section -->
    <div class="pt-20 bg-gradient-to-r from-red-600 to-red-800 text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">Blog & Berita</h1>
            <p class="text-xl text-red-100">Dapatkan informasi terbaru seputar pemilihan umum dan pengawasan pemilu</p>
        </div>
    </div>

    <!-- Main Content -->
    <div class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Search & Filter Form -->
            <div class="bg-white rounded-lg shadow-lg p-6 mb-8">
                <form method="GET" action="/blog" class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <!-- Search -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Cari Artikel</label>
                            <div class="relative">
                                <input 
                                    type="text" 
                                    name="search"
                                    value="{{ request('search') }}"
                                    placeholder="Judul atau konten..."
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-600"
                                >
                                <i class="fas fa-search absolute right-3 top-3 text-gray-400"></i>
                            </div>
                        </div>

                        <!-- Category Filter -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Kategori</label>
                            <select 
                                name="category"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-600"
                            >
                                <option value="">Semua Kategori</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->slug }}" {{ request('category') === $category->slug ? 'selected' : '' }}>
                                        {{ $category->name }} ({{ $category->posts_count }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Tag Filter -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Tags</label>
                            <select 
                                name="tag"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-600"
                            >
                                <option value="">Semua Tags</option>
                                @foreach ($tags as $tag)
                                    <option value="{{ $tag->slug }}" {{ request('tag') === $tag->slug ? 'selected' : '' }}>
                                        {{ $tag->name }} ({{ $tag->posts_count }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Buttons -->
                        <div class="flex items-end gap-2">
                            <button type="submit" class="flex-1 bg-red-600 text-white font-semibold py-2 rounded-lg hover:bg-red-700 transition">
                                <i class="fas fa-search mr-2"></i>Cari
                            </button>
                            <a href="/blog" class="flex-1 bg-gray-300 text-gray-800 font-semibold py-2 rounded-lg hover:bg-gray-400 transition text-center">
                                <i class="fas fa-sync mr-2"></i>Reset
                            </a>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Active Filters Display -->
            @if (request('search') || request('category') || request('tag'))
                <div class="mb-6 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                    <p class="text-sm text-gray-700 mb-3"><strong>Filter Aktif:</strong></p>
                    <div class="flex flex-wrap gap-2">
                        @if (request('search'))
                            <span class="inline-flex items-center gap-2 bg-blue-200 text-blue-800 px-3 py-1 rounded-full text-sm">
                                <i class="fas fa-search"></i>{{ request('search') }}
                            </span>
                        @endif
                        @if (request('category'))
                            <span class="inline-flex items-center gap-2 bg-blue-200 text-blue-800 px-3 py-1 rounded-full text-sm">
                                <i class="fas fa-folder"></i>{{ \App\Models\PostCategory::where('slug', request('category'))->first()?->name }}
                            </span>
                        @endif
                        @if (request('tag'))
                            <span class="inline-flex items-center gap-2 bg-blue-200 text-blue-800 px-3 py-1 rounded-full text-sm">
                                <i class="fas fa-tag"></i>{{ \App\Models\Tag::where('slug', request('tag'))->first()?->name }}
                            </span>
                        @endif
                    </div>
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
                <!-- Sidebar -->
                <div class="lg:col-span-1">
                    <!-- Search -->
                    <div class="bg-white rounded-lg shadow-lg p-6 mb-6">
                        <h3 class="text-lg font-bold text-gray-800 mb-4">Cari Artikel</h3>
                        <form method="GET" action="/blog">
                            <div class="relative">
                                <input 
                                    type="text" 
                                    name="search"
                                    value="{{ request('search') }}"
                                    placeholder="Cari artikel..."
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-600"
                                >
                                <button type="submit" class="absolute right-2 top-2 text-gray-500 hover:text-red-600">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Categories -->
                    @if ($categories->count() > 0)
                        <div class="bg-white rounded-lg shadow-lg p-6 mb-6">
                            <h3 class="text-lg font-bold text-gray-800 mb-4">Kategori</h3>
                            <ul class="space-y-2">
                                <li>
                                    <a href="/blog" class="text-gray-700 hover:text-red-600 transition font-medium">
                                        <i class="fas fa-list mr-2"></i>Semua Artikel
                                    </a>
                                </li>
                                @foreach ($categories as $category)
                                    <li>
                                        <a 
                                            href="/blog/category/{{ $category->slug }}"
                                            class="text-gray-700 hover:text-red-600 transition flex justify-between items-center"
                                        >
                                            <span>
                                                @if ($category->icon)
                                                    <i class="{{ $category->icon }} mr-2"></i>
                                                @else
                                                    <i class="fas fa-folder mr-2"></i>
                                                @endif
                                                {{ $category->name }}
                                            </span>
                                            <span class="text-xs bg-red-100 text-red-700 px-2 py-1 rounded-full">
                                                {{ $category->posts_count }}
                                            </span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Recent Posts Widget -->
                    @if ($recentPosts->count() > 0)
                        <div class="bg-white rounded-lg shadow-lg p-6">
                            <h3 class="text-lg font-bold text-gray-800 mb-4">Artikel Terbaru</h3>
                            <ul class="space-y-4">
                                @foreach ($recentPosts as $post)
                                    <li class="border-b pb-3 last:border-b-0">
                                        <a 
                                            href="/blog/post/{{ $post->slug }}"
                                            class="text-gray-700 hover:text-red-600 transition font-medium text-sm"
                                        >
                                            {{ $post->title }}
                                        </a>
                                        <p class="text-xs text-gray-500 mt-1">
                                            <i class="far fa-calendar mr-1"></i>{{ $post->published_at->format('d M Y') }}
                                        </p>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>

                <!-- Main Content -->
                <div class="lg:col-span-3">
                    @if ($posts->count() > 0)
                        <div class="space-y-6">
                            @foreach ($posts as $post)
                                <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition">
                                    <div class="flex flex-col md:flex-row">
                                        @if ($post->featured_image)
                                            <div class="md:w-72 h-48 md:h-auto overflow-hidden bg-gray-200">
                                                <img 
                                                    src="{{ Storage::url($post->featured_image) }}" 
                                                    alt="{{ $post->title }}"
                                                    class="w-full h-full object-cover hover:scale-110 transition duration-300"
                                                >
                                            </div>
                                        @else
                                            <div class="md:w-72 h-48 md:h-auto bg-gradient-to-br from-red-600 to-red-800 flex items-center justify-center">
                                                <i class="fas fa-newspaper text-5xl text-white opacity-30"></i>
                                            </div>
                                        @endif
                                        
                                        <div class="flex-1 p-6">
                                            <div class="flex items-center space-x-2 mb-2 flex-wrap gap-2">
                                                @foreach ($post->categories as $category)
                                                    <a 
                                                        href="?category={{ $category->slug }}"
                                                        class="inline-block bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-semibold hover:bg-red-200 transition"
                                                    >
                                                        <i class="fas fa-folder-open mr-1"></i>{{ $category->name }}
                                                    </a>
                                                @endforeach
                                                @foreach ($post->tags as $tag)
                                                    <a 
                                                        href="?tag={{ $tag->slug }}"
                                                        class="inline-block bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-xs font-semibold hover:bg-blue-200 transition"
                                                    >
                                                        <i class="fas fa-tag mr-1"></i>{{ $tag->name }}
                                                    </a>
                                                @endforeach
                                            </div>
                                            
                                            <h2 class="text-2xl font-bold text-gray-800 mb-3 hover:text-red-600 transition">
                                                <a href="/blog/post/{{ $post->slug }}">
                                                    {{ $post->title }}
                                                </a>
                                            </h2>
                                            
                                            <p class="text-gray-600 mb-4 line-clamp-3">
                                                {{ $post->excerpt }}
                                            </p>

                                            <div class="flex items-center justify-between">
                                                <div class="flex items-center space-x-3 text-sm text-gray-500">
                                                    <span>
                                                        <i class="fas fa-user mr-1"></i>{{ $post->author->name }}
                                                    </span>
                                                    <span>
                                                        <i class="far fa-calendar mr-1"></i>{{ $post->published_at->format('d M Y') }}
                                                    </span>
                                                </div>
                                                <a 
                                                    href="/blog/post/{{ $post->slug }}" 
                                                    class="text-red-600 font-semibold hover:text-red-700 transition"
                                                >
                                                    Baca →
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Pagination -->
                        @if ($posts->hasPages())
                            <div class="mt-12 flex justify-center">
                                {{ $posts->links('pagination.custom') }}
                            </div>
                        @endif
                    @else
                        <!-- Empty State -->
                        <div class="bg-white rounded-lg shadow-lg p-12 text-center">
                            <i class="fas fa-inbox text-6xl text-gray-300 mb-4"></i>
                            <h3 class="text-2xl font-bold text-gray-800 mb-2">Tidak ada artikel</h3>
                            <p class="text-gray-600">
                                @if (request('search'))
                                    Tidak ada artikel yang sesuai dengan pencarian "{{ request('search') }}"
                                @else
                                    Belum ada artikel dalam kategori ini
                                @endif
                            </p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12 mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-4 gap-8 mb-8">
                <div>
                    <div class="w-12 h-12 bg-gradient-to-br from-red-600 to-red-800 rounded-lg flex items-center justify-center mb-3">
                        <span class="text-white font-bold text-xl">S</span>
                    </div>
                    <h3 class="text-lg font-bold mb-2">SIPADU</h3>
                    <p class="text-gray-400 text-sm">Sistem Informasi Pengawasan Terpadu</p>
                </div>
                <div>
                    <h4 class="font-bold mb-4">Menu</h4>
                    <ul class="space-y-2 text-gray-400 text-sm">
                        <li><a href="/" class="hover:text-red-600 transition">Beranda</a></li>
                        <li><a href="/blog" class="hover:text-red-600 transition">Blog</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold mb-4">Hubungi</h4>
                    <ul class="space-y-2 text-gray-400 text-sm">
                        <li><a href="mailto:datin.bawaslusumbawa@gmail.com" class="hover:text-red-600 transition">datin.bawaslusumbawa@gmail.com</a></li>
                        <li><a href="tel:+62-858-0461-54091" class="hover:text-red-600 transition">0858-0461-54091</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold mb-4">Ikuti</h4>
                    <div class="flex space-x-4">
                        <a href="#" class="text-gray-400 hover:text-red-600 transition">
                            <i class="fab fa-facebook text-xl"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-red-600 transition">
                            <i class="fab fa-twitter text-xl"></i>
                        </a>
                    </div>
                </div>
            </div>
            <div class="border-t border-gray-800 pt-8 text-center text-gray-400 text-sm">
                <p>&copy; 2024 SIPADU. Semua hak dilindungi.</p>
            </div>
        </div>
    </footer>
@endsection
