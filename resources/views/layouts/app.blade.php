@props([
    'bodyClass' => 'bg-gray-100', // classe optionnelle
])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full overflow-x-hidden">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=BIZ+UDPGothic&display=swap" rel="stylesheet">
        <!-- Icon -->
        <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
        <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/lipis/flag-icons@7.2.3/css/flag-icons.min.css">
        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])


    </head>
    <body class="biz-udpgothic antialiased {{ $bodyClass }}">
        @hasSection('without-loader')
        @else
            <x-loader />
        @endif
        <div class="min-h-screen bg-gray-100">
            {{--   --}}
            <!-- Header -->
            <x-header :login-url="route('dashboard')"/>

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main class="min-h-screen">
                {{ $slot }}
            </main>

            <x-footer />
        </div>

        <script>
            window.addEventListener('load', function () {
                const loader = document.getElementById('loader');
                if (loader) {
                    setTimeout(() => loader.classList.add('hidden'), 120);
                }
            });
        
            document.addEventListener('click', function (e) {
                const link = e.target.closest('a');
                if (!link) return;
                const sameHost = link.hostname === window.location.hostname;
                const isAnchor = link.getAttribute('href')?.startsWith('#');
                if (sameHost && !link.target && !isAnchor) {
                    const loader = document.getElementById('loader');
                    if (loader) loader.classList.remove('hidden');
                }
            });
        </script>
    </body>
</html>
