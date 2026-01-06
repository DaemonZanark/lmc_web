
<x-guest-layout bodyClass="bg-[#0E1016]">

    <x-header />

    <main class="text-white">
        {{-- HERO FULLSCREEN --}}
        <section class="relative min-h-screen flex items-center">
            <div class="absolute inset-0">
                {{-- halo coloré + texture --}}
                <div
                    class="pointer-events-none absolute -left-40 -top-40 h-96 w-96 rounded-full bg-[#F56476]/40 blur-3xl">
                </div>
                <div
                    class="pointer-events-none absolute right-0 bottom-0 h-[28rem] w-[28rem] rounded-full bg-[#008DD5]/40 blur-3xl">
                </div>
                <div class="absolute inset-0 opacity-15 mix-blend-soft-light"
                     style="background-image: radial-gradient(circle at 0 0,#EBCBC2 0,transparent 55%), radial-gradient(circle at 100% 100%,#F56476 0,transparent 55%);">
                </div>
            </div>

            <div class="relative mx-auto max-w-5xl px-4 sm:px-6 lg:px-8 py-20 lg:py-24 w-full">
                <div class="grid gap-10 lg:grid-cols-[1.3fr_1fr] items-center">
                    {{-- bloc texte principal --}}
                    <div>
                        <div
                            class="inline-flex items-center gap-2 rounded-full bg-white/5 px-3 py-1 border border-white/10 mb-4">
                            <span class="h-2 w-2 rounded-full bg-[#F56476] animate-pulse"></span>
                            <p class="text-[13px] tracking-wide">
                                Festival Cale Sons • Août 2026
                            </p>
                        </div>

                        @auth
                            <p class="text-sm text-[#EBCBC2] mb-2">
                                Heureux de te revoir, <span class="font-semibold">{{ Auth::user()->name }}</span>.
                            </p>
                        @endauth

                        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-semibold leading-tight mb-4">
                            Terres de légendes,<br class="hidden sm:block">
                            <span class="text-[#F56476]">entre racines</span> et futur.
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

                            <a href="{{ route('tickets.index') }}"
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
                                <p class="text-2xl font-semibold text-white">20+</p>
                                <p>manifestations</p>
                            </div>
                            <div>
                                <p class="text-2xl font-semibold text-white">5</p>
                                <p>sites partenaires</p>
                            </div>
                        </div>
                    </div>

                    {{-- colonne droite : carte diagonale --}}
                    <div class="relative">
                        <div class="rotate-3 rounded-3xl bg-[#373F51] shadow-xl border border-white/5 overflow-hidden">
                            <div class="h-12 bg-gradient-to-r from-[#F56476] via-[#E43F6F] to-[#008DD5]"></div>

                            <div class="px-6 py-5 space-y-4">
                                <p class="text-xs font-medium tracking-wide text-[#EBCBC2] uppercase">
                                    Aperçu de la soirée d’ouverture
                                </p>

                                <div class="space-y-3 text-sm">
                                    <div class="flex items-center justify-between">
                                        <span class="font-medium text-white">Concert • Légendes Électriques</span>
                                        <span
                                            class="rounded-full bg-[#F56476]/20 text-[#F56476] px-3 py-1 text-[11px] font-medium">
                                            Jauge 350
                                        </span>
                                    </div>
                                    <p class="text-xs text-[#EBCBC2]">
                                        Maison de la Culture • 21h00 — Immersion sonore entre mythes anciens et beats futuristes.
                                    </p>
                                </div>

                                <div class="grid grid-cols-2 gap-3 text-xs text-[#EBCBC2]">
                                    <div class="rounded-lg bg-black/20 border border-white/5 px-3 py-3">
                                        <p class="font-medium text-white mb-1">Atelier « Racines »</p>
                                        <p>Création visuelle autour des légendes locales.</p>
                                    </div>
                                    <div class="rounded-lg bg-black/20 border border-white/5 px-3 py-3">
                                        <p class="font-medium text-white mb-1">Conférence</p>
                                        <p>Entre mythologie et science‑fiction, quelles histoires pour demain ?</p>
                                    </div>
                                </div>

                                <div class="pt-3 border-t border-white/10 flex items-center justify-between text-xs">
                                    <div class="flex items-center gap-2">
                                        <span
                                            class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-[#008DD5] text-[13px]">
                                            <ion-icon name="ticket-outline"></ion-icon>
                                        </span>
                                        <p class="text-[#EBCBC2]">
                                            Réserve jusqu’à <span class="font-semibold text-white">4 places</span> par manifestation.
                                        </p>
                                    </div>

                                    <a href="{{ route('programmation.index') }}"
                                       class="hidden sm:inline-flex text-[12px] font-semibold text-[#EBCBC2] hover:text-white underline-offset-4 hover:underline">
                                        Découvrir la soirée
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- petit scroll indicator --}}
            <div
                class="absolute bottom-6 left-1/2 -translate-x-1/2 flex flex-col items-center text-[11px] text-[#EBCBC2]">
                <span class="mb-1">Faites défiler</span>
                <div class="h-8 w-4 rounded-full border border-[#EBCBC2]/60 flex items-start justify-center p-1">
                    <div class="h-2 w-1 rounded-full bg-[#EBCBC2] animate-bounce"></div>
                </div>
            </div>
        </section>

        {{-- SECTIONS SUIVANTES SUR LE MÊME FOND + HALOS --}}
        <div class="relative">
            <div class="absolute inset-0 pointer-events-none">
                {{-- halo principal rose/rouge côté gauche, qui commence déjà sous le hero --}}
                <div class="absolute -left-40 -top-24 h-96 w-96 rounded-full bg-[#F56476]/30 blur-3xl"></div>
                {{-- halo bleu côté droit --}}
                <div class="absolute right-[-6rem] top-40 h-[22rem] w-[22rem] rounded-full bg-[#008DD5]/25 blur-3xl">
                </div>
                {{-- halo doux beige au centre bas --}}
                <div
                    class="absolute left-1/2 bottom-[-4rem] -translate-x-1/2 h-[18rem] w-[18rem] rounded-full bg-[#EBCBC2]/25 blur-3xl">
                </div>

            </div>

            {{-- SECTION PROGRAMMATION À L’AFFICHE --}}
            <section class="relative py-12 sm:py-16">
                <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
                    <div class="rounded-3xl bg-[#151826]/95 border border-white/10 shadow-xl px-6 py-7 sm:px-8 sm:py-8">
                        <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
                            <div class="flex items-center gap-2">
                                <span
                                    class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-[#008DD5] text-white text-lg">
                                    <ion-icon name="calendar-outline"></ion-icon>
                                </span>
                                <div>
                                    <h2 class="text-xl sm:text-2xl font-semibold text-white">
                                        À l’affiche
                                    </h2>
                                    <p class="text-xs text-[#EBCBC2]/80">
                                        Les prochaines manifestations à ne pas manquer.
                                    </p>
                                </div>
                            </div>

                            <a href="{{ route('programmation.index') }}"
                               class="inline-flex items-center gap-1 text-xs sm:text-sm font-medium text-[#EBCBC2] hover:text-white underline-offset-4 hover:underline">
                                Toute la programmation
                                <ion-icon name="arrow-forward-outline" class="w-3.5 h-3.5"></ion-icon>
                            </a>
                        </div>

                        <div class="grid gap-5 md:grid-cols-3">
                            @forelse($featuredEvents ?? [] as $event)
                                <article
                                    class="flex flex-col rounded-2xl bg-[#1E2233]/95 border border-white/10 overflow-hidden">
                                    <div class="h-1.5 bg-gradient-to-r from-[#F56476] via-[#E43F6F] to-[#008DD5]"></div>

                                    <div class="px-4 py-4 flex-1 flex flex-col">
                                        <p class="text-[11px] font-medium text-[#EBCBC2]/90 mb-1 uppercase tracking-wide">
                                            {{ $event->type_label }}
                                        </p>

                                        <h3 class="text-sm font-semibold text-white mb-1 line-clamp-2">
                                            {{ $event->title }}
                                        </h3>

                                        <p class="text-[11px] text-[#EBCBC2]/80 mb-2">
                                            {{ $event->start_at->format('d/m • H\hi') }} • {{ $event->venue->name }}
                                        </p>

                                        <p class="text-xs text-[#EBCBC2]/80 line-clamp-3 mb-4">
                                            {{ $event->short_description }}
                                        </p>

                                        <div class="mt-auto flex items-center justify-between text-[11px]">
                                            <span class="inline-flex items-center gap-1 text-[#EBCBC2]/80">
                                                <ion-icon name="people-outline" class="w-3.5 h-3.5"></ion-icon>
                                                <span>Jauge : {{ $event->capacity }} places</span>
                                            </span>

                                            <a href="{{ route('events.show', $event) }}"
                                               class="inline-flex items-center gap-1 font-semibold text-[#008DD5] hover:text-[#5bc3ff]">
                                                Détails
                                                <ion-icon name="chevron-forward-outline" class="w-3.5 h-3.5"></ion-icon>
                                            </a>
                                        </div>
                                    </div>
                                </article>
                            @empty
                                <p class="text-sm text-[#EBCBC2]/85">
                                    La programmation détaillée sera dévoilée prochainement. Abonne‑toi pour ne rien manquer.
                                </p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </section>

            {{-- SECTION UNIVERS + SPONSORS DANS UN SEUL PANNEAU CLAIR --}}
            <section class="relative pb-16 sm:pb-20 pt-12 sm:pt-16">
                <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
                    <div
                        class="rounded-3xl bg-white/95 shadow-xl border border-[#EBCBC2]/70 px-6 py-8 sm:px-8 sm:py-10 space-y-10">

                        {{-- Univers --}}
                        <div>
                            <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
                                <h2 class="text-xl sm:text-2xl font-semibold text-[#373F51]">
                                    L’univers Cale Sons
                                </h2>
                                <span class="inline-flex items-center gap-2 text-xs text-[#373F51]/70">
                                    <ion-icon name="planet-outline" class="w-4 h-4"></ion-icon>
                                    <span>Terres de légendes • Entre racines et futur</span>
                                </span>
                            </div>

                            <div class="grid gap-5 md:grid-cols-4">
                                <div class="rounded-2xl bg-[#EBCBC2]/70 px-4 py-5">
                                    <div class="flex items-center gap-2 mb-2">
                                        <span
                                            class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-[#F56476] text-white text-lg">
                                            <ion-icon name="musical-notes-outline"></ion-icon>
                                        </span>
                                        <p class="text-sm font-semibold text-[#373F51]">Musique</p>
                                    </div>
                                    <p class="text-xs text-[#373F51]">
                                        Scènes live et artistes émergents autour des mythes et légendes.
                                    </p>
                                </div>

                                <div class="rounded-2xl bg-[#EBCBC2]/70 px-4 py-5">
                                    <div class="flex items-center gap-2 mb-2">
                                        <span
                                            class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-[#008DD5] text-white text-lg">
                                            <ion-icon name="chatbubbles-outline"></ion-icon>
                                        </span>
                                        <p class="text-sm font-semibold text-[#373F51]">Conférences</p>
                                    </div>
                                    <p class="text-xs text-[#373F51]">
                                        Rencontres et débats pour questionner les légendes d’hier et de demain.
                                    </p>
                                </div>

                                <div class="rounded-2xl bg-[#EBCBC2]/70 px-4 py-5">
                                    <div class="flex items-center gap-2 mb-2">
                                        <span
                                            class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-[#E43F6F] text-white text-lg">
                                            <ion-icon name="color-palette-outline"></ion-icon>
                                        </span>
                                        <p class="text-sm font-semibold text-[#373F51]">Ateliers</p>
                                    </div>
                                    <p class="text-xs text-[#373F51]">
                                        Création visuelle, jeux et expériences participatives.
                                    </p>
                                </div>

                                <div class="rounded-2xl bg-[#EBCBC2]/70 px-4 py-5">
                                    <div class="flex items-center gap-2 mb-2">
                                        <span
                                            class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-[#373F51] text-white text-lg">
                                            <ion-icon name="sparkles-outline"></ion-icon>
                                        </span>
                                        <p class="text-sm font-semibold text-[#373F51]">Expérience</p>
                                    </div>
                                    <p class="text-xs text-[#373F51]">
                                        Parcours entre lieux culturels, scénographie et installations immersives.
                                    </p>
                                </div>
                            </div>
                        </div>

                        {{-- séparation douce --}}
                        <div class="h-px bg-gradient-to-r from-transparent via-[#EBCBC2] to-transparent"></div>

                        {{-- Sponsors --}}
                        <div>
                            <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                                <h2 class="text-xl sm:text-2xl font-semibold text-[#373F51]">
                                    Partenaires & sponsors
                                </h2>
                                <p class="text-xs text-[#373F51]/70">
                                    Niveaux Platine, Or, Argent et Bronze avec quotas de places offerts.
                                </p>
                            </div>

                            <p class="text-sm text-[#373F51] mb-5">
                                Les partenaires soutiennent le festival et bénéficient d’une présence sur l’ensemble des supports de communication.
                            </p>

                            <div class="grid gap-4 md:grid-cols-4 text-xs text-[#373F51]">
                                <div
                                    class="h-20 rounded-xl border border-dashed border-[#373F51]/30 bg-white/80 flex flex-col items-center justify-center">
                                    <p class="font-semibold text-[#373F51] mb-1">Platine</p>
                                    <span class="text-[11px] text-[#373F51]/70">Logo sponsor</span>
                                </div>
                                <div
                                    class="h-20 rounded-xl border border-dashed border-[#373F51]/30 bg-white/80 flex flex-col items-center justify-center">
                                    <p class="font-semibold text-[#373F51] mb-1">Or</p>
                                    <span class="text-[11px] text-[#373F51]/70">Logo sponsor</span>
                                </div>
                                <div
                                    class="h-20 rounded-xl border border-dashed border-[#373F51]/30 bg-white/80 flex flex-col items-center justify-center">
                                    <p class="font-semibold text-[#373F51] mb-1">Argent</p>
                                    <span class="text-[11px] text-[#373F51]/70">Logo sponsor</span>
                                </div>
                                <div
                                    class="h-20 rounded-xl border border-dashed border-[#373F51]/30 bg-white/80 flex flex-col items-center justify-center">
                                    <p class="font-semibold text-[#373F51] mb-1">Bronze</p>
                                    <span class="text-[11px] text-[#373F51]/70">Logo sponsor</span>
                                </div>
                            </div>

                            <p class="mt-5 text-xs text-[#373F51]/80">
                                Vous souhaitez rejoindre l’aventure Cale Sons ? Contactez l’équipe pour connaître les modalités de partenariat.
                            </p>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </main>

    <x-footer />

</x-guest-layout>
