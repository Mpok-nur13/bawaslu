{{-- 
    CONTOH IMPLEMENTASI MENU DI FRONTEND
    File ini adalah contoh, bukan file yang digunakan langsung
--}}

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contoh Menu Bertingkat</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        /* Basic Menu Styling */
        .navbar {
            background: #1f2937;
            padding: 1rem 0;
        }
        
        .menu-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1rem;
        }
        
        .main-menu {
            display: flex;
            list-style: none;
            margin: 0;
            padding: 0;
            gap: 0.5rem;
        }
        
        .menu-item {
            position: relative;
        }
        
        .menu-link {
            display: flex;
            align-items: center;
            padding: 0.75rem 1rem;
            color: white;
            text-decoration: none;
            border-radius: 0.375rem;
            transition: all 0.3s;
        }
        
        .menu-link:hover {
            background: rgba(255, 255, 255, 0.1);
        }
        
        .menu-link.active {
            background: #dc2626;
        }
        
        /* Submenu Styling */
        .submenu {
            display: none;
            position: absolute;
            top: 100%;
            left: 0;
            background: white;
            border-radius: 0.5rem;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            min-width: 200px;
            list-style: none;
            padding: 0.5rem 0;
            margin: 0.5rem 0 0 0;
            z-index: 1000;
        }
        
        .menu-item:hover > .submenu {
            display: block;
        }
        
        .submenu .menu-link {
            color: #1f2937;
            padding: 0.5rem 1rem;
        }
        
        .submenu .menu-link:hover {
            background: #f3f4f6;
        }
        
        /* Nested Submenu (Level 2+) */
        .submenu .submenu {
            top: 0;
            left: 100%;
            margin: 0 0 0 0.5rem;
        }
        
        /* Mobile Menu */
        @media (max-width: 768px) {
            .main-menu {
                flex-direction: column;
            }
            
            .submenu {
                position: static;
                display: none;
                box-shadow: none;
                background: #f9fafb;
                margin: 0;
                padding-left: 1rem;
            }
            
            .menu-item.open > .submenu {
                display: block;
            }
        }
    </style>
</head>
<body>
    <!-- NAVBAR WITH NESTED MENU -->
    <nav class="navbar">
        <div class="menu-container">
            @php
                // Get root menus with all nested children
                $menus = App\Models\Menu::getTree();
            @endphp
            
            <ul class="main-menu">
                @include('components.nested-menu', ['menus' => $menus, 'level' => 0])
            </ul>
        </div>
    </nav>

    <!-- CONTENT -->
    <main class="container mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold mb-4">Contoh Menu Bertingkat</h1>
        
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 mb-8">
            <h2 class="text-xl font-semibold mb-3">Struktur Menu Saat Ini:</h2>
            <pre class="bg-white p-4 rounded border overflow-x-auto">{{ displayMenuTree($menus) }}</pre>
        </div>

        <div class="grid md:grid-cols-2 gap-6">
            <!-- Example 1: Simple Dropdown -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold mb-3">Contoh 1: Dropdown Menu</h3>
                <p class="text-gray-600 mb-4">Hover pada menu untuk melihat submenu</p>
                <div class="bg-gray-100 p-4 rounded">
                    <code class="text-sm">
                        Menu Utama<br>
                        &nbsp;&nbsp;→ Submenu 1<br>
                        &nbsp;&nbsp;→ Submenu 2<br>
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;→ Sub-submenu 1<br>
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;→ Sub-submenu 2
                    </code>
                </div>
            </div>

            <!-- Example 2: Mobile Menu -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold mb-3">Contoh 2: Mobile Menu</h3>
                <p class="text-gray-600 mb-4">Klik untuk expand/collapse submenu</p>
                <div class="bg-gray-100 p-4 rounded">
                    <code class="text-sm">
                        ▼ Menu Utama<br>
                        &nbsp;&nbsp;• Submenu 1<br>
                        &nbsp;&nbsp;▼ Submenu 2<br>
                        &nbsp;&nbsp;&nbsp;&nbsp;• Sub-submenu 1<br>
                        &nbsp;&nbsp;&nbsp;&nbsp;• Sub-submenu 2
                    </code>
                </div>
            </div>
        </div>
    </main>

    <!-- MOBILE MENU TOGGLE SCRIPT -->
    <script>
        // Mobile menu toggle
        document.addEventListener('DOMContentLoaded', function() {
            if (window.innerWidth <= 768) {
                document.querySelectorAll('.has-submenu > .menu-link').forEach(link => {
                    link.addEventListener('click', function(e) {
                        e.preventDefault();
                        this.parentElement.classList.toggle('open');
                    });
                });
            }
        });
    </script>

    @php
    // Helper function to display menu tree
    function displayMenuTree($menus, $indent = '') {
        $output = '';
        foreach ($menus as $menu) {
            if ($menu->is_active) {
                $output .= $indent . '├── ' . $menu->title . "\n";
                if ($menu->activeChildren->count() > 0) {
                    $output .= displayMenuTree($menu->activeChildren, $indent . '│   ');
                }
            }
        }
        return $output;
    }
    @endphp
</body>
</html>
