{{-- 
    Recursive Dropdown Menu Component
    Usage: @include('components.dropdown-menu', ['children' => $menu->activeChildren, 'level' => 1])
    Supports unlimited nesting levels with hover to expand
--}}

@foreach($children as $child)
    @if($child->activeChildren->count() > 0)
        <!-- Submenu with nested children (Level {{ $level ?? 1 }}) -->
        <div class="relative submenu-dropdown" data-submenu-id="{{ $child->id }}" 
             onmouseenter="showNestedDropdown({{ $child->id }})" 
             onmouseleave="hideNestedDropdown({{ $child->id }})">
            <div class="submenu-button w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-red-50 hover:text-red-600 transition flex items-center justify-between cursor-pointer group">
                <span class="flex-1 font-medium">{{ $child->title }}</span>
                <svg class="w-4 h-4 flex-shrink-0 ml-2 transition-transform text-gray-400 group-hover:text-red-600" id="arrow-nested-{{ $child->id }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </div>
            <!-- Nested Dropdown (Recursive) -->
            <div class="nested-dropdown" id="nested-{{ $child->id }}" style="display: none;">
                <div>
                    @include('components.dropdown-menu', ['children' => $child->activeChildren, 'level' => ($level ?? 1) + 1])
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
