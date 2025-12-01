{{-- 
    Flat Dropdown Menu Component with Collapsible Sections
    Usage: @include('components.dropdown-menu-flat', ['children' => $menu->activeChildren])
    Displays grouped items with click-to-expand sections
--}}

@foreach($children as $child)
    @if($child->activeChildren->count() > 0)
        <!-- Parent item with children - show as section header -->
        <div class="px-4 py-2 text-xs font-semibold text-gray-500 uppercase tracking-wider bg-gray-50 border-t border-gray-100 first:border-t-0">
            {{ $child->title }}
        </div>
        
        <!-- Show all children as collapsible groups -->
        @foreach($child->activeChildren as $grandchild)
            @if($grandchild->activeChildren->count() > 0)
                <!-- Grandchild with children - collapsible section -->
                <div class="collapsible-section">
                    <button 
                        type="button"
                        onclick="toggleFlatSection({{ $grandchild->id }})"
                        class="w-full text-left pl-6 pr-4 py-2 text-sm font-medium text-gray-700 hover:bg-red-50 hover:text-red-600 transition flex items-center justify-between group"
                    >
                        <span>{{ $grandchild->title }}</span>
                        <svg 
                            class="w-4 h-4 transition-transform text-gray-400 group-hover:text-red-600" 
                            id="arrow-flat-{{ $grandchild->id }}" 
                            fill="none" 
                            stroke="currentColor" 
                            viewBox="0 0 24 24"
                        >
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    
                    <!-- Collapsible content -->
                    <div class="hidden" id="flat-section-{{ $grandchild->id }}">
                        @foreach($grandchild->activeChildren as $greatGrandchild)
                            <a href="{{ $greatGrandchild->actual_url }}" class="block pl-12 pr-4 py-2 text-sm text-gray-600 hover:bg-red-50 hover:text-red-600 transition">
                                {{ $greatGrandchild->title }}
                            </a>
                        @endforeach
                    </div>
                </div>
            @else
                <!-- Regular grandchild item -->
                <a href="{{ $grandchild->actual_url }}" class="block pl-6 py-2 text-sm text-gray-700 hover:bg-red-50 hover:text-red-600 transition">
                    {{ $grandchild->title }}
                </a>
            @endif
        @endforeach
    @else
        <!-- Regular item without children -->
        <a href="{{ $child->actual_url }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-red-50 hover:text-red-600 transition">
            {{ $child->title }}
        </a>
    @endif
@endforeach
