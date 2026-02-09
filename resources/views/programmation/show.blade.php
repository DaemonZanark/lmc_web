<x-guest-layout bodyClass="bg-[#0E1016]">
    <main class="min-h-screen text-white">


        <section class="relative h-[320px] md:h-[420px] lg:h-[480px] w-full ">
            @if($manifestation->afficheurl)
                <img
                    src="{{ $manifestation->afficheurl }}"
                    alt="Affiche {{ $manifestation->nom }}"
                    class="absolute inset-0 w-full h-full object-cover"
                >
            @else
                <div class="absolute inset-0 bg-gradient-to-br from-[#0E1016] via-[#1a1020] to-[#0E1016]"></div>
            @endif

            <div class="absolute inset-0 bg-gradient-to-b from-black/20 via-black/70 to-[#0E1016]"></div>
            <div class="absolute inset-0 pointer-events-none">
                <div class="absolute -top-10 left-1/4 w-[420px] h-[420px] bg-[#008DD5]/25 rounded-full blur-3xl"></div>
                <div class="absolute top-1/3 right-1/5 w-[360px] h-[360px] bg-[#E43F6F]/20 rounded-full blur-3xl"></div>
            </div>

            <div class="relative z-10">
                <div class="container mx-auto px-4 pt-4 md:pt-6 flex items-center justify-between gap-4">
                    <a href="{{ route('programmation.index') }}"
                       class="inline-flex items-center gap-2 font-semibold text-4xl md:text-sm text-[#4cc9ff] hover:text-[#F56476] transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        Retour à la programmation
                    </a>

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
                            $color = 'bg-[#EBCBC2] text-[#1F2933]';
                        }
                    @endphp
                </div>
            </div>
        </section>


        <section class="relative pb-24">
            <div class="container mx-auto px-4">
                <div class="max-w-5xl mx-auto -mt-16 md:-mt-24 space-y-10">


                    <div class="bg-[#0E1016]/80 backdrop-blur-xl border border-white/10 rounded-3xl p-6 md:p-8 shadow-2xl shadow-black/60">
                        <div class="flex flex-wrap items-center gap-3 mb-4">
                            @if($type)
                                <span class="inline-block px-4 py-1.5 rounded-full text-xs md:text-sm font-semibold {{ $color }} text-white">
                                    {{ $type }}
                                </span>
                            @endif

                            @if(!$manifestation->payante)
                                <span class="inline-block px-4 py-1.5 rounded-full text-xs md:text-sm font-semibold bg-green-500/20 text-green-300 border border-green-500/40">
                                    Gratuit
                                </span>
                            @endif

                            @if($manifestation->theme)
                                <span class="inline-block px-4 py-1.5 rounded-full text-xs md:text-sm font-semibold bg-black/40 text-[#93c5fd] border border-white/10">
                                    {{ $manifestation->theme->libelletheme }}
                                </span>
                            @endif
                        </div>

                        <h1 class="text-3xl md:text-4xl lg:text-5xl font-bold mb-3">
                            {{ $manifestation->nom }}
                        </h1>

                        @if($manifestation->resume)
                            <p class="text-sm md:text-lg text-white/80 leading-relaxed max-w-3xl">
                                {{ $manifestation->resume }}
                            </p>
                        @endif

                        <div class="mt-5 flex flex-wrap gap-x-6 gap-y-2 text-xs md:text-sm text-white/70">
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-[#008DD5]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <span>
                                    {{ $manifestation->datedebut?->format('d/m/Y à H:i') }}
                                    @if($manifestation->datefin)
                                        – {{ $manifestation->datefin?->format('d/m/Y à H:i') }}
                                    @endif
                                </span>
                            </div>

                            @if($manifestation->lieux)
                                <div class="flex items-center gap-2">
                                    <svg class="w-4 h-4 text-[#F56476]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    </svg>
                                    <span>{{ $manifestation->lieux->nom }}</span>
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- Infos pratiques + capacité --}}
                    <div class="grid md:grid-cols-2 gap-6">
                        {{-- Informations pratiques --}}
                        <div class="bg-[#1B1F2A]/70 backdrop-blur-md rounded-2xl border border-white/10 p-6 shadow-xl shadow-black/40">
                            <h2 class="text-xl font-bold mb-4 flex items-center gap-2">
                                <svg class="w-6 h-6 text-[#008DD5]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Informations pratiques
                            </h2>
                            <div class="space-y-4">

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

                                @else
                                    <div class="flex items-center flex-col">
                                        <div class="mt-20">
                                            <p class="text-gray-500 font-semibold text-xl">A venir...</p>
                                        </div>
                                    </div>

                                @endif

                            </div>
                        </div>

                        <div class="bg-[#1B1F2A]/70 backdrop-blur-md rounded-2xl border border-white/10 p-6 shadow-xl shadow-black/40">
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

                                @if($manifestation->visers && $manifestation->visers->count() > 0)
                                    <div>
                                        <p class="text-sm text-white/60 mb-2">Public visé</p>
                                        <div class="flex flex-wrap gap-2">
                                            @foreach($manifestation->visers as $viser)
                                                @if ($viser->type_public)
                                                    <span class="px-3 py-1 rounded-full text-xs bg-white/5 border border-white/10">
                                                        {{ $viser->type_public->libelletype }}
                                                    </span>
                                                @endif

                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Description --}}
                    @if($manifestation->description)
                        <div class="bg-[#1B1F2A]/70 backdrop-blur-md rounded-2xl border border-white/10 p-8 shadow-xl shadow-black/40">
                            <h2 class="text-2xl font-bold mb-4">Description</h2>
                            <p class="text-white/80 leading-relaxed whitespace-pre-line">
                                {{ $manifestation->description }}
                            </p>
                        </div>
                    @endif

                    @if($manifestation->concert && $manifestation->concert->artistes && $manifestation->concert->artistes->count() > 0)
                        <div class="bg-[#1B1F2A]/70 backdrop-blur-md rounded-2xl border border-white/10 p-8 shadow-xl shadow-black/40">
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


                    @if($manifestation->exposition && $manifestation->exposition->artistes && $manifestation->exposition->artistes->count() > 0)
                        <div class="bg-[#1B1F2A]/70 backdrop-blur-md rounded-2xl border border-white/10 p-8 shadow-xl shadow-black/40">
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


                    @if($manifestation->atelier && $manifestation->atelier->seance_ateliers && $manifestation->atelier->seance_ateliers->count() > 0)
                        @php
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
                            <div class="bg-[#1B1F2A]/70 backdrop-blur-md rounded-2xl border border-white/10 p-8 shadow-xl shadow-black/40">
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


                    @if($manifestation->conference && $manifestation->conference->intervenants && $manifestation->conference->intervenants->count() > 0)
                        <div class="bg-[#1B1F2A]/70 backdrop-blur-md rounded-2xl border border-white/10 p-8 shadow-xl shadow-black/40">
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

                    @if($manifestation->atelier && $manifestation->atelier->seances && $manifestation->atelier->seances->count() > 0)
                        <div class="bg-[#1B1F2A]/70 backdrop-blur-md rounded-2xl border border-white/10 p-8 shadow-xl shadow-black/40">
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


                    @if($manifestation->conference && $manifestation->conference->sujet)
                        <div class="bg-[#1B1F2A]/70 backdrop-blur-md rounded-2xl border border-white/10 p-6 shadow-xl shadow-black/40">
                            <h3 class="font-semibold mb-2 flex items-center gap-2">
                                <svg class="w-5 h-5 text-[#008DD5]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/>
                                </svg>
                                Sujet de la conférence
                            </h3>
                            <p class="text-white/70">{{ $manifestation->conference->sujet }}</p>
                        </div>
                    @endif

                    @if($manifestation)
                        @php
                            $avisCollection = $manifestation->avis ?? collect();
                            $nbAvis = $avisCollection->count();
                            $moyenne = $nbAvis > 0 ? round($avisCollection->avg('note'), 1) : null;
                        @endphp

                        <div class="bg-[#1B1F2A]/70 backdrop-blur-md rounded-2xl border border-white/10 p-8 shadow-xl shadow-black/40">
                            <h2 class="text-2xl font-bold mb-6 flex items-center gap-2">
                                <svg class="w-6 h-6 text-[#F56476]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118L2.98 8.72c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                                </svg>
                                Avis des participants
                            </h2>

                            {{-- résumé --}}
                            <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
                                @if($moyenne)
                                    <div class="flex items-center gap-3">
                                        <div class="flex items-center gap-1">
                                            @for($i = 1; $i <= 5; $i++)
                                                <svg class="w-5 h-5 {{ $i <= floor($moyenne) ? 'text-yellow-400' : 'text-white/20' }}" fill="currentColor" viewBox="0 0 20 20">
                                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                                </svg>
                                            @endfor
                                        </div>
                                        <div>
                                            <p class="text-lg font-semibold">{{ $moyenne }}/5</p>
                                            <p class="text-xs text-white/60">{{ $nbAvis }} avis</p>
                                        </div>
                                    </div>
                                @else
                                    <p class="text-sm text-white/60">
                                        Aucun avis pour le moment. Soyez le premier à donner votre ressenti !
                                    </p>
                                @endif
                            </div>

                            {{-- liste des avis --}}
                            @if($nbAvis > 0)
                                <div class="space-y-4 mb-8">
                                    @foreach($avisCollection as $avis)
                                        <div class="p-4 bg-white/5 rounded-lg border border-white/10">
                                            <div class="flex items-center gap-2">
                                                @php
                                                    $user = $avis->user;
                                                    $photoUrl = $user?->profile_photo
                                                        ? asset('storage/'.$user->profile_photo)
                                                        : null;
                                                @endphp

                                                <div class="flex items-center gap-2">
                                                    @if($photoUrl)
                                                        <img
                                                            src="{{ $photoUrl }}"
                                                            alt="Avatar {{ $user->name ?? 'Utilisateur' }}"
                                                            class="h-8 w-8 rounded-full object-cover border border-white/20"
                                                        >
                                                    @else
                                                        <div class="h-8 w-8 rounded-full bg-gradient-to-br from-[#008DD5] to-[#F56476] flex items-center justify-center text-xs font-bold">
                                                            {{ strtoupper(substr($user->name ?? 'U', 0, 1)) }}
                                                        </div>
                                                    @endif

                                                    <div>
                                                        <p class="text-sm font-semibold">
                                                            {{ $user->name ?? 'Utilisateur' }}
                                                        </p>
                                                        <div class="flex items-center gap-1">
                                                            @for($i = 1; $i <= 5; $i++)
                                                                <svg class="w-3.5 h-3.5 {{ $i <= $avis->note ? 'text-yellow-400' : 'text-white/20' }}" fill="currentColor" viewBox="0 0 20 20">
                                                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                                                </svg>
                                                            @endfor
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @if($avis->commentaire)
                                                <p class="text-sm text-white/70">
                                                    {{ $avis->commentaire }}
                                                </p>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            {{-- formulaire --}}
                            @auth
                                @php
                                    $dejaAvis = $avisCollection->where('iduser', auth()->id())->isNotEmpty();
                                @endphp

                                @if(!$dejaAvis)
                                    @if(session('success'))
                                        <div class="mb-4 rounded-lg bg-green-500/10 border border-green-500/40 px-4 py-3 text-sm text-green-200">
                                            {{ session('success') }}
                                        </div>
                                    @endif
                                    @if(session('error'))
                                        <div class="mb-4 rounded-lg bg-red-500/10 border border-red-500/40 px-4 py-3 text-sm text-red-200">
                                            {{ session('error') }}
                                        </div>
                                    @endif

                                    <form action="{{ route('programmation.avis.store', $manifestation) }}" method="POST" class="space-y-4">
                                        @csrf

                                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                                            <label class="text-sm font-semibold flex items-center gap-2">
                                                Votre note
                                                <span class="text-xs text-white/50">(1 à 5)</span>
                                            </label>

                                            <div class="flex items-center gap-2">
                                                @for($i = 1; $i <= 5; $i++)
                                                    <button type="button"
                                                            class="note-star w-8 h-8 flex items-center justify-center rounded-full border border-white/10 bg-white/5 text-white/60 hover:bg-yellow-400/20 hover:text-yellow-400 transition"
                                                            data-value="{{ $i }}">
                                                        <svg class="w-4 h-4 pointer-events-none" fill="currentColor" viewBox="0 0 20 20">
                                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                                        </svg>
                                                    </button>
                                                @endfor
                                            </div>
                                        </div>

                                        <input type="hidden" name="note" id="note-input" value="{{ old('note', 5) }}">
                                        @error('note')
                                        <p class="text-xs text-red-300 mt-1">{{ $message }}</p>
                                        @enderror

                                        <div>
                                            <label for="commentaire" class="text-sm font-semibold block mb-2">
                                                Votre avis (optionnel)
                                            </label>
                                            <textarea
                                                id="commentaire"
                                                name="commentaire"
                                                rows="4"
                                                class="w-full rounded-2xl border border:white/10 bg-black/30 px-4 py-3 text-sm text-white placeholder-white/40 focus:outline-none focus:ring-2 focus:ring-[#008DD5] focus:border-transparent"
                                                placeholder="Parlez-nous de votre expérience pendant cet événement…"
                                            >{{ old('commentaire') }}</textarea>
                                            @error('commentaire')
                                            <p class="text-xs text-red-300 mt-1">{{ $message }}</p>
                                            @enderror
                                        </div>

                                        <div class="flex justify-end">
                                            <button
                                                type="submit"
                                                class="inline-flex items-center gap-2 px-6 py-2.5 bg-gradient-to-r from-[#008DD5] to-[#F56476] rounded-full text-sm font-semibold text-white shadow-lg shadow-[#008DD5]/30 hover:scale-105 transition-transform"
                                            >
                                                Envoyer mon avis
                                            </button>
                                        </div>
                                    </form>

                                    <script>
                                        document.addEventListener('DOMContentLoaded', () => {
                                            const buttons = document.querySelectorAll('.note-star');
                                            const input = document.getElementById('note-input');

                                            function refresh(value) {
                                                buttons.forEach(btn => {
                                                    const v = parseInt(btn.dataset.value, 10);
                                                    if (v <= value) {
                                                        btn.classList.add('bg-yellow-400/20', 'text-yellow-400');
                                                        btn.classList.remove('bg-white/5', 'text-white/60');
                                                    } else {
                                                        btn.classList.remove('bg-yellow-400/20', 'text-yellow-400');
                                                        btn.classList.add('bg-white/5', 'text-white/60');
                                                    }
                                                });
                                            }

                                            buttons.forEach(btn => {
                                                btn.addEventListener('click', () => {
                                                    const value = parseInt(btn.dataset.value, 10);
                                                    input.value = value;
                                                    refresh(value);
                                                });
                                            });

                                            refresh(parseInt(input.value || '5', 10));
                                        });
                                    </script>
                                @else
                                    <p class="text-sm text-white/60">
                                        Vous avez déjà laissé un avis pour cet événement. Merci pour votre retour !
                                    </p>
                                @endif
                            @else
                                <p class="text-sm text-white/60">
                                    Connectez-vous pour laisser un avis sur cet événement.
                                </p>
                            @endauth
                        </div>
                    @endif

                    <div class="bg-gradient-to-r from-[#008DD5]/10 to-[#E43F6F]/10 rounded-2xl border border-white/10 p-8 text-center shadow-xl shadow-black/40">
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
                                <a href="{{ route('reservations.create', $manifestation) }}"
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
