@props(['url' => route('home'), 'text' => 'Kembali ke Beranda'])

<a href="{{ $url }}" class="inline-flex items-center px-6 py-3 bg-gray-600 hover:bg-gray-700 text-white font-medium rounded-lg shadow transition-colors duration-200">
    <i class="fas fa-arrow-left mr-2"></i>
    {{ $text }}
</a>
