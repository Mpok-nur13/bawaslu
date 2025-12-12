<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SIPADU - Sistem Informasi Pengawasan Terpadu')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    @yield('extra-head')
    <style>
        /* Navbar Styles */
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            background: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }
        .navbar-scrolled {
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
        }
        .mobile-menu {
            display: none;
        }
        .mobile-menu.active {
            display: block;
        }
        @media (max-width: 768px) {
            .desktop-menu {
                display: none;
            }
        }
        
        /* Dropdown Menu Styles */
        .menu-dropdown {
            position: relative;
        }
        
        /* Add padding to create hover area */
        .menu-dropdown::after {
            content: '';
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            height: 0.5rem;
            background: transparent;
        }
        
        .dropdown-content {
            display: none;
            position: absolute;
            top: 100%;
            left: 0;
            margin-top: 0;
            padding-top: 0.5rem;
            min-width: 16rem;
            max-width: 20rem;
            z-index: 50;
        }
        
        .dropdown-content > div {
            background: white;
            border-radius: 0.5rem;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            border: 1px solid #e5e7eb;
            overflow: visible;
            max-height: 85vh;
            overflow-y: auto;
        }
        
        /* Wider dropdown for flat menus */
        .dropdown-content.wide > div {
            min-width: 20rem;
            max-width: 24rem;
        }
        
        .menu-dropdown:hover > .dropdown-content,
        .menu-dropdown.show > .dropdown-content {
            display: block !important;
        }
        
        .submenu-dropdown {
            position: relative;
        }
        
        /* Add padding to create hover area for nested */
        .submenu-dropdown::after {
            content: '';
            position: absolute;
            top: 0;
            left: 100%;
            width: 1rem;
            height: 100%;
            background: transparent;
            z-index: 1;
        }
        
        /* Visual separator for nested items */
        .submenu-dropdown .submenu-button {
            border-left: 3px solid transparent;
        }
        
        .submenu-dropdown:hover .submenu-button,
        .submenu-dropdown.show .submenu-button {
            border-left-color: #dc2626;
            background-color: #fef2f2;
        }
        
        .nested-dropdown {
            display: none;
            position: absolute;
            top: 0;
            left: calc(100% + 0.5rem);
            min-width: 16rem;
            max-width: 20rem;
            z-index: 52;
        }
        
        .nested-dropdown.expanded {
            display: block !important;
        }
        
        .nested-dropdown > div {
            background: white;
            border-radius: 0.5rem;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
            border: 1px solid #e5e7eb;
            border-left: 3px solid #dc2626;
            overflow: visible;
            max-height: 80vh;
            overflow-y: auto;
        }
        
        .submenu-dropdown:hover > .nested-dropdown,
        .submenu-dropdown.show > .nested-dropdown {
            display: block !important;
        }
        
        /* Ensure all nested levels work */
        .submenu-dropdown .submenu-dropdown:hover > .nested-dropdown,
        .submenu-dropdown .submenu-dropdown.show > .nested-dropdown {
            display: block !important;
        }
        
        /* Smooth transition */
        .dropdown-content,
        .nested-dropdown {
            animation: fadeIn 0.15s ease-out;
        }
        
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-5px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        /* Scrollbar styling for dropdown */
        .dropdown-content > div::-webkit-scrollbar,
        .nested-dropdown > div::-webkit-scrollbar {
            width: 6px;
        }
        
        .dropdown-content > div::-webkit-scrollbar-track,
        .nested-dropdown > div::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }
        
        .dropdown-content > div::-webkit-scrollbar-thumb,
        .nested-dropdown > div::-webkit-scrollbar-thumb {
            background: #dc2626;
            border-radius: 10px;
        }
        
        .dropdown-content > div::-webkit-scrollbar-thumb:hover,
        .nested-dropdown > div::-webkit-scrollbar-thumb:hover {
            background: #b91c1c;
        }
        
        /* Accordion Styles (for Pemilu/Pilkada) */
        .accordion-level-1 {
            background: white;
        }
        
        .accordion-level-1 button {
            background: white;
        }
        
        .accordion-level-1 button:hover {
            background: #fef2f2;
        }
        
        .accordion-level-2 {
            background: #f9fafb;
        }
        
        .accordion-level-2 button {
            background: #f9fafb;
        }
        
        .accordion-level-2 button:hover {
            background: #fee2e2;
        }
        
        /* Accordion items (level 3) */
        .accordion-level-2 .hidden {
            background: white;
        }
        
        .accordion-level-2 .hidden a {
            background: white;
        }
        
        .accordion-level-2 .hidden a:hover {
            background: #fef2f2;
        }
        
        /* Accordion arrow animation */
        .accordion-level-1 svg,
        .accordion-level-2 svg {
            transition: transform 0.3s ease;
        }
        
        /* Clean bullet points */
        .accordion-level-2 .hidden a span:first-child {
            display: inline-block;
        }
        
        /* Line clamp utility */
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .line-clamp-3 {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        
        /* Animation Styles */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .fade-in-up {
            animation: fadeInUp 0.8s ease-out forwards;
        }
        .delay-1 { animation-delay: 0.2s; opacity: 0; }
        .delay-2 { animation-delay: 0.4s; opacity: 0; }
        .delay-3 { animation-delay: 0.6s; opacity: 0; }

        /* Carousel Styles */
        .carousel-container {
            position: relative;
            width: 100%;
            height: 600px;
            overflow: hidden;
        }
        .carousel-slide {
            position: absolute;
            width: 100%;
            height: 100%;
            opacity: 0;
            transition: opacity 0.8s ease-in-out;
        }
        .carousel-slide.active {
            opacity: 1;
        }
        .carousel-slide img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .carousel-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.4);
            z-index: 10;
        }
        .carousel-content {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: 20;
            text-align: center;
            width: 90%;
            max-width: 600px;
            animation: slideIn 0.8s ease-out;
        }
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translate(-50%, -60%);
            }
            to {
                opacity: 1;
                transform: translate(-50%, -50%);
            }
        }
        .carousel-button {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            z-index: 30;
            background: rgba(255, 255, 255, 0.3);
            color: white;
            border: none;
            font-size: 30px;
            padding: 10px 20px;
            cursor: pointer;
            transition: background 0.3s ease;
            border-radius: 5px;
        }
        .carousel-button:hover {
            background: rgba(255, 255, 255, 0.6);
        }
        .carousel-button.prev {
            left: 20px;
        }
        .carousel-button.next {
            right: 20px;
        }
        .carousel-indicators {
            position: absolute;
            bottom: 30px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 30;
            display: flex;
            gap: 10px;
        }
        .carousel-indicator {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.5);
            cursor: pointer;
            transition: background 0.3s ease;
            border: 2px solid white;
        }
        .carousel-indicator.active {
            background: white;
        }

        @media (max-width: 768px) {
            .carousel-container {
                height: 400px;
            }
            .carousel-content {
                width: 95%;
            }
            .carousel-button {
                font-size: 20px;
                padding: 8px 15px;
            }
        }
    </style>
</head>
<body class="font-sans antialiased">
    <!-- Navbar -->
    <nav class="navbar">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <div class="flex items-center space-x-3">
                    <a href="/" class="flex items-center space-x-2">
                        <div class="w-10 h-10 bg-gradient-to-br from-red-600 to-red-800 rounded-lg flex items-center justify-center">
                            <span class="text-white font-bold text-xl">S</span>
                        </div>
                        <div class="hidden sm:block">
                            <span class="text-gray-800 font-bold text-lg">SIPADU</span>
                            <p class="text-xs text-gray-600">Sistem Informasi Pengawasan Terpadu</p>
                        </div>
                    </a>
                </div>

                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center space-x-8 desktop-menu">
                    @php
                        $menus = \App\Models\Menu::getTree(); // Get root menus with nested children
                    @endphp
                    
                    @foreach($menus as $menu)
                        @if($menu->is_active)
                            @if($menu->activeChildren->count() > 0)
                                <!-- Menu with Dropdown (Click/Hover Support) -->
                                <div class="relative menu-dropdown" data-menu-id="{{ $menu->id }}">
                                    <button type="button" class="menu-button text-gray-700 hover:text-red-600 font-medium transition flex items-center focus:outline-none">
                                        {{ $menu->title }}
                                        <svg class="w-4 h-4 ml-1 transition-transform" id="arrow-main-{{ $menu->id }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                        </svg>
                                    </button>
                                    <!-- Dropdown Menu -->
                                    <div class="dropdown-content" id="dropdown-{{ $menu->id }}">
                                        <div>
                                            @if(in_array(strtolower($menu->title), ['pemilu', 'pilkada']))
                                                {{-- Accordion for Pemilu and Pilkada --}}
                                                @include('components.dropdown-menu-accordion', ['children' => $menu->activeChildren])
                                            @else
                                                {{-- Regular nested dropdown for other menus --}}
                                                @include('components.dropdown-menu', ['children' => $menu->activeChildren, 'level' => 1])
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @else
                                <!-- Regular Menu -->
                                <a href="{{ $menu->actual_url }}" class="text-gray-700 hover:text-red-600 font-medium transition">
                                    {{ $menu->title }}
                                </a>
                            @endif
                        @endif
                    @endforeach
                </div>

                <!-- Auth Buttons -->
                <div class="hidden md:flex items-center space-x-4">
                    @auth
                        <a href="/dashboard" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition font-medium">
                            Dashboard
                        </a>
                    @else
                        <a href="/login" class="text-gray-700 hover:text-red-600 font-medium transition">
                            Login
                        </a>
                    @endauth
                </div>

                <!-- Mobile Menu Button -->
                <button id="mobile-menu-button" class="md:hidden text-gray-700 hover:text-red-600 focus:outline-none">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>

            <!-- Mobile Menu -->
            <div id="mobile-menu" class="mobile-menu md:hidden pb-4">
                <div class="flex flex-col space-y-3">
                    @foreach($menus as $menu)
                        @if($menu->is_active)
                            @include('components.mobile-menu-item', ['menu' => $menu, 'level' => 0])
                        @endif
                    @endforeach

                    <div class="border-t pt-3 mt-2">
                        @auth
                            <a href="/dashboard" class="block text-gray-700 hover:text-red-600 font-medium transition py-2">
                                Dashboard
                            </a>
                        @else
                            <a href="/login" class="block text-gray-700 hover:text-red-600 font-medium transition py-2">
                                Login
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Menu Toggle Scripts -->
    <script>
        // Show nested dropdown on hover
        function showNestedDropdown(menuId) {
            console.log('🟢 showNestedDropdown called for ID:', menuId);
            
            const nested = document.getElementById('nested-' + menuId);
            const arrow = document.getElementById('arrow-nested-' + menuId);
            
            console.log('Elements found:', {
                nested: !!nested,
                arrow: !!arrow
            });
            
            if (nested) {
                nested.style.display = 'block';
                nested.classList.add('expanded');
                console.log('✓ Nested dropdown displayed');
            } else {
                console.error('❌ Nested dropdown not found for ID:', menuId);
            }
            
            if (arrow) {
                arrow.style.transform = 'rotate(90deg)';
            }
        }
        
        // Hide nested dropdown on mouse leave
        function hideNestedDropdown(menuId) {
            console.log('🔴 hideNestedDropdown called for ID:', menuId);
            
            const nested = document.getElementById('nested-' + menuId);
            const arrow = document.getElementById('arrow-nested-' + menuId);
            
            if (nested) {
                nested.style.display = 'none';
                nested.classList.remove('expanded');
                
                // Hide all nested dropdowns inside
                const allNested = nested.querySelectorAll('.nested-dropdown');
                allNested.forEach(n => {
                    n.style.display = 'none';
                    n.classList.remove('expanded');
                });
                
                // Reset all nested arrows
                const allArrows = nested.querySelectorAll('[id^="arrow-nested-"]');
                allArrows.forEach(arr => {
                    arr.style.transform = 'rotate(0deg)';
                });
                
                console.log('✓ Nested dropdown hidden');
            }
            
            if (arrow) {
                arrow.style.transform = 'rotate(0deg)';
            }
        }
        
        // Toggle main menu dropdown (for desktop)
        function toggleMainMenu(menuId) {
            const menuDropdown = document.querySelector('[data-menu-id="' + menuId + '"]');
            const dropdown = document.getElementById('dropdown-' + menuId);
            const arrow = document.getElementById('arrow-main-' + menuId);
            const allMenuDropdowns = document.querySelectorAll('.menu-dropdown');
            const allDropdowns = document.querySelectorAll('.dropdown-content');
            const allArrows = document.querySelectorAll('[id^="arrow-main-"]');
            
            // Close all other dropdowns
            allMenuDropdowns.forEach(md => {
                if (md.getAttribute('data-menu-id') !== menuId.toString()) {
                    md.classList.remove('show');
                }
            });
            
            allDropdowns.forEach(dd => {
                if (dd.id !== 'dropdown-' + menuId) {
                    dd.style.display = 'none';
                    // Close all nested dropdowns inside
                    const nestedInside = dd.querySelectorAll('.submenu-dropdown');
                    nestedInside.forEach(sub => {
                        sub.classList.remove('show');
                        sub.removeAttribute('data-click-opened');
                        const nestedDd = sub.querySelector(':scope > .nested-dropdown');
                        if (nestedDd) {
                            nestedDd.classList.remove('expanded');
                            nestedDd.style.display = 'none';
                        }
                    });
                }
            });
            
            // Reset all other arrows
            allArrows.forEach(arr => {
                if (arr.id !== 'arrow-main-' + menuId) {
                    arr.style.transform = 'rotate(0deg)';
                }
            });
            
            // Toggle current dropdown
            if (menuDropdown.classList.contains('show')) {
                menuDropdown.classList.remove('show');
                dropdown.style.display = 'none';
                arrow.style.transform = 'rotate(0deg)';
                
                // Close all nested dropdowns
                const allNested = dropdown.querySelectorAll('.submenu-dropdown');
                allNested.forEach(sub => {
                    sub.classList.remove('show');
                    sub.removeAttribute('data-click-opened');
                    const nestedDd = sub.querySelector(':scope > .nested-dropdown');
                    if (nestedDd) {
                        nestedDd.classList.remove('expanded');
                        nestedDd.style.display = 'none';
                    }
                    const subId = sub.getAttribute('data-submenu-id');
                    const subArrow = subId ? document.getElementById('arrow-nested-' + subId) : null;
                    if (subArrow) subArrow.style.transform = 'rotate(0deg)';
                });
            } else {
                menuDropdown.classList.add('show');
                dropdown.style.display = 'block';
                dropdown.style.visibility = 'visible';
                arrow.style.transform = 'rotate(180deg)';
                
                console.log('Opening main menu:', menuId);
                // Note: Nested menus will expand on click/hover, not auto-expand
            }
        }
        
        // Function to expand all nested dropdowns recursively
        function expandAllNested(container) {
            if (!container) {
                console.error('Container not found');
                return;
            }
            
            const allSubmenuDropdowns = container.querySelectorAll('.submenu-dropdown');
            
            console.log('Expanding nested menus, found:', allSubmenuDropdowns.length);
            
            allSubmenuDropdowns.forEach((sub, index) => {
                const nestedDd = sub.querySelector(':scope > .nested-dropdown');
                const subId = sub.getAttribute('data-submenu-id');
                const subArrow = subId ? document.getElementById('arrow-nested-' + subId) : null;
                
                if (nestedDd) {
                    // Add classes for expansion
                    sub.classList.add('show');
                    sub.setAttribute('data-click-opened', 'true');
                    nestedDd.classList.add('expanded');
                    
                    if (subArrow) {
                        subArrow.style.transform = 'rotate(90deg)';
                    }
                    
                    console.log(`✓ Expanded submenu ${index + 1}/${allSubmenuDropdowns.length}:`, subId);
                } else {
                    console.log(`✗ No nested dropdown for submenu ${index + 1}:`, subId);
                }
            });
            
            console.log('✓ Expansion complete. Total expanded:', allSubmenuDropdowns.length);
        }
        
        // Toggle nested menu dropdown (for desktop submenu)
        function toggleNestedMenu(menuId, event) {
            event.stopPropagation(); // Prevent event bubbling
            event.preventDefault(); // Prevent default action
            
            console.log('🔵 Toggle nested menu:', menuId);
            
            const submenuDropdown = document.querySelector('[data-submenu-id="' + menuId + '"]');
            const nestedDropdown = document.getElementById('nested-' + menuId);
            const arrow = document.getElementById('arrow-nested-' + menuId);
            
            console.log('Elements found:', {
                submenuDropdown: !!submenuDropdown,
                nestedDropdown: !!nestedDropdown,
                arrow: !!arrow
            });
            
            if (!submenuDropdown || !nestedDropdown) {
                console.error('❌ Elements not found for menu:', menuId);
                return;
            }
            
            // Close all other nested dropdowns at the same level
            const parentDropdown = submenuDropdown.closest('.dropdown-content, .nested-dropdown');
            if (parentDropdown) {
                const siblings = parentDropdown.querySelectorAll(':scope > div > .submenu-dropdown');
                siblings.forEach(sibling => {
                    if (sibling !== submenuDropdown) {
                        sibling.classList.remove('show');
                        sibling.removeAttribute('data-click-opened');
                        const siblingNested = sibling.querySelector(':scope > .nested-dropdown');
                        if (siblingNested) siblingNested.style.display = 'none';
                        const siblingId = sibling.getAttribute('data-submenu-id');
                        const siblingArrow = siblingId ? document.getElementById('arrow-nested-' + siblingId) : null;
                        if (siblingArrow) siblingArrow.style.transform = 'rotate(0deg)';
                    }
                });
            }
            
            // Toggle current nested dropdown
            const isOpen = submenuDropdown.classList.contains('show') && submenuDropdown.hasAttribute('data-click-opened');
            
            if (isOpen) {
                console.log('🔴 Closing nested menu:', menuId);
                submenuDropdown.classList.remove('show');
                submenuDropdown.removeAttribute('data-click-opened');
                nestedDropdown.classList.remove('expanded');
                nestedDropdown.style.display = 'none';
                if (arrow) arrow.style.transform = 'rotate(0deg)';
            } else {
                console.log('🟢 Opening nested menu:', menuId);
                submenuDropdown.classList.add('show');
                submenuDropdown.setAttribute('data-click-opened', 'true');
                nestedDropdown.classList.add('expanded');
                nestedDropdown.style.display = 'block';
                if (arrow) arrow.style.transform = 'rotate(90deg)';
                
                console.log('✓ Nested menu opened. Display:', nestedDropdown.style.display);
            }
        }
        
        // Toggle accordion (for multi-level accordion in Pemilu/Pilkada)
        function toggleAccordion(accordionId) {
            const section = document.getElementById(accordionId);
            const arrowId = 'arrow-' + accordionId;
            const arrow = document.getElementById(arrowId);
            
            if (!section) return;
            
            if (section.classList.contains('hidden')) {
                // Open this section
                section.classList.remove('hidden');
                if (arrow) arrow.style.transform = 'rotate(180deg)';
            } else {
                // Close this section and all nested sections
                section.classList.add('hidden');
                if (arrow) arrow.style.transform = 'rotate(0deg)';
                
                // Close all nested accordions inside
                const nestedSections = section.querySelectorAll('[id^="year-"], [id^="division-"]');
                nestedSections.forEach(nested => {
                    nested.classList.add('hidden');
                    const nestedId = nested.id;
                    const nestedArrow = document.getElementById('arrow-' + nestedId);
                    if (nestedArrow) nestedArrow.style.transform = 'rotate(0deg)';
                });
            }
        }
        
        // Toggle flat section (for collapsible groups in flat dropdown)
        function toggleFlatSection(sectionId) {
            const section = document.getElementById('flat-section-' + sectionId);
            const arrow = document.getElementById('arrow-flat-' + sectionId);
            
            if (!section || !arrow) return;
            
            if (section.classList.contains('hidden')) {
                section.classList.remove('hidden');
                arrow.style.transform = 'rotate(180deg)';
            } else {
                section.classList.add('hidden');
                arrow.style.transform = 'rotate(0deg)';
            }
        }
        
        // Toggle submenu in mobile
        function toggleSubmenu(menuId) {
            const submenu = document.getElementById('submenu-' + menuId);
            const arrow = document.getElementById('arrow-' + menuId);
            
            if (submenu.classList.contains('hidden')) {
                submenu.classList.remove('hidden');
                arrow.style.transform = 'rotate(180deg)';
            } else {
                submenu.classList.add('hidden');
                arrow.style.transform = 'rotate(0deg)';
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            const mobileMenuButton = document.getElementById('mobile-menu-button');
            const mobileMenu = document.getElementById('mobile-menu');
            const navbar = document.querySelector('.navbar');

            // Toggle mobile menu
            if (mobileMenuButton) {
                mobileMenuButton.addEventListener('click', function() {
                    mobileMenu.classList.toggle('active');
                    const svg = this.querySelector('svg');
                    if (mobileMenu.classList.contains('active')) {
                        svg.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>';
                    } else {
                        svg.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>';
                    }
                });
            }

            // Navbar scroll effect
            window.addEventListener('scroll', function() {
                if (window.scrollY > 50) {
                    navbar.classList.add('navbar-scrolled');
                } else {
                    navbar.classList.remove('navbar-scrolled');
                }
            });

            // Desktop Menu Dropdown (Pure Hover Only) - Simple cascade
            const menuDropdowns = document.querySelectorAll('.menu-dropdown');
            
            menuDropdowns.forEach(dropdown => {
                const content = dropdown.querySelector(':scope > .dropdown-content');
                const menuId = dropdown.getAttribute('data-menu-id');
                const arrow = document.getElementById('arrow-main-' + menuId);
                
                // Hover to show
                dropdown.addEventListener('mouseenter', function() {
                    if (content) {
                        content.style.display = 'block';
                        if (arrow) arrow.style.transform = 'rotate(180deg)';
                    }
                });
                
                // Hover out to hide
                dropdown.addEventListener('mouseleave', function() {
                    if (content) {
                        content.style.display = 'none';
                        if (arrow) arrow.style.transform = 'rotate(0deg)';
                        
                        // Hide all nested dropdowns
                        const allNested = content.querySelectorAll('.nested-dropdown');
                        allNested.forEach(nested => {
                            nested.classList.remove('expanded');
                            nested.style.display = 'none';
                        });
                        
                        // Reset all nested arrows
                        const allArrows = content.querySelectorAll('[id^="arrow-nested-"]');
                        allArrows.forEach(arr => {
                            arr.style.transform = 'rotate(0deg)';
                        });
                    }
                });
            });

        });
    </script>

    @stack('extra-scripts')
</body>
</html>
