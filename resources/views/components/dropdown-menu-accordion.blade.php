{{-- 
    Accordion Dropdown Menu Component
    Usage: @include('components.dropdown-menu-accordion', ['children' => $menu->activeChildren])
    Two-level accordion: Click year -> show divisions -> click division -> show items
--}}

@foreach($children as $child)
    @if($child->activeChildren->count() > 0)
        <!-- Level 1: Year (2019, 2024, 2029) - Clickable to expand -->
        <div class="accordion-level-1 border-b border-gray-200">
            <button 
                type="button"
                onclick="toggleAccordion('year-{{ $child->id }}')"
                class="w-full text-left px-4 py-2.5 text-sm font-bold text-red-700 hover:bg-red-50 transition flex items-center justify-between"
            >
                <span>{{ $child->title }}</span>
                <svg 
                    class="w-4 h-4 transition-transform flex-shrink-0 text-red-600" 
                    id="arrow-year-{{ $child->id }}" 
                    fill="none" 
                    stroke="currentColor" 
                    viewBox="0 0 24 24"
                    stroke-width="2"
                >
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path>
                </svg>
            </button>
            
            <!-- Level 2: Divisions (SDM, Penanganan, etc) - Hidden by default -->
            <div class="hidden" id="year-{{ $child->id }}">
                @foreach($child->activeChildren as $division)
                    @if($division->activeChildren->count() > 0)
                        <!-- Division with items - Clickable to expand -->
                        <div class="accordion-level-2 bg-gray-50 border-b border-gray-100">
                            <button 
                                type="button"
                                onclick="toggleAccordion('division-{{ $division->id }}')"
                                class="w-full text-left pl-6 pr-4 py-2 text-sm font-medium text-gray-700 hover:bg-red-100 hover:text-red-600 transition flex items-center justify-between"
                            >
                                <span class="flex items-center">
                                    <svg class="w-3 h-3 mr-2 flex-shrink-0 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                                    </svg>
                                    {{ $division->title }}
                                </span>
                                <svg 
                                    class="w-3 h-3 transition-transform flex-shrink-0 text-gray-400" 
                                    id="arrow-division-{{ $division->id }}" 
                                    fill="none" 
                                    stroke="currentColor" 
                                    viewBox="0 0 24 24"
                                    stroke-width="2"
                                >
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>
                            
                            <!-- Level 3: Items (SK, Laporan, etc) - Hidden by default -->
                            <div class="hidden bg-white" id="division-{{ $division->id }}">
                                @foreach($division->activeChildren as $item)
                                    <a 
                                        href="{{ $item->actual_url }}" 
                                        class="block pl-10 pr-4 py-2 text-sm text-gray-600 hover:bg-red-50 hover:text-red-700 transition"
                                    >
                                        {{ $item->title }}
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @else
                        <!-- Division without items - Direct link -->
                        <a 
                            href="{{ $division->actual_url }}" 
                            class="block pl-6 pr-4 py-2 text-sm text-gray-700 hover:bg-red-100 hover:text-red-600 transition bg-gray-50 border-b border-gray-100 flex items-center"
                        >
                            <svg class="w-3 h-3 mr-2 flex-shrink-0 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                            </svg>
                            {{ $division->title }}
                        </a>
                    @endif
                @endforeach
            </div>
        </div>
    @else
        <!-- Item without children - Direct link -->
        <a 
            href="{{ $child->actual_url }}" 
            class="block px-4 py-2.5 text-sm font-bold text-red-700 hover:bg-red-50 transition border-b border-gray-200"
        >
            {{ $child->title }}
        </a>
    @endif
@endforeach
