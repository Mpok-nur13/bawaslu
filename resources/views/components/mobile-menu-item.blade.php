{{-- 
    Recursive Mobile Menu Component
    Usage: @include('components.mobile-menu-item', ['menu' => $menu, 'level' => 0])
--}}

@if($menu->activeChildren->count() > 0)
    <!-- Menu with Submenu -->
    <div style="padding-left: {{ $level * 1 }}rem;">
        <button 
            onclick="toggleSubmenu({{ $menu->id }})" 
            class="w-full text-left text-gray-700 hover:text-red-600 font-medium transition py-2 flex items-center justify-between"
        >
            <span>{{ $menu->title }}</span>
            <svg class="w-4 h-4 transform transition-transform" id="arrow-{{ $menu->id }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
            </svg>
        </button>
        <div id="submenu-{{ $menu->id }}" class="hidden space-y-2 mt-2">
            @foreach($menu->activeChildren as $child)
                @include('components.mobile-menu-item', ['menu' => $child, 'level' => $level + 1])
            @endforeach
        </div>
    </div>
@else
    <!-- Regular Menu -->
    <a 
        href="{{ $menu->actual_url }}" 
        class="block text-gray-700 hover:text-red-600 font-medium transition py-2"
        style="padding-left: {{ $level * 1 }}rem;"
    >
        @if($level > 0)
            <span class="text-gray-400 mr-2">{{ str_repeat('─', $level) }}</span>
        @endif
        {{ $menu->title }}
    </a>
@endif
