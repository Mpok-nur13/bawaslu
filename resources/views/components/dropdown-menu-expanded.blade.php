{{-- 
    Recursive Dropdown Menu Component - Always Expanded Version
    Usage: @include('components.dropdown-menu-expanded', ['children' => $menu->activeChildren, 'level' => 1])
    All nested levels are shown by default
--}}

@foreach($children as $child)
    @if($child->activeChildren->count() > 0)
        <!-- Submenu with nested children (Level {{ $level ?? 1 }}) - Always Expanded -->
        <div class="relative submenu-dropdown show" data-submenu-id="{{ $child->id }}" data-click-opened="true">
            <div class="submenu-button w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-red-50 hover:text-red-600 transition flex items-center justify-between cursor-pointer" onclick="toggleNestedMenu({{ $child->id }}, event)">
                <span class="flex-1">{{ $child->title }}</span>
                <svg class="w-3 h-3 flex-shrink-0 ml-2 transition-transform" id="arrow-nested-{{ $child->id }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="transform: rotate(90deg);">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </div>
            <!-- Nested Dropdown (Recursive) - Always Visible -->
            <div class="nested-dropdown expanded" id="nested-{{ $child->id }}" style="display: block !important;">
                <div>
                    @include('components.dropdown-menu-expanded', ['children' => $child->activeChildren, 'level' => ($level ?? 1) + 1])
                </div>
            </div>
        </div>
    @else
        <!-- Regular submenu item (no children) -->
        <a href="{{ $child->actual_url }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-red-50 hover:text-red-600 transition">
            {{ $child->title }}
        </a>
    @endif
@endforeach
