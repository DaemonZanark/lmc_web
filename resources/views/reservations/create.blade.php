<x-app-layout bodyClass="bg-[#0E1016]">
    <main class="min-h-screen text-white">
        <div class="container mx-auto px-4 py-10 max-w-3xl">

            {{-- Bouton retour --}}
            <a href="{{ route('programmation.show', $manifestation) }}"
               class="inline-flex items-center gap-2 text-sm text-[#4cc9ff] hover:text-[#F56476] transition mb-6">
                <ion-icon name="arrow-back-outline" class="w-4 h-4"></ion-icon>
                Retour à l'événement
            </a>

            <div class="bg-[#1B1F2A]/80 backdrop-blur-md rounded-2xl border border-white/10 p-8 shadow-xl shadow-black/40">

                {{-- En-tête --}}
                <div class="flex items-start justify-between gap-4 mb-6">
                    <div>
                        <h1 class="text-2xl md:text-3xl font-bold mb-2">
                            Réserver : {{ $manifestation->nom }}
                        </h1>
                        <p class="text-sm text-white/60">
                            @if(!is_null($manifestation->placerestante))
                                Places restantes :
                                <span class="font-semibold text-[#4cc9ff]">
                                    {{ $manifestation->placerestante }}
                                </span>
                            @else
                                Réservations ouvertes (capacité non définie)
                            @endif
                        </p>
                    </div>

                    {{-- Badge prix / gratuit --}}
                    <div class="text-right w-max">
                        @if($manifestation->payante)
                            <div class="inline-flex items-center gap-2 w-max px-3 py-1 rounded-full bg-[#0E1016] border border-[#4cc9ff]/40 text-sm">
                                <ion-icon name="ticket-outline" class="w-4 h-4 text-[#4cc9ff]"></ion-icon>
                                <span>
                                    {{ number_format($manifestation->montant ?? 0, 2, ',', ' ') }} €
                                </span>
                            </div>
                        @else
                            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#0E1016] border border-emerald-400/40 text-sm">
                                <ion-icon name="sparkles-outline" class="w-4 h-4 text-emerald-400"></ion-icon>
                                <span>Événement gratuit</span>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Messages d'erreur --}}
                @if(session('error'))
                    <div class="mb-4 flex items-center gap-2 text-sm text-red-400 bg-red-950/40 border border-red-500/30 px-3 py-2 rounded-lg">
                        <ion-icon name="alert-circle-outline" class="w-4 h-4"></ion-icon>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                <form action="{{ route('panier.add', $manifestation) }}" method="POST" class="space-y-6">
                    @csrf

                    {{-- Nombre de places --}}
                    <div>
                        <label class="block text-sm font-semibold mb-1">
                            Nombre de places
                        </label>
                        <div class="relative">
                            <ion-icon name="people-outline"
                                      class="absolute left-3 top-1/2 -translate-y-1/2 text-white/40 w-4 h-4"></ion-icon>
                            <input
                                type="number"
                                name="nbplaces"
                                min="1"
                                max="{{ $manifestation->placerestante ?? '' }}"
                                value="{{ old('nbplaces', 1) }}"
                                class="w-full bg-[#0E1016] border border-white/20 rounded-lg pl-9 pr-3 py-2 text-sm focus:outline-none focus:border-[#008DD5] focus:ring-1 focus:ring-[#008DD5]/60"
                                id="nbplaces-input"
                            >
                        </div>
                        @error('nbplaces')
                        <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Moyen de paiement --}}
                    <div>
                        <label class="block text-sm font-semibold mb-1">
                            Moyen de paiement
                        </label>
                        <div class="relative">
                            <ion-icon name="card-outline"
                                      class="absolute left-3 top-1/2 -translate-y-1/2 text-white/40 w-4 h-4"></ion-icon>
                            <select
                                name="idmoyenpaiement"
                                class="w-full bg-[#0E1016] border border-white/20 rounded-lg pl-9 pr-3 py-2 text-sm focus:outline-none focus:border-[#008DD5] focus:ring-1 focus:ring-[#008DD5]/60"
                            >
                                @foreach($moyensPaiement as $moyen)
                                    <option value="{{ $moyen->idmoyenpaiement }}"
                                        @selected(old('idmoyenpaiement') == $moyen->idmoyenpaiement)>
                                        {{ $moyen->libellemoyenpaiement }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        @error('idmoyenpaiement')
                        <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Code promo --}}
                    <div>
                        <label class="block text-sm font-semibold mb-1">
                            Code promo (optionnel)
                        </label>
                        <div class="relative">
                            <ion-icon name="pricetag-outline"
                                      class="absolute left-3 top-1/2 -translate-y-1/2 text-white/40 w-4 h-4"></ion-icon>
                            <input
                                type="text"
                                name="codepromo"
                                value="{{ old('codepromo') }}"
                                class="w-full bg-[#0E1016] border border-white/20 rounded-lg pl-9 pr-3 py-2 text-sm focus:outline-none focus:border-[#008DD5] focus:ring-1 focus:ring-[#008DD5]/60"
                            >
                        </div>
                    </div>

                    {{-- Résumé montant estimé --}}
                    @php
                        $prixUnitaire = $manifestation->payante ? ($manifestation->montant ?? 0) : 0;
                    @endphp
                    <div class="border-t border-white/10 pt-4 flex items-center justify-between text-sm">
                        <div class="flex flex-col gap-1">
                            <span class="text-white/60">Prix unitaire</span>
                            <span class="font-semibold">
                                @if($manifestation->payante)
                                    {{ number_format($prixUnitaire, 2, ',', ' ') }} € / place
                                @else
                                    Gratuit
                                @endif
                            </span>
                        </div>
                        <div class="text-right">
                            <span class="text-white/60 text-xs block">Total estimé</span>
                            <span id="total-estime"
                                  class="text-lg font-bold text-[#4cc9ff]">
                                @if($manifestation->payante)
                                    {{ number_format($prixUnitaire, 2, ',', ' ') }} €
                                @else
                                    0,00 €
                                @endif
                            </span>
                        </div>
                    </div>

                    {{-- Bouton submit --}}
                    <div class="pt-4 flex justify-end">
                        <button type="submit"
                                class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-[#008DD5] to-[#E43F6F] rounded-full text-white font-semibold hover:scale-105 transition-transform shadow-lg shadow-[#008DD5]/30">
                            <ion-icon name="cart-outline" class="w-5 h-5"></ion-icon>
                            Ajouter au panier
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </main>

    {{-- Ionicons & script de calcul du total estimé --}}
    @push('scripts')

        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const nbInput = document.getElementById('nbplaces-input');
                const totalSpan = document.getElementById('total-estime');
                const prixUnitaire = {{ $prixUnitaire ?: 0 }};

                const format = (value) => {
                    return value.toLocaleString('fr-FR', {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    }) + ' €';
                };

                const updateTotal = () => {
                    const qty = parseInt(nbInput.value || '0', 10);
                    const total = prixUnitaire * qty;
                    totalSpan.textContent = format(total);
                };

                nbInput.addEventListener('input', updateTotal);
            });
        </script>
    @endpush
</x-app-layout>
