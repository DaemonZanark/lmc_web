@props([
    'bodyClass' => 'bg-gray-100',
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
        <script src="https://unpkg.com/topbar@1.0.1/topbar.min.js"></script>
        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])


    </head>
    <body class="biz-udpgothic antialiased {{ $bodyClass }}">

        <div class="min-h-screen">
            {{--   --}}
            <!-- Header -->
            <x-header :login-url="route('dashboard')"/>

            <!-- Page Heading -->
            @isset($header)
                <header class=" shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main class="min-h-screen ">
                {{ $slot }}
            </main>

            <x-footer />
        </div>


        <script>
            topbar.config({
                barColors: {
                    '0':   '#008DD5', // bleu
                    '0.5': '#F56476', // rose
                    '1.0': '#EBCBC2', // beige
                },
                barThickness: 3,
                shadowBlur: 8,
            });

            (function () {
                let timer = null;

                const start = () => {
                    if (timer) return;
                    timer = setTimeout(() => {
                        topbar.show();
                    }, 200); // évite le flash sur les pages instantanées
                };

                const stop = () => {
                    if (!timer) {
                        // si déjà visible (navigation longue), on cache direct
                        topbar.hide();
                        return;
                    }
                    clearTimeout(timer);
                    timer = null;
                    topbar.hide();
                };

                // Quand la page est complètement chargée
                window.addEventListener('load', stop);

                // Navigation via clic sur lien
                document.addEventListener('click', (e) => {
                    const link = e.target.closest('a');
                    if (!link) return;

                    const sameHost   = link.hostname === window.location.hostname;
                    const href       = link.getAttribute('href') || '';
                    const isAnchor   = href.startsWith('#');
                    const isJsLink   = href.startsWith('javascript:');
                    const hasTarget  = !!link.target && link.target !== '_self';

                    if (sameHost && !isAnchor && !isJsLink && !hasTarget) {
                        start();
                    }
                });

                // Retour arrière (page depuis cache)
                window.addEventListener('pageshow', (event) => {
                    if (event.persisted) {
                        stop();
                    }
                });
            })();
        </script>
        @stack('scripts')
    </body>
</html>
