<x-guest-layout bodyClass="bg-[#0E1016]">
    <main class="text-white">
        {{-- HERO FULLSCREEN --}}
        <section class="relative min-h-screen flex items-center">
            <div class="absolute inset-0">
                {{-- halo coloré + texture --}}
                <div class="pointer-events-none absolute -left-40 -top-40 h-96 w-96 rounded-full bg-[#F56476]/50 blur-3xl"></div>
                <div class="pointer-events-none absolute right-0 bottom-0 h-[28rem] w-[28rem] rounded-full bg-[#008DD5]/50 blur-3xl"></div>
                <div class="absolute inset-0 opacity-15 mix-blend-soft-light"
                    style="background-image: radial-gradient(circle at 0 0,#EBCBC2 0,transparent 55%), radial-gradient(circle at 100% 100%,#F56476 0,transparent 55%);"></div>
            </div>

            <div class="relative mx-36 max-w-fit px-4 sm:px-6 lg:px-8 py-20 lg:py-24 w-full">
                <div class="grid gap-12 lg:grid-cols-[1.3fr_1fr] items-center">
                    {{-- bloc texte principal --}}
                    <div>
                        <div class="inline-flex items-center gap-2 rounded-full bg-white/5 px-3 py-1 border border-white/10 mb-4">
                            <span class="h-2 w-2 rounded-full bg-[#F56476] animate-pulse"></span>
                            <p class="text-[13px] tracking-wide">
                                Festival Cale Son • Août {{ $themeActuel?->annee ?? now()->year }}
                            </p>
                        </div>

                        @auth
                            <p class="text-sm text-[#EBCBC2] mb-2">
                                Heureux de te revoir, <span class="font-semibold">{{ Auth::user()->name }}</span>.
                            </p>
                        @endauth

                        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-semibold leading-tight mb-4">
                            @if($themeActuel)
                                <span class="text-[#F56476]">{{ $themeActuel->libelletheme }}</span><br class="hidden sm:block">
                            @else
                                Terres de légendes,<br class="hidden sm:block">
                                <span class="text-[#F56476]">entre racines</span> et futur.
                            @endif

                        </h1>

                        <p class="text-sm sm:text-base text-[#EBCBC2] max-w-xl mb-6">
                            4 jours de concerts, expositions, conférences et ateliers dans les lieux emblématiques de la ville.
                            Découvre la programmation et réserve tes billets en quelques clics.
                        </p>

                        <div class="flex flex-wrap items-center gap-3 mb-6">
                            <a href="{{ route('programmation.index') }}"
                            class="inline-flex items-center justify-center rounded-full bg-[#008DD5] px-6 py-2.5 text-sm font-medium text-white shadow hover:bg-[#0074af] transition">
                                Voir la programmation
                            </a>

                            <a href="{{route('panier.index')}}"
                            class="inline-flex items-center justify-center rounded-full border border-[#F56476] px-6 py-2.5 text-sm font-medium text-[#F56476] hover:bg-[#F56476] hover:text-white transition">
                                Billetterie
                            </a>

                            <div class="flex items-center gap-2 text-[13px] text-[#EBCBC2]">
                                <ion-icon name="qr-code-outline" class="w-4 h-4"></ion-icon>
                                <span>Billets dématérialisés & QR code</span>
                            </div>
                        </div>

                        {{-- mini stats --}}
                        <div class="flex flex-wrap gap-6 text-sm text-[#EBCBC2]">
                            <div>
                                <p class="text-2xl font-semibold text-white">4</p>
                                <p>jours de festival</p>
                            </div>
                            <div>
                                <p class="text-2xl font-semibold text-white">{{ $lesManifs->count() }}+</p>
                                <p>manifestations</p>
                            </div>
                            <div>
                                <p class="text-2xl font-semibold text-white">{{ $sponsors->count() }}</p>
                                <p>sites partenaires</p>
                            </div>
                        </div>
                    </div>

                    {{-- colonne droite : carte soirée d'ouverture dynamique --}}
                    @if($concertOuverture)
                        <div class="relative">
                            <div class="rotate-3 rounded-3xl bg-[#373F51] shadow-xl border border-white/5 h-auto overflow-hidden">
                                <div class="h-12 bg-gradient-to-r from-[#F56476] via-[#E43F6F] to-[#008DD5]"></div>

                                <div class="px-6 py-5 space-y-4">
                                    <p class="text-xs font-medium tracking-wide text-[#EBCBC2] uppercase">
                                        Aperçu de la soirée d'ouverture
                                    </p>

                                    <div class="space-y-3 text-sm">
                                        <div class="flex items-center space-x-0 justify-between">
                                            <span class="font-medium text-white">
                                                @if($concertOuverture->concert)
                                                    Concert • {{ $concertOuverture->nom }}
                                                @elseif($concertOuverture->atelier)
                                                    Atelier • {{ $concertOuverture->nom }}
                                                @elseif($concertOuverture->conference)
                                                    Conférence • {{ $concertOuverture->nom }}
                                                @else
                                                    {{ $concertOuverture->nom }}
                                                @endif
                                            </span>
                                            <span class="rounded-full text-center   bg-[#F56476]/20 text-[#F56476] px-2 py-1 text-[11px] font-medium">
                                                Jauge {{ $concertOuverture->capacitemax }}
                                            </span>
                                        </div>
                                        <p class="text-xs text-[#EBCBC2]">
                                            {{ $concertOuverture->lieux->nom ?? 'Lieu à confirmer' }} •
                                            {{ $concertOuverture->datedebut?->format('H\hi') }} —
                                            {{ $concertOuverture->resume ?? 'Immersion sonore entre mythes anciens et beats futuristes.' }}
                                        </p>
                                    </div>

                                    {{-- Artistes si concert --}}
                                    @if($concertOuverture->concert && $concertOuverture->concert->artistes && $concertOuverture->concert->artistes->count() > 0)
                                        <div class="flex flex-wrap gap-2 text-xs text-[#EBCBC2]">
                                            @foreach($concertOuverture->concert->artistes->take(2) as $artiste)
                                                <div class="rounded-lg bg-black/20 border border-white/5 px-3 py-3">
                                                    <p class="font-medium text-white mb-1">{{ $artiste->nom }}</p>
                                                    <p>{{ $artiste->nomdartiste ?? 'Artiste' }}</p>
                                                </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <div class="grid grid-cols-2 gap-3 text-xs text-[#EBCBC2]">
                                            <div class="rounded-lg bg-black/20 border border-white/5 px-3 py-3">
                                                <p class="font-medium text-white mb-1">{{ $concertOuverture->theme_festival?->libelletheme ?? 'Thème' }}</p>
                                                <p>{{ $concertOuverture->description ?? 'À découvrir' }}</p>
                                            </div>
                                        </div>
                                    @endif

                                    <div class="pt-3 border-t border-white/10 flex items-center justify-between text-xs">
                                        <div class="flex items-center gap-2">
                                            <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-[#008DD5] text-[13px]">
                                                <ion-icon name="ticket-outline"></ion-icon>
                                            </span>
                                            <p class="text-[#EBCBC2]">
                                                Réserve jusqu'à <span class="font-semibold text-white">4 places</span> par manifestation.
                                            </p>
                                        </div>

                                        <a href="{{ route('programmation.show', $concertOuverture) }}"
                                        class="hidden sm:inline-flex text-[12px] font-semibold text-[#EBCBC2] hover:text-white underline-offset-4 hover:underline">
                                            Découvrir la soirée
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            {{-- petit scroll indicator --}}
            <div class="absolute bottom-6 left-1/2 -translate-x-1/2 flex flex-col items-center text-[11px] text-[#EBCBC2]">
                <span class="mb-1">Faites défiler</span>
                <div class="h-8 w-4 rounded-full border border-[#EBCBC2]/60 flex items-start justify-center p-1">
                    <div class="h-2 w-1 rounded-full bg-[#EBCBC2] animate-bounce"></div>
                </div>
            </div>
        </section>



        <div class="relative">
            <div class="absolute inset-0 pointer-events-none">
                <div class="absolute -left-40 -top-24 h-96 w-96 rounded-full bg-[#F56476]/30 blur-3xl"></div>
                <div class="absolute right-[-6rem] top-40 h-[22rem] w-[22rem] rounded-full bg-[#008DD5]/25 blur-3xl">
                </div>
                <div class="absolute left-1/2 bottom-[-4rem] -translate-x-1/2 h-[18rem] w-[18rem] rounded-full bg-[#EBCBC2]/25 blur-3xl">
                </div>
            </div>


            <section id="programmation" class="py-24 relative ">

                <div class="absolute inset-0 pointer-events-none">
                    <div class="absolute top-1/4 right-1/3 w-96 h-96 bg-[#E43F6F]/15 rounded-full blur-3xl"></div>
                    <div class="absolute bottom-1/4 left-1/4 w-80 h-80 bg-[#008DD5]/15 rounded-full blur-3xl"></div>
                </div>

                <div class="container mx-auto px-4 relative z-10">

                    <div class="text-center mb-16">
                        <h2 class="text-4xl md:text-5xl font-bold mb-4 bg-gradient-to-r from-[#008DD5] via-[#F56476] to-[#E43F6F] bg-clip-text text-transparent">
                            Programmation
                        </h2>
                        <p class="text-lg text-white/70 max-w-2xl mx-auto">
                            Découvrez les prochains événements du festival
                        </p>
                    </div>

                    @if($manifestations && $manifestations->count() > 0)

                        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3 mb-12">
                            @foreach($manifestations as $manifestation)
                                <x-manifestation-card :manifestation="$manifestation" />
                            @endforeach
                        </div>

                        <div class="text-center">
                            <a href="{{ route('programmation.index') }}"
                            class="inline-flex items-center gap-2 px-8 py-4 bg-gradient-to-r from-[#008DD5] to-[#E43F6F] rounded-full text-white font-semibold hover:scale-105 transition-transform shadow-lg shadow-[#008DD5]/30">
                                Voir toute la programmation
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                                </svg>
                            </a>
                        </div>
                    @else
                        <div class="text-center py-16">
                            <p class="text-xl text-white/50 mb-8">La programmation sera bientôt disponible !</p>
                            <a href="{{ route('programmation.index') }}"
                            class="inline-flex items-center gap-2 px-6 py-3 border border-[#008DD5] rounded-full text-[#008DD5] font-semibold hover:bg-[#008DD5] hover:text-white transition">
                                Suivre les actualités
                            </a>
                        </div>
                    @endif
                </div>
            </section>

            <div class="relative">
                <div class="absolute inset-0 pointer-events-none">

                    <div class="absolute -left-40 -top-24 h-96 w-96 rounded-full bg-[#F56476]/30 blur-3xl"></div>

                    <div class="absolute right-[-6rem] top-40 h-[22rem] w-[22rem] rounded-full bg-[#008DD5]/25 blur-3xl"></div>

                    <div class="absolute left-1/2 bottom-[-4rem] -translate-x-1/2 h-[18rem] w-[18rem] rounded-full bg-[#EBCBC2]/25 blur-3xl"></div>
                </div>


                {{-- SECTION UNIVERS + SPONSORS DANS UN SEUL PANNEAU --}}
                <section class="relative pb-16 sm:pb-20 pt-12 sm:pt-16">
                    <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
                        <div class="rounded-3xl bg-white/95 shadow-xl border border-white/40 px-6 py-8 sm:px-8 sm:py-10 space-y-10">

                            {{-- Univers --}}
                            <div>
                                <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
                                    <h2 class="text-xl sm:text-2xl font-bold bg-gradient-to-r from-[#008DD5] via-[#F56476] to-[#E43F6F] bg-clip-text text-transparent">
                                        L’univers Cale Son
                                    </h2>
                                    <span class="inline-flex items-center gap-2 text-xs text-[#111827]/70">
                                        <ion-icon name="planet-outline" class="w-4 h-4"></ion-icon>
                                        <span>Terres de légendes • Entre racines et futur</span>
                                    </span>
                                </div>

                                <div class="grid gap-5 md:grid-cols-4">
                                    <div class="rounded-2xl bg-[#EBCBC2]/70 px-4 py-5">
                                        <div class="flex items-center gap-2 mb-2">
                                            <span class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-[#F56476] text-white text-lg">
                                                <ion-icon name="musical-notes-outline"></ion-icon>
                                            </span>
                                            <p class="text-sm font-semibold text-[#111827]">Musique</p>
                                        </div>
                                        <p class="text-xs text-[#111827]/80">
                                            Scènes live et artistes émergents autour des mythes et légendes.
                                        </p>
                                    </div>

                                    <div class="rounded-2xl bg-[#EBCBC2]/70 px-4 py-5">
                                        <div class="flex items-center gap-2 mb-2">
                                            <span class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-[#008DD5] text-white text-lg">
                                                <ion-icon name="chatbubbles-outline"></ion-icon>
                                            </span>
                                            <p class="text-sm font-semibold text-[#111827]">Conférences</p>
                                        </div>
                                        <p class="text-xs text-[#111827]/80">
                                            Rencontres et débats pour questionner les légendes d’hier et de demain.
                                        </p>
                                    </div>

                                    <div class="rounded-2xl bg-[#EBCBC2]/70 px-4 py-5">
                                        <div class="flex items-center gap-2 mb-2">
                                            <span class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-[#E43F6F] text-white text-lg">
                                                <ion-icon name="color-palette-outline"></ion-icon>
                                            </span>
                                            <p class="text-sm font-semibold text-[#111827]">Ateliers</p>
                                        </div>
                                        <p class="text-xs text-[#111827]/80">
                                            Création visuelle, jeux et expériences participatives.
                                        </p>
                                    </div>

                                    <div class="rounded-2xl bg-[#EBCBC2]/70 px-4 py-5">
                                        <div class="flex items-center gap-2 mb-2">
                                            <span class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-[#373F51] text-white text-lg">
                                                <ion-icon name="sparkles-outline"></ion-icon>
                                            </span>
                                            <p class="text-sm font-semibold text-[#111827]">Expérience</p>
                                        </div>
                                        <p class="text-xs text-[#111827]/80">
                                            Parcours entre lieux culturels, scénographie et installations immersives.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            {{-- séparation douce --}}
                            <div class="h-px bg-gradient-to-r from-transparent via-[#EBCBC2] to-transparent"></div>

                            {{-- Sponsors --}}
                            @php
                                $rankBadgeMap = [
                                    'Platine'  => 'assets/img/platinum_rank.png',
                                    'Or'       => 'assets/img/gold_rank.png',
                                    'Argent'   => 'assets/img/silver_rank.png',
                                    'Bronze'   => 'assets/img/bronze_rank.png',
                                    'Unranked' => 'assets/img/unranked_rank.png',
                                ];
                            @endphp

                            <div
                                class="mt-4"
                                x-data="{
                                    interval: null,
                                    start() {
                                        this.interval = setInterval(() => {
                                            const track = this.$refs.track;
                                            if (!track) return;

                                            const cardWidth = track.firstElementChild
                                                ? track.firstElementChild.getBoundingClientRect().width + 24 // + gap
                                                : 320;

                                            const maxScroll = track.scrollWidth - track.clientWidth;

                                            if (track.scrollLeft + cardWidth >= maxScroll - 5) {
                                                track.scrollTo({ left: 0, behavior: 'smooth' });
                                            } else {
                                                track.scrollBy({ left: cardWidth, behavior: 'smooth' });
                                            }
                                        }, 3500);
                                    },
                                    stop() {
                                        if (this.interval) {
                                            clearInterval(this.interval);
                                            this.interval = null;
                                        }
                                    }
                                }"
                                x-init="start()"
                                @mouseenter="stop()"
                                @mouseleave="start()">
                                <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
                                    <div>
                                        <h2 class="text-xl sm:text-2xl font-bold bg-gradient-to-r from-[#008DD5] via-[#F56476] to-[#E43F6F] bg-clip-text text-transparent">
                                            Partenaires & sponsors
                                        </h2>
                                        <p class="text-xs sm:text-sm text-[#111827]/70">
                                            Les entreprises qui soutiennent le festival Cale Son.
                                        </p>
                                    </div>

                                    @if($sponsors->isNotEmpty())
                                        <div class="flex items-center gap-2 text-[11px] font-medium text-[#111827]/70">
                                            <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-[#008DD5]/10 text-[#008DD5]">
                                                <ion-icon name="trophy-outline" class="w-3 h-3"></ion-icon>
                                            </span>
                                            <span>{{ $sponsors->count() }} sponsor{{ $sponsors->count() > 1 ? 's' : '' }} engagés</span>
                                        </div>
                                    @endif
                                </div>

                                @if($sponsors->isEmpty())
                                    <p class="text-sm text-[#111827]/70">
                                        Les premiers partenaires seront bientôt annoncés.
                                    </p>
                                @else
                                    <div class="relative">
                                        <div class="pointer-events-none absolute inset-0">
                                            <div class="absolute top-1/3 right-10 w-64 h-64 bg-[#E43F6F]/10 rounded-full blur-3xl"></div>
                                            <div class="absolute bottom-0 left-10 w-56 h-56 bg-[#008DD5]/10 rounded-full blur-3xl"></div>
                                        </div>

                                        <div
                                            x-ref="track"
                                            class="relative z-10 flex gap-5 overflow-x-auto pb-2 scrollbar-thin scrollbar-thumb-[#EBCBC2]/80 scrollbar-track-transparent"
                                        >
                                            @foreach($sponsors as $sponsor)
                                                @php
                                                    $rang = $sponsor->rangs_sponsor?->libellerang ?? 'Unranked';
                                                    $badgePath = $rankBadgeMap[$rang] ?? $rankBadgeMap['Unranked'];
                                                @endphp

                                                    <article class="min-w-[260px] max-w-xs flex-shrink-0">
                                                        <div class="h-full rounded-2xl bg-[#0E1016] text-white shadow-xl border border-white/10 overflow-hidden flex flex-col">
                                                            {{-- bandeau haut gradient --}}
                                                            <div class="h-1.5 bg-gradient-to-r from-[#008DD5] via-[#F56476] to-[#E43F6F]"></div>

                                                            <div class="p-4 sm:p-5 flex-1 flex flex-col gap-3">
                                                                <div class="flex items-start justify-between gap-3">
                                                                    <div class="flex items-center gap-3">
                                                                        <img
                                                                            src="{{ asset($badgePath) }}"
                                                                            alt="Badge {{ $rang }}"
                                                                            class="h-10 w-10 object-contain drop-shadow"
                                                                        >
                                                                        <div>
                                                                            <h3 class="text-sm sm:text-base font-semibold">
                                                                                {{ $sponsor->nomsponsor }}
                                                                            </h3>
                                                                            <p class="text-[11px] text-white/60">
                                                                                Rang {{ strtolower($rang) }}
                                                                            </p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </article>
                                                @endforeach
                                        </div>
                                    </div>
                                @endif
                                <p class="mt-5 text-xs text-[#111827]/80">
                                    Vous souhaitez rejoindre l’aventure Cale Son ? Contactez l’équipe pour connaître les modalités de partenariat.
                                </p>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </main>
</x-guest-layout>
