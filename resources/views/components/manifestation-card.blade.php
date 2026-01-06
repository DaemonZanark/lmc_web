<a href="{{ route('programmation.show', $manifestation) }}"
   class="group block bg-[#1B1F2A]/60 backdrop-blur-sm rounded-2xl border border-white/5 p-6 hover:-translate-y-2 hover:border-[#008DD5] hover:shadow-xl hover:shadow-[#008DD5]/20 transition-all duration-300">
    
    {{-- Header avec badges --}}
    <div class="flex items-start justify-between mb-3">
        <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold {{ $color }} text-white">
            {{ $type }}
        </span>
        @if(!$manifestation->payante)
            <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold bg-green-600/20 text-green-400 border border-green-600/30">
                Gratuit
            </span>
        @endif
    </div>

    {{-- Titre --}}
    <h3 class="text-xl font-bold mb-2 group-hover:text-[#008DD5] transition">
        {{ $manifestation->nom }}
    </h3>

    {{-- Infos pratiques --}}
    <div class="space-y-2 text-sm text-white/60 mb-4">
        <p class="flex items-center gap-2">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            {{ $manifestation->datedebut?->format('d/m/Y à H:i') }}
        </p>
        @if($manifestation->lieux)
            <p class="flex items-center gap-2">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                {{ $manifestation->lieux->nom }}
            </p>
        @endif
        @if($manifestation->placerestante !== null)
            <p class="flex items-center gap-2">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
                {{ $manifestation->placerestante }} places restantes
            </p>
        @endif
    </div>

    {{-- Résumé --}}
    @if($manifestation->resume)
        <p class="text-sm text-white/50 line-clamp-2 mb-4">
            {{ $manifestation->resume }}
        </p>
    @endif

    {{-- Footer --}}
    <div class="flex items-center justify-between pt-4 border-t border-white/10">
        {{-- 
        @if($manifestation->theme_festival)
            <span class="text-xs text-[#008DD5]">
                {{ $manifestation->theme_festival->libelletheme }}
            </span>
        @endif 
        --}}
        
        <span class="text-sm text-white/70 group-hover:text-[#008DD5] transition">
            Voir détails →
        </span>
    </div>
</a>
