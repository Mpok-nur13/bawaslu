@extends('layouts.base')

@section('title', $post->title . ' - Blog SIPADU')

@section('content')
    <!-- Main Content -->
    <div class="pt-20">
        <!-- Hero Section -->
        @if ($post->featured_image)
            <div class="h-96 overflow-hidden bg-gray-200">
                <img 
                    src="{{ Storage::url($post->featured_image) }}" 
                    alt="{{ $post->title }}"
                    class="w-full h-full object-cover"
                >
            </div>
        @else
            <div class="h-96 bg-gradient-to-br from-red-600 to-red-800 flex items-center justify-center">
                <i class="fas fa-newspaper text-7xl text-white opacity-30"></i>
            </div>
        @endif

        <!-- Article Content -->
        <article class="py-12">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Meta Info -->
                <div class="mb-8">
                    <div class="flex items-center space-x-2 mb-4">
                        @foreach ($post->categories as $category)
                            <a 
                                href="/blog/category/{{ $category->slug }}"
                                class="inline-block bg-red-100 text-red-700 px-4 py-1 rounded-full text-sm font-semibold hover:bg-red-200 transition"
                            >
                                {{ $category->name }}
                            </a>
                        @endforeach
                    </div>

                    <h1 class="text-4xl md:text-5xl font-bold text-gray-800 mb-6">
                        {{ $post->title }}
                    </h1>

                    <div class="flex flex-wrap items-center justify-between gap-4 pb-6 border-b-2 border-gray-200">
                        <div class="flex items-center space-x-4">
                            <div class="w-12 h-12 bg-gradient-to-br from-red-600 to-red-800 rounded-full flex items-center justify-center text-white font-bold">
                                {{ substr($post->author->name, 0, 1) }}
                            </div>
                            <div>
                                <p class="font-semibold text-gray-800">{{ $post->author->name }}</p>
                                <p class="text-sm text-gray-600">
                                    <i class="far fa-calendar mr-2"></i>{{ $post->published_at->format('d F Y') }}
                                </p>
                            </div>
                        </div>
                        <div class="text-sm text-gray-600">
                            <i class="far fa-clock mr-2"></i><span id="readTime">5</span> menit baca
                        </div>
                    </div>
                </div>

                <!-- Article Body -->
                <div class="prose prose-lg max-w-none mb-12">
                    <div class="text-gray-700 leading-relaxed text-lg">
                        {!! nl2br(htmlspecialchars($post->content)) !!}
                    </div>
                </div>

                <!-- Share Buttons -->
                <div class="bg-gray-100 rounded-xl p-6 mb-12">
                    <h3 class="font-bold text-gray-800 mb-4">Bagikan Artikel</h3>
                    <div class="flex items-center space-x-4">
                        <a 
                            href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->url()) }}" 
                            target="_blank"
                            class="inline-flex items-center space-x-2 bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition"
                        >
                            <i class="fab fa-facebook"></i>
                            <span>Facebook</span>
                        </a>
                        <a 
                            href="https://twitter.com/intent/tweet?url={{ urlencode(request()->url()) }}&text={{ urlencode($post->title) }}" 
                            target="_blank"
                            class="inline-flex items-center space-x-2 bg-sky-500 text-white px-4 py-2 rounded-lg hover:bg-sky-600 transition"
                        >
                            <i class="fab fa-twitter"></i>
                            <span>Twitter</span>
                        </a>
                        <a 
                            href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(request()->url()) }}" 
                            target="_blank"
                            class="inline-flex items-center space-x-2 bg-blue-700 text-white px-4 py-2 rounded-lg hover:bg-blue-800 transition"
                        >
                            <i class="fab fa-linkedin"></i>
                            <span>LinkedIn</span>
                        </a>
                        <button 
                            onclick="copyLink()"
                            class="inline-flex items-center space-x-2 bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition"
                        >
                            <i class="fas fa-link"></i>
                            <span>Salin Link</span>
                        </button>
                    </div>
                </div>

                <!-- Related Posts -->
                @if ($relatedPosts->count() > 0)
                    <div class="mb-12">
                        <h2 class="text-3xl font-bold text-gray-800 mb-8">Artikel Terkait</h2>
                        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach ($relatedPosts as $relatedPost)
                                <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition transform hover:-translate-y-2">
                                    @if ($relatedPost->featured_image)
                                        <div class="h-40 overflow-hidden bg-gray-200">
                                            <img 
                                                src="{{ Storage::url($relatedPost->featured_image) }}" 
                                                alt="{{ $relatedPost->title }}"
                                                class="w-full h-full object-cover hover:scale-110 transition duration-300"
                                            >
                                        </div>
                                    @else
                                        <div class="h-40 bg-gradient-to-br from-red-600 to-red-800 flex items-center justify-center">
                                            <i class="fas fa-newspaper text-3xl text-white opacity-50"></i>
                                        </div>
                                    @endif
                                    
                                    <div class="p-4">
                                        <h3 class="font-bold text-gray-800 mb-2 line-clamp-2">
                                            <a href="/blog/post/{{ $relatedPost->slug }}" class="hover:text-red-600 transition">
                                                {{ $relatedPost->title }}
                                            </a>
                                        </h3>
                                        <p class="text-sm text-gray-600 mb-3 line-clamp-2">
                                            {{ $relatedPost->excerpt }}
                                        </p>
                                        <a 
                                            href="/blog/post/{{ $relatedPost->slug }}" 
                                            class="text-red-600 font-semibold hover:text-red-700 transition text-sm"
                                        >
                                            Baca →
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Navigation -->
                <div class="flex justify-between items-center pt-8 border-t-2 border-gray-200">
                    @if ($previousPost)
                        <a 
                            href="/blog/post/{{ $previousPost->slug }}"
                            class="flex items-center space-x-2 text-red-600 hover:text-red-700 font-semibold transition"
                        >
                            <i class="fas fa-arrow-left"></i>
                            <span>Artikel Sebelumnya</span>
                        </a>
                    @else
                        <div></div>
                    @endif

                    <a 
                        href="/blog"
                        class="text-red-600 hover:text-red-700 font-semibold transition"
                    >
                        Kembali ke Blog
                    </a>

                    @if ($nextPost)
                        <a 
                            href="/blog/post/{{ $nextPost->slug }}"
                            class="flex items-center space-x-2 text-red-600 hover:text-red-700 font-semibold transition"
                        >
                            <span>Artikel Berikutnya</span>
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    @else
                        <div></div>
                    @endif
                </div>
            </div>
        </article>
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

    <script>
        function copyLink() {
            const url = window.location.href;
            navigator.clipboard.writeText(url).then(() => {
                alert('Link telah disalin ke clipboard');
            });
        }

        // Calculate reading time
        function calculateReadTime() {
            const content = document.querySelector('.prose').innerText;
            const wordCount = content.split(/\s+/).length;
            const readTime = Math.ceil(wordCount / 200); // Average reading speed
            document.getElementById('readTime').innerText = readTime;
        }

        calculateReadTime();
    </script>
@endsection
