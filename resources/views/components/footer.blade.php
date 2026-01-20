@php
    // Récupère depuis le cache ou la DB si pas en cache
    $themeActuel = Cache::remember('theme_actuel', 3600, function () {
        return \App\Models\ThemeFestival::where('annee', now()->year)->first();
    });
    $themeAc = $themeActuel ? ($themeActuel->libelletheme . ' • ' . $themeActuel->annee) : 'Festival Cale Sons';
@endphp

<footer class="relative mt-10 bg-[rgba(55,63,81,0.7)] text-[#EBCBC2] w-full">
    {{-- halos très légers pour rappeler la home --}}
    <div class="pointer-events-none absolute inset-0 overflow-hidden">
        <div class="absolute -left-32 -top-10 h-40 w-40 rounded-full bg-[#F56476]/18 blur-3xl"></div>
        <div class="absolute right-[-4rem] bottom-[-4rem] h-44 w-44 rounded-full bg-[#008DD5]/18 blur-3xl"></div>
    </div>

    <div class="relative mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 py-6 sm:py-7">
        <div class="flex flex-col gap-6 md:flex-row md:items-center md:justify-between">

            {{-- Bloc gauche : logo + navigation --}}
            <div class="flex flex-col gap-3">
                <div class="flex items-center gap-2">
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-[#F56476] text-white">
                        <ion-icon name="musical-notes-outline"></ion-icon>
                    </span>
                    <p class="text-sm font-semibold text-white tracking-wide">
                        Festival Cale Sons
                    </p>
                </div>

                <nav class="flex flex-wrap items-center gap-4 text-[12px] sm:text-[13px]">
                    <a href="{{ url('/') }}" class="hover:text-white transition">Accueil</a>
                    <a href="{{ route('programmation.index') }}" class="hover:text-white transition">Programmation</a>
                    <a href="{{ route('tickets.index') }}" class="hover:text-white transition">Billetterie</a>
                    <a href="{{ route('about') }}" class="hover:text-white transition">Infos pratiques</a>
                    <a href="{{ route('CGU') }}" class="hover:text-white transition">CGU</a>
                    <a href="{{ route('contact') }}" class="hover:text-white transition">Contact</a>
                </nav>
            </div>

            {{-- Bloc droit : réseaux + tagline --}}
            <div class="flex flex-col items-start md:items-end gap-3">
                <div class="flex items-center gap-3 text-lg">
                    <a href="#" class="text-[#EBCBC2]/80 hover:text-white transition">
                        <ion-icon name="logo-facebook"></ion-icon>
                    </a>
                    <a href="#" class="text-[#EBCBC2]/80 hover:text-white transition">
                        <ion-icon name="logo-instagram"></ion-icon>
                    </a>
                    <a href="#" class="text-[#EBCBC2]/80 hover:text-white transition">
                        <ion-icon name="logo-twitter"></ion-icon>
                    </a>
                    <a href="#" class="text-[#EBCBC2]/80 hover:text-white transition">
                        <ion-icon name="logo-youtube"></ion-icon>
                    </a>
                </div>

                <p class="text-[11px] text-[#EBCBC2]/70 text-left md:text-right">
                    {{ $themeAc }}
                </p>
            </div>
        </div>
    </div>
</footer>
