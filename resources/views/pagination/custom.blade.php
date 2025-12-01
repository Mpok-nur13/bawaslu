@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination Navigation" class="flex items-center justify-center gap-2">
        {{-- Previous Page Link --}}
        @if ($paginator->onFirstPage())
            <span aria-disabled="true" aria-label="@lang('pagination.previous')">
                <span class="px-3 py-2 text-gray-500 bg-gray-100 rounded-lg cursor-not-allowed" aria-hidden="true">
                    <i class="fas fa-chevron-left"></i>
                </span>
            </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="@lang('pagination.previous')" class="px-3 py-2 text-red-600 border border-red-600 rounded-lg hover:bg-red-600 hover:text-white transition">
                <i class="fas fa-chevron-left"></i>
            </a>
        @endif

        {{-- Pagination Elements --}}
        @foreach ($elements as $element)
            {{-- "Three Dots" Separator --}}
            @if (is_string($element))
                <span aria-disabled="true">
                    <span class="px-3 py-2 text-gray-500">{{ $element }}</span>
                </span>
            @endif

            {{-- Array Of Links --}}
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span aria-current="page">
                            <span class="px-4 py-2 bg-red-600 text-white rounded-lg font-semibold">{{ $page }}</span>
                        </span>
                    @else
                        <a href="{{ $url }}" aria-label="@lang('Go to page', ['page' => $page])" class="px-4 py-2 text-gray-800 border border-gray-300 rounded-lg hover:bg-gray-100 transition">
                            {{ $page }}
                        </a>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Next Page Link --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="@lang('pagination.next')" class="px-3 py-2 text-red-600 border border-red-600 rounded-lg hover:bg-red-600 hover:text-white transition">
                <i class="fas fa-chevron-right"></i>
            </a>
        @else
            <span aria-disabled="true" aria-label="@lang('pagination.next')">
                <span class="px-3 py-2 text-gray-500 bg-gray-100 rounded-lg cursor-not-allowed" aria-hidden="true">
                    <i class="fas fa-chevron-right"></i>
                </span>
            </span>
        @endif
    </nav>
@endif
