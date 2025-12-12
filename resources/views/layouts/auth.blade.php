<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SIPADU - Sistem Informasi Pengawasan Terpadu')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    @yield('extra-head')
    <style>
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
    </style>
</head>
<body class="font-sans antialiased bg-gray-50">
    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    @stack('extra-scripts')
</body>
</html>
