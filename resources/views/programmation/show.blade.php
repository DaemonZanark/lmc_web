<x-guest-layout bodyClass="bg-[#0E1016]">
    <main class="min-h-screen text-white">
        {{-- Hero avec halo --}}
        <section class="relative py-16">
            <div class="absolute inset-0 pointer-events-none">
                <div class="absolute top-0 left-1/3 w-96 h-96 bg-[#008DD5]/20 rounded-full blur-3xl"></div>
                <div class="absolute top-1/4 right-1/4 w-80 h-80 bg-[#E43F6F]/15 rounded-full blur-3xl"></div>
            </div>

            <div class="container mx-auto px-4 relative z-10">
                <a href="{{ route('programmation.index') }}"
                   class="inline-flex items-center gap-2 text-sm text-[#008DD5] hover:text-[#F56476] transition mb-6">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Retour à la programmation
                </a>
            </div>
        </section>

        <section class="pb-24">
            <div class="container mx-auto px-4">
                <div class="max-w-5xl mx-auto">
                    {{-- Header --}}
                    <div class="mb-12">
                        @php
                            $type = '';
                            $color = '';
                            if ($manifestation->concert) {
                                $type = 'Concert';
                                $color = 'bg-[#E43F6F]';
                            } elseif ($manifestation->atelier) {
                                $type = 'Atelier';
                                $color = 'bg-[#F56476]';
                            } elseif ($manifestation->conference) {
                                $type = 'Conférence';
                                $color = 'bg-[#008DD5]';
                            } elseif ($manifestation->exposition) {
                                $type = 'Exposition';
                                $color = 'bg-[#EBCBC2]';
                            }
                        @endphp

                        <div class="flex flex-wrap items-center gap-3 mb-4">
                            <span class="inline-block px-4 py-1.5 rounded-full text-sm font-semibold {{ $color }} text-white">
                                {{ $type }}
                            </span>
                            @if(!$manifestation->payante)
                                <span class="inline-block px-4 py-1.5 rounded-full text-sm font-semibold bg-green-600/20 text-green-400 border border-green-600/30">
                                    Gratuit
                                </span>
                            @endif
                            @if($manifestation->theme)
                                <span class="inline-block px-4 py-1.5 rounded-full text-sm font-semibold bg-white/5 text-[#008DD5] border border-white/10">
                                    {{ $manifestation->theme->libelletheme }}
                                </span>
                            @endif
                        </div>

                        <h1 class="text-4xl md:text-5xl font-bold mb-4">
                            {{ $manifestation->nom }}
                        </h1>

                        @if($manifestation->resume)
                            <p class="text-xl text-white/70 leading-relaxed">
                                {{ $manifestation->resume }}
                            </p>
                        @endif
                    </div>

                    {{-- Infos pratiques --}}
                    <div class="grid md:grid-cols-2 gap-6 mb-12">
                        {{-- Date et lieu --}}
                        <div class="bg-[#1B1F2A]/60 backdrop-blur-sm rounded-2xl border border-white/5 p-6">
                            <h2 class="text-xl font-bold mb-4 flex items-center gap-2">
                                <svg class="w-6 h-6 text-[#008DD5]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Informations pratiques
                            </h2>
                            <div class="space-y-4">
                                <div class="flex items-start gap-3">
                                    <svg class="w-5 h-5 text-[#008DD5] mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    <div>
                                        <p class="font-semibold">Date</p>
                                        <p class="text-white/70">
                                            {{ $manifestation->datedebut?->format('d/m/Y à H:i') }}
                                            @if($manifestation->datefin)
                                                <br>au {{ $manifestation->datefin?->format('d/m/Y à H:i') }}
                                            @endif
                                        </p>
                                    </div>
                                </div>

                                @if($manifestation->lieu)
                                    <div class="flex items-start gap-3">
                                        <svg class="w-5 h-5 text-[#008DD5] mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        </svg>
                                        <div>
                                            <p class="font-semibold">Lieu</p>
                                            <p class="text-white/70">{{ $manifestation->lieu->nom }}</p>
                                            @if($manifestation->lieu->adresse)
                                                <p class="text-sm text-white/50">{{ $manifestation->lieu->adresse }}</p>
                                            @endif
                                        </div>
                                    </div>
                                @endif

                                @if($manifestation->concert && $manifestation->concert->duree)
                                    <div class="flex items-start gap-3">
                                        <svg class="w-5 h-5 text-[#008DD5] mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        <div>
                                            <p class="font-semibold">Durée</p>
                                            <p class="text-white/70">{{ $manifestation->concert->duree }} minutes</p>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>

                        {{-- Capacité et places --}}
                        <div class="bg-[#1B1F2A]/60 backdrop-blur-sm rounded-2xl border border-white/5 p-6">
                            <h2 class="text-xl font-bold mb-4 flex items-center gap-2">
                                <svg class="w-6 h-6 text-[#008DD5]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                                Capacité
                            </h2>
                            <div class="space-y-4">
                                <div>
                                    <p class="text-sm text-white/60 mb-2">Capacité maximale</p>
                                    <p class="text-3xl font-bold">{{ $manifestation->capacitemax }}</p>
                                </div>
                                @if($manifestation->placerestante !== null)
                                    <div>
                                        <p class="text-sm text-white/60 mb-2">Places restantes</p>
                                        <div class="flex items-baseline gap-2">
                                            <p class="text-3xl font-bold text-[#008DD5]">{{ $manifestation->placerestante }}</p>
                                            @php
                                                $pourcentage = ($manifestation->placerestante / $manifestation->capacitemax) * 100;
                                            @endphp
                                            @if($pourcentage < 20)
                                                <span class="text-sm text-red-400">Presque complet !</span>
                                            @elseif($pourcentage < 50)
                                                <span class="text-sm text-orange-400">Plus que quelques places</span>
                                            @endif
                                        </div>
                                        <div class="mt-3 h-2 bg-white/10 rounded-full overflow-hidden">
                                            <div class="h-full bg-gradient-to-r from-[#008DD5] to-[#E43F6F] transition-all"
                                                 style="width: {{ $pourcentage }}%"></div>
                                        </div>
                                    </div>
                                @endif

                                @if(!empty($manifestation->typePublics) && $manifestation->typePublics->count() > 0)
                                    <div>
                                        <p class="text-sm text-white/60 mb-2">Public visé</p>
                                        <div class="flex flex-wrap gap-2">
                                            @foreach($manifestation->typePublics as $public)
                                                <span class="px-3 py-1 rounded-full text-xs bg-white/5 border border-white/10">
                                                    {{ $public->libelletype }}
                                                    @if($public->agemin || $public->agemax)
                                                        ({{ $public->agemin ?? '0' }}-{{ $public->agemax ?? '∞' }} ans)
                                                    @endif
                                                </span>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Description complète --}}
                    @if($manifestation->description)
                        <div class="bg-[#1B1F2A]/60 backdrop-blur-sm rounded-2xl border border-white/5 p-8 mb-12">
                            <h2 class="text-2xl font-bold mb-4">Description</h2>
                            <div class="prose prose-invert max-w-none">
                                <p class="text-white/80 leading-relaxed whitespace-pre-line">{{ $manifestation->description }}</p>
                            </div>
                        </div>
                    @endif

                    {{-- Artistes (pour concerts et expositions) --}}
                    @if($manifestation->concert && $manifestation->concert->artistes && $manifestation->concert->artistes->count() > 0)
                        <div class="bg-[#1B1F2A]/60 backdrop-blur-sm rounded-2xl border border-white/5 p-8 mb-12">
                            <h2 class="text-2xl font-bold mb-6 flex items-center gap-2">
                                <svg class="w-6 h-6 text-[#E43F6F]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3"/>
                                </svg>
                                Artistes
                            </h2>
                            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
                                @foreach($manifestation->concert->artistes as $artiste)
                                    <div class="flex items-center gap-3 p-4 bg-white/5 rounded-lg border border-white/10">
                                        <div class="w-12 h-12 rounded-full bg-gradient-to-br from-[#008DD5] to-[#E43F6F] flex items-center justify-center text-lg font-bold">
                                            {{ substr($artiste->nom, 0, 1) }}
                                        </div>
                                        <div>
                                            <p class="font-semibold">{{ $artiste->nom }}</p>
                                            @if($artiste->prenom)
                                                <p class="text-sm text-white/60">{{ $artiste->prenom }}</p>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Artistes pour expositions --}}
                    @if($manifestation->exposition && $manifestation->exposition->artistes && $manifestation->exposition->artistes->count() > 0)
                        <div class="bg-[#1B1F2A]/60 backdrop-blur-sm rounded-2xl border border-white/5 p-8 mb-12">
                            <h2 class="text-2xl font-bold mb-6 flex items-center gap-2">
                                <svg class="w-6 h-6 text-[#EBCBC2]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                Artistes exposants
                            </h2>
                            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
                                @foreach($manifestation->exposition->artistes as $artiste)
                                    <div class="flex items-center gap-3 p-4 bg-white/5 rounded-lg border border-white/10">
                                        <div class="w-12 h-12 rounded-full bg-gradient-to-br from-[#EBCBC2] to-[#F56476] flex items-center justify-center text-lg font-bold text-[#373F51]">
                                            {{ substr($artiste->nom, 0, 1) }}
                                        </div>
                                        <div>
                                            <p class="font-semibold">{{ $artiste->nom }}</p>
                                            @if($artiste->prenom)
                                                <p class="text-sm text-white/60">{{ $artiste->prenom }}</p>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                    
                    {{-- Animateurs (pour ateliers) --}}
                    @if($manifestation->atelier && $manifestation->atelier->seance_ateliers && $manifestation->atelier->seance_ateliers->count() > 0)
                        @php
                            // Récupère tous les animateurs uniques de toutes les séances
                            $animateurs = collect();
                            foreach($manifestation->atelier->seance_ateliers as $seance) {
                                foreach($seance->animers as $animer) {
                                    if($animer->animateur) {
                                        $animateurs->push($animer->animateur);
                                    }
                                }
                            }
                            $animateurs = $animateurs->unique('iduser');
                        @endphp
                        
                        @if($animateurs->count() > 0)
                            <div class="bg-[#1B1F2A]/60 backdrop-blur-sm rounded-2xl border border-white/5 p-8 mb-12">
                                <h2 class="text-2xl font-bold mb-6 flex items-center gap-2">
                                    <svg class="w-6 h-6 text-[#F56476]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                                    </svg>
                                    Animateurs
                                </h2>
                                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
                                    @foreach($animateurs as $animateur)
                                        <div class="flex items-center gap-3 p-4 bg-white/5 rounded-lg border border-white/10">
                                            <div class="w-12 h-12 rounded-full bg-gradient-to-br from-[#F56476] to-[#E43F6F] flex items-center justify-center text-lg font-bold">
                                                {{ substr($animateur->nom, 0, 1) }}
                                            </div>
                                            <div>
                                                <p class="font-semibold">{{ $animateur->nom }} {{ $animateur->prenom }}</p>
                                                @if($animateur->description)
                                                    <p class="text-xs text-white/60 mt-1 line-clamp-2">{{ $animateur->description }}</p>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    @endif


                    {{-- Intervenants (pour conférences) --}}
                    @if($manifestation->conference && $manifestation->conference->intervenants && $manifestation->conference->intervenants->count() > 0)
                        <div class="bg-[#1B1F2A]/60 backdrop-blur-sm rounded-2xl border border-white/5 p-8 mb-12">
                            <h2 class="text-2xl font-bold mb-6 flex items-center gap-2">
                                <svg class="w-6 h-6 text-[#008DD5]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                                Intervenants
                            </h2>
                            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
                                @foreach($manifestation->conference->intervenants as $intervenant)
                                    <div class="p-4 bg-white/5 rounded-lg border border-white/10">
                                        <p class="font-semibold">{{ $intervenant->nom }} {{ $intervenant->prenom }}</p>
                                        @if($intervenant->biographie)
                                            <p class="text-sm text-white/60 mt-2 line-clamp-3">{{ $intervenant->biographie }}</p>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Séances (pour ateliers) --}}
                    @if($manifestation->atelier && $manifestation->atelier->seances && $manifestation->atelier->seances->count() > 0)
                        <div class="bg-[#1B1F2A]/60 backdrop-blur-sm rounded-2xl border border-white/5 p-8 mb-12">
                            <h2 class="text-2xl font-bold mb-6 flex items-center gap-2">
                                <svg class="w-6 h-6 text-[#F56476]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                Séances disponibles
                            </h2>
                            <div class="space-y-3">
                                @foreach($manifestation->atelier->seances as $seance)
                                    <div class="flex items-center justify-between p-4 bg-white/5 rounded-lg border border-white/10 hover:border-[#F56476]/50 transition">
                                        <div>
                                            <p class="font-semibold">{{ $seance->dateseance?->format('d/m/Y à H:i') }}</p>
                                            <p class="text-sm text-white/60">Capacité : {{ $seance->capacite }} personnes</p>
                                        </div>
                                        @if($seance->capacite > 0)
                                            <span class="px-3 py-1 rounded-full text-xs bg-green-600/20 text-green-400 border border-green-600/30">
                                                Disponible
                                            </span>
                                        @else
                                            <span class="px-3 py-1 rounded-full text-xs bg-red-600/20 text-red-400 border border-red-600/30">
                                                Complet
                                            </span>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Niveau requis (pour ateliers) --}}
                    @if($manifestation->atelier && $manifestation->atelier->niveaurequis)
                        <div class="bg-[#1B1F2A]/60 backdrop-blur-sm rounded-2xl border border-white/5 p-6 mb-12">
                            <h3 class="font-semibold mb-2 flex items-center gap-2">
                                <svg class="w-5 h-5 text-[#F56476]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                </svg>
                                Niveau requis
                            </h3>
                            <p class="text-white/70">{{ $manifestation->atelier->niveaurequis }}</p>
                        </div>
                    @endif

                    {{-- Sujet (pour conférences) --}}
                    @if($manifestation->conference && $manifestation->conference->sujet)
                        <div class="bg-[#1B1F2A]/60 backdrop-blur-sm rounded-2xl border border-white/5 p-6 mb-12">
                            <h3 class="font-semibold mb-2 flex items-center gap-2">
                                <svg class="w-5 h-5 text-[#008DD5]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/>
                                </svg>
                                Sujet de la conférence
                            </h3>
                            <p class="text-white/70">{{ $manifestation->conference->sujet }}</p>
                        </div>
                    @endif

                    {{-- Thème exposition --}}
                    @if($manifestation->exposition && $manifestation->exposition->theme)
                        <div class="bg-[#1B1F2A]/60 backdrop-blur-sm rounded-2xl border border-white/5 p-6 mb-12">
                            <h3 class="font-semibold mb-2 flex items-center gap-2">
                                <svg class="w-5 h-5 text-[#EBCBC2]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/>
                                </svg>
                                Thème de l'exposition
                            </h3>
                            <p class="text-white/70">{{ $manifestation->exposition->theme }}</p>
                        </div>
                    @endif

                    {{-- Avis --}}
                    @if($manifestation->avis)
                        <div class="bg-[#1B1F2A]/60 backdrop-blur-sm rounded-2xl border border-white/5 p-8 mb-12">
                            <h2 class="text-2xl font-bold mb-6 flex items-center gap-2">
                                <svg class="w-6 h-6 text-[#F56476]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                                </svg>
                                Avis des participants
                            </h2>
                            <div class="space-y-4">
                                @foreach($manifestation->avis as $avis)
                                    <div class="p-4 bg-white/5 rounded-lg border border-white/10">
                                        <div class="flex items-center justify-between mb-2">
                                            <div class="flex items-center gap-2">
                                                @for($i = 1; $i <= 5; $i++)
                                                    <svg class="w-4 h-4 {{ $i <= $avis->note ? 'text-yellow-400' : 'text-white/20' }}" fill="currentColor" viewBox="0 0 20 20">
                                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                                    </svg>
                                                @endfor
                                            </div>
                                            <span class="text-xs text-white/50">{{ $avis->dateavis?->format('d/m/Y') }}</span>
                                        </div>
                                        @if($avis->commentaire)
                                            <p class="text-sm text-white/70">{{ $avis->commentaire }}</p>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Bouton de réservation --}}
                    <div class="bg-gradient-to-r from-[#008DD5]/10 to-[#E43F6F]/10 rounded-2xl border border-white/10 p-8 text-center">
                        <h3 class="text-2xl font-bold mb-4">Intéressé par cet événement ?</h3>
                        <p class="text-white/70 mb-6">
                            @if($manifestation->placerestante && $manifestation->placerestante > 0)
                                Il reste {{ $manifestation->placerestante }} places disponibles.
                            @elseif($manifestation->placerestante === 0)
                                Malheureusement, cet événement est complet.
                            @else
                                Réservez votre place dès maintenant !
                            @endif
                        </p>
                        @auth
                            @if($manifestation->placerestante && $manifestation->placerestante > 0)
                                <a href="#" 
                                   class="inline-flex items-center gap-2 px-8 py-4 bg-gradient-to-r from-[#008DD5] to-[#E43F6F] rounded-full text-white font-semibold hover:scale-105 transition-transform shadow-lg shadow-[#008DD5]/30">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    Réserver maintenant
                                </a>
                            @else
                                <button disabled 
                                        class="inline-flex items-center gap-2 px-8 py-4 bg-white/10 rounded-full text-white/50 font-semibold cursor-not-allowed">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                    Événement complet
                                </button>
                            @endif
                        @else
                            <div class="space-y-3">
                                <p class="text-sm text-white/60">Vous devez être connecté pour réserver</p>
                                <div class="flex flex-wrap justify-center gap-3">
                                    <a href="{{ route('login') }}" 
                                       class="inline-flex items-center gap-2 px-6 py-3 bg-[#008DD5] rounded-full text-white font-semibold hover:bg-[#008DD5]/80 transition shadow-lg shadow-[#008DD5]/30">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                                        </svg>
                                        Se connecter
                                    </a>
                                    <a href="{{ route('register') }}" 
                                       class="inline-flex items-center gap-2 px-6 py-3 border border-white/20 rounded-full text-white font-semibold hover:border-[#008DD5] hover:text-[#008DD5] transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                                        </svg>
                                        Créer un compte
                                    </a>
                                </div>
                            </div>
                        @endauth
                    </div>
                </div>
            </div>
        </section>
    </main>
</x-guest-layout>
