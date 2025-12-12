@extends('layouts.base')

@section('title', 'SIPADU - Sistem Informasi Pengawasan Terpadu')

@section('content')
    <!-- Hero Section with Carousel -->
    <section id="beranda" class="pt-20">
        <div class="carousel-container">
            @if ($banners->count() > 0)
                <!-- Carousel Slides from Database -->
                @foreach ($banners as $index => $banner)
                    <div class="carousel-slide {{ $index === 0 ? 'active' : '' }}" data-slide="{{ $index }}">
                        <img src="{{ Storage::url($banner->image) }}" alt="{{ $banner->title }}">
                        <div class="carousel-overlay"></div>
                        <div class="carousel-content text-white">
                            <h2 class="text-4xl md:text-5xl font-bold mb-6 leading-tight">
                                {{ $banner->title }}
                            </h2>
                            @if ($banner->description)
                                <p class="text-lg md:text-xl mb-8">
                                    {{ $banner->description }}
                                </p>
                            @endif
                            @if ($banner->button_text && $banner->button_url)
                                <div class="flex flex-wrap gap-4 justify-center">
                                    <a href="{{ $banner->button_url }}" class="bg-white text-red-700 px-8 py-3 rounded-lg font-semibold hover:bg-red-50 transition shadow-lg">
                                        {{ $banner->button_text }}
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach

                <!-- Carousel Controls -->
                @if ($banners->count() > 1)
                    <button class="carousel-button prev" onclick="prevSlide()">&#10094;</button>
                    <button class="carousel-button next" onclick="nextSlide()">&#10095;</button>

                    <!-- Carousel Indicators -->
                    <div class="carousel-indicators">
                        @foreach ($banners as $index => $banner)
                            <span class="carousel-indicator {{ $index === 0 ? 'active' : '' }}" onclick="setSlide({{ $index }})"></span>
                        @endforeach
                    </div>
                @endif
            @else
                <!-- Default Slide if no banners -->
                <div class="carousel-slide active">
                    <img src="https://images.unsplash.com/photo-1491841573634-28cb1da8d5a9?w=1200&h=600&fit=crop" alt="Bawaslu">
                    <div class="carousel-overlay"></div>
                    <div class="carousel-content text-white">
                        <h2 class="text-4xl md:text-5xl font-bold mb-6 leading-tight">
                            Menjaga Integritas Pemilu Indonesia
                        </h2>
                        <p class="text-lg md:text-xl mb-8">
                            Badan Pengawas Pemilihan Umum berkomitmen untuk memastikan pelaksanaan pemilu yang jujur, adil, dan demokratis di seluruh Indonesia.
                        </p>
                        <div class="flex flex-wrap gap-4 justify-center">
                            <a href="/blog" class="bg-white text-red-700 px-8 py-3 rounded-lg font-semibold hover:bg-red-50 transition shadow-lg">
                                Baca Blog
                            </a>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </section>

    <!-- About Section -->
    <section id="tentang" class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-800 mb-4">Tentang SIPADU</h2>
                <div class="w-24 h-1 bg-red-600 mx-auto"></div>
            </div>
            
            <div class="grid md:grid-cols-3 gap-8 mb-16">
                <div class="bg-white p-8 rounded-xl shadow-lg hover:shadow-2xl transition transform hover:-translate-y-2">
                    <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mb-6">
                        <i class="fas fa-eye text-2xl text-red-600"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-4">Visi</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Menjadi lembaga pengawas pemilu yang terpercaya, profesional, dan mandiri untuk mewujudkan pemilu yang demokratis.
                    </p>
                </div>

                <div class="bg-white p-8 rounded-xl shadow-lg hover:shadow-2xl transition transform hover:-translate-y-2">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mb-6">
                        <i class="fas fa-rocket text-2xl text-blue-600"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-4">Misi</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Melakukan pengawasan pemilu secara efektif dan efisien, mencegah dan menindak pelanggaran pemilu untuk menjaga integritas proses demokrasi.
                    </p>
                </div>

                <div class="bg-white p-8 rounded-xl shadow-lg hover:shadow-2xl transition transform hover:-translate-y-2">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mb-6">
                        <i class="fas fa-shield text-2xl text-green-600"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-4">Nilai</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Integritas, transparansi, profesionalisme, dan dedikasi dalam melaksanakan tugas pengawasan pemilu.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Posts Section -->
    @if ($featuredPosts->count() > 0)
        <section class="py-20 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <h2 class="text-4xl font-bold text-gray-800 mb-4">Postingan Unggulan</h2>
                    <div class="w-24 h-1 bg-red-600 mx-auto"></div>
                </div>

                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach ($featuredPosts as $post)
                        <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition transform hover:-translate-y-2">
                            @if ($post->featured_image)
                                <div class="h-48 overflow-hidden bg-gray-200">
                                    <img 
                                        src="{{ Storage::url($post->featured_image) }}" 
                                        alt="{{ $post->title }}"
                                        class="w-full h-full object-cover hover:scale-110 transition duration-300"
                                    >
                                </div>
                            @else
                                <div class="h-48 bg-gradient-to-br from-red-600 to-red-800 flex items-center justify-center">
                                    <i class="fas fa-newspaper text-5xl text-white opacity-50"></i>
                                </div>
                            @endif
                            
                            <div class="p-6">
                                <div class="flex items-center space-x-2 mb-3">
                                    @foreach ($post->categories as $category)
                                        <span class="inline-block bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-semibold">
                                            {{ $category->name }}
                                        </span>
                                    @endforeach
                                </div>
                                
                                <h3 class="text-xl font-bold text-gray-800 mb-3">
                                    <a href="/blog/post/{{ $post->slug }}" class="hover:text-red-600 transition">
                                        {{ $post->title }}
                                    </a>
                                </h3>
                                
                                <p class="text-gray-600 text-sm mb-4 line-clamp-3">
                                    {{ $post->excerpt }}
                                </p>

                                <div class="flex items-center justify-between text-xs text-gray-500">
                                    <span>{{ $post->author->name }}</span>
                                    <span>{{ $post->published_at->format('d M Y') }}</span>
                                </div>

                                <a 
                                    href="/blog/post/{{ $post->slug }}" 
                                    class="mt-4 inline-block text-red-600 font-semibold hover:text-red-700 transition"
                                >
                                    Baca Selengkapnya →
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="text-center mt-12">
                    <a 
                        href="/blog" 
                        class="inline-block bg-red-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-red-700 transition shadow-lg"
                    >
                        Lihat Semua Postingan
                    </a>
                </div>
            </div>
        </section>
    @endif

    <!-- Blog Categories Section -->
    @if ($categories->count() > 0)
        <section class="py-20 bg-gray-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <h2 class="text-4xl font-bold text-gray-800 mb-4">Kategori Artikel</h2>
                    <div class="w-24 h-1 bg-red-600 mx-auto"></div>
                </div>

                <div class="grid md:grid-cols-2 lg:grid-cols-5 gap-6">
                    @foreach ($categories as $category)
                        <a 
                            href="/blog/category/{{ $category->slug }}"
                            class="bg-white rounded-xl shadow-lg p-6 text-center hover:shadow-2xl transition transform hover:-translate-y-2"
                        >
                            @if ($category->icon)
                                <div class="text-4xl mb-3">
                                    <i class="{{ $category->icon }}"></i>
                                </div>
                            @else
                                <div class="text-4xl mb-3 text-red-600">
                                    <i class="fas fa-folder"></i>
                                </div>
                            @endif
                            <h3 class="font-bold text-gray-800 mb-2">{{ $category->name }}</h3>
                            <p class="text-sm text-gray-600">{{ $category->posts_count }} artikel</p>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- Featured Posts Section -->
    <section class="py-20 bg-gradient-to-b from-gray-50 to-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-800 mb-4">Artikel Unggulan</h2>
                <p class="text-gray-600 text-lg">Baca berita dan informasi terpenting seputar pemilu Indonesia</p>
                <div class="w-24 h-1 bg-red-600 mx-auto mt-4"></div>
            </div>

            @if ($featuredPosts->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-8">
                    @foreach ($featuredPosts as $post)
                        <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition transform hover:-translate-y-2">
                            <!-- Image -->
                            @if ($post->featured_image)
                                <div class="h-48 overflow-hidden bg-gray-200">
                                    <img 
                                        src="{{ Storage::url($post->featured_image) }}" 
                                        alt="{{ $post->title }}"
                                        class="w-full h-full object-cover hover:scale-110 transition duration-300"
                                    >
                                </div>
                            @else
                                <div class="h-48 bg-gradient-to-br from-red-600 to-red-800 flex items-center justify-center">
                                    <i class="fas fa-newspaper text-5xl text-white opacity-40"></i>
                                </div>
                            @endif
                            
                            <!-- Content -->
                            <div class="p-6">
                                <!-- Categories -->
                                <div class="flex items-center space-x-2 mb-3 flex-wrap gap-2">
                                    @foreach ($post->categories->take(2) as $category)
                                        <span class="inline-block bg-red-100 text-red-700 px-2 py-1 rounded text-xs font-semibold">
                                            {{ $category->name }}
                                        </span>
                                    @endforeach
                                    @if ($post->tags->count() > 0)
                                        <span class="inline-block bg-blue-100 text-blue-700 px-2 py-1 rounded text-xs font-semibold">
                                            +{{ $post->tags->count() }} tag
                                        </span>
                                    @endif
                                </div>
                                
                                <!-- Title -->
                                <h3 class="text-xl font-bold text-gray-800 mb-3 line-clamp-2">
                                    <a href="/blog/post/{{ $post->slug }}" class="hover:text-red-600 transition">
                                        {{ $post->title }}
                                    </a>
                                </h3>
                                
                                <!-- Excerpt -->
                                <p class="text-gray-600 mb-4 line-clamp-2 text-sm">
                                    {{ $post->excerpt }}
                                </p>

                                <!-- Meta & CTA -->
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center space-x-2 text-xs text-gray-500">
                                        <i class="far fa-calendar"></i>
                                        <span>{{ $post->published_at->format('d M Y') }}</span>
                                    </div>
                                    <a 
                                        href="/blog/post/{{ $post->slug }}" 
                                        class="text-red-600 font-semibold hover:text-red-700 transition text-sm"
                                    >
                                        Baca →
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- See All Button -->
                <div class="text-center">
                    <a 
                        href="/blog" 
                        class="inline-block bg-red-600 text-white font-semibold px-8 py-3 rounded-lg hover:bg-red-700 transition shadow-lg"
                    >
                        <i class="fas fa-arrow-right mr-2"></i>Lihat Semua Artikel
                    </a>
                </div>
            @else
                <div class="text-center py-12">
                    <i class="fas fa-inbox text-6xl text-gray-300 mb-4"></i>
                    <p class="text-gray-600 text-lg">Belum ada artikel unggulan tersedia</p>
                </div>
            @endif
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12">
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
                        <li><a href="/#tentang" class="hover:text-red-600 transition">Tentang</a></li>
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
                    <h4 class="font-bold mb-4">Ikuti Kami</h4>
                    <div class="flex space-x-4">
                        <a href="#" class="text-gray-400 hover:text-red-600 transition">
                            <i class="fab fa-facebook text-xl"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-red-600 transition">
                            <i class="fab fa-twitter text-xl"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-red-600 transition">
                            <i class="fab fa-instagram text-xl"></i>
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

@push('extra-scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        let currentSlide = 0;
        let autoplayInterval;
        const slides = document.querySelectorAll('.carousel-slide');
        const indicators = document.querySelectorAll('.carousel-indicator');

        // Check if carousel exists
        if (slides.length === 0) return;

        function showSlide(index) {
            if (!slides || slides.length === 0) return;
            
            if (index >= slides.length) currentSlide = 0;
            if (index < 0) currentSlide = slides.length - 1;

            slides.forEach(slide => slide.classList.remove('active'));
            indicators.forEach(indicator => indicator.classList.remove('active'));

            if (slides[currentSlide]) slides[currentSlide].classList.add('active');
            if (indicators[currentSlide]) indicators[currentSlide].classList.add('active');
        }

        function nextSlide() {
            currentSlide++;
            showSlide(currentSlide);
        }

        function prevSlide() {
            currentSlide--;
            showSlide(currentSlide);
        }

        function setSlide(index) {
            currentSlide = index;
            showSlide(currentSlide);
        }

        // Make functions global for onclick handlers
        window.nextSlide = nextSlide;
        window.prevSlide = prevSlide;
        window.setSlide = setSlide;

        // Auto-play carousel
        autoplayInterval = setInterval(() => {
            nextSlide();
        }, 5000);

        // Pause on hover
        const carouselContainer = document.querySelector('.carousel-container');
        if (carouselContainer) {
            carouselContainer.addEventListener('mouseenter', () => {
                clearInterval(autoplayInterval);
            });

            carouselContainer.addEventListener('mouseleave', () => {
                autoplayInterval = setInterval(() => {
                    nextSlide();
                }, 5000);
            });
        }
    });
</script>
@endpush
