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
                    '0':   '#008DD5',
                    '0.5': '#F56476',
                    '1.0': '#EBCBC2',
                },
                barThickness: 3,
                shadowBlur: 8,
            });

            (function () {
                let timer = null;
                let startedAt = null;
                const MIN_VISIBLE = 400; // durée minimale visible en ms

                const start = () => {
                    if (timer) return;
                    startedAt = Date.now();
                    timer = setTimeout(() => {
                        topbar.show();
                    }, 150); // délai avant apparition
                };

                const stop = () => {
                    const finish = () => {
                        clearTimeout(timer);
                        timer = null;
                        topbar.hide();
                    };

                    if (!timer) {
                        // barre déjà affichée
                        const elapsed = Date.now() - (startedAt || Date.now());
                        const remaining = MIN_VISIBLE - elapsed;
                        if (remaining > 0) {
                            setTimeout(finish, remaining);
                        } else {
                            finish();
                        }
                    } else {
                        // chargement ultra rapide, la barre n'est peut‑être pas encore visible
                        clearTimeout(timer);
                        timer = null;
                        // on ne montre rien dans ce cas
                    }
                };

                window.addEventListener('load', stop);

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
