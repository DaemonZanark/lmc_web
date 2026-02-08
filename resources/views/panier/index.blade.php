<x-app-layout bodyClass="bg-[#0E1016]">
    @section('without-loader', false)

    {{-- BACKGROUND EFFECTS --}}
    <div class="absolute inset-0 pointer-events-none">
        <div class="absolute -left-40 -top-40 h-96 w-96 rounded-full bg-[#008DD5]/40 blur-3xl"></div>
        <div class="absolute right-0 top-20 h-[28rem] w-[28rem] rounded-full bg-[#F56476]/40 blur-3xl"></div>
        <div class="absolute inset-0 opacity-15 mix-blend-soft-light"
             style="background-image:
                radial-gradient(circle at 0 0,#EBCBC2 0,transparent 55%),
                radial-gradient(circle at 100% 100%,#F56476 0,transparent 55%);">
        </div>
    </div>

    <main class="min-h-screen text-white relative">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-6">

            {{-- Header panier --}}
            <div class="flex items-center justify-between gap-4 relative z-10">
                <div>
                    <h1 class="text-2xl md:text-3xl font-bold">
                        Mon panier
                    </h1>
                    <p class="text-sm text-white/60">
                        Retrouvez ici vos événements en attente de validation.
                    </p>
                </div>

                <div class="hidden md:flex items-center gap-2 px-4 py-2 rounded-full bg-[#1B1F2A]/80 border border-white/10">
                    <ion-icon name="cart-outline" class="w-5 h-5 text-[#4cc9ff]"></ion-icon>
                    <span class="text-xs text-white/70">
                        @if(!$panier || $panier->manifestations->isEmpty())
                            Aucun article
                        @else
                            {{ $panier->manifestations->count() }} événement(s)
                        @endif
                    </span>
                </div>
            </div>
            @if(!empty($reservationsEnAttente))
                <div class="mb-4 text-xs text-amber-300 bg-amber-900/40 border border-amber-500/40 px-3 py-2 rounded-lg">
                    Vous avez une commande en attente de paiement.
                    <a href="{{ route('paiement.show') }}" class="underline hover:text-amber-100">
                        Reprendre la confirmation de paiement
                    </a>.
                </div>
            @endif

            {{-- Messages flash --}}
            @if(session('success'))
                <div class="relative z-10 rounded-xl border border-emerald-500/40 bg-emerald-900/40 px-4 py-3 text-sm text-emerald-200 flex items-center gap-2">
                    <ion-icon name="checkmark-circle-outline" class="w-4 h-4"></ion-icon>
                    <span>{{ session('success') }}</span>
                </div>
            @endif
            @if(session('error'))
                <div class="relative z-10 rounded-xl border border-red-500/40 bg-red-900/40 px-4 py-3 text-sm text-red-200 flex items-center gap-2">
                    <ion-icon name="alert-circle-outline" class="w-4 h-4"></ion-icon>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if(!$panier || $panier->manifestations->isEmpty())
                {{-- Panier vide --}}
                <section class="relative z-10 rounded-2xl bg-[#1B1F2A]/90 backdrop-blur-md border border-white/10 px-6 py-10 text-center shadow-xl shadow-black/40">
                    <ion-icon name="cart-outline" class="w-10 h-10 mx-auto mb-3 text-white/40"></ion-icon>
                    <h2 class="text-lg font-semibold mb-2">Votre panier est vide</h2>
                    <p class="text-sm text-white/60 mb-6">
                        Parcourez la programmation pour ajouter des événements à votre panier.
                    </p>
                    <a href="{{ route('programmation.index') }}"
                       class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-gradient-to-r from-[#008DD5] to-[#F56476] text-sm font-semibold shadow-lg shadow-[#008DD5]/30 hover:scale-105 transition-transform">
                        <ion-icon name="compass-outline" class="w-4 h-4"></ion-icon>
                        Voir la programmation
                    </a>
                </section>
            @else
                {{-- Liste des événements dans le panier --}}
                <section class="relative z-10 rounded-2xl bg-[#1B1F2A]/90 backdrop-blur-md border border-white/10 shadow-xl shadow-black/40">
                    <div class="px-6 py-4 border-b border-white/10 flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <ion-icon name="albums-outline" class="w-5 h-5 text-[#4cc9ff]"></ion-icon>
                            <h2 class="text-sm font-semibold">Événements dans mon panier</h2>
                        </div>

                        <form action="{{ route('panier.clear') }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="inline-flex items-center gap-1 text-[11px] text-red-300 hover:text-red-100">
                                <ion-icon name="trash-outline" class="w-3 h-3"></ion-icon>
                                Vider le panier
                            </button>
                        </form>
                    </div>

                    <div class="px-4 py-4 divide-y divide-white/5">
                        @foreach($panier->manifestations as $manifestation)
                            @php
                                $payante = (bool) $manifestation->payante;
                                $prix = $payante ? ($manifestation->montant ?? 0) : 0;
                                $ligneTotal = $prix * $manifestation->pivot->nbplaces;
                            @endphp

                            <div class="py-4 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                                <div class="flex items-start gap-3">
                                    @if($manifestation->afficheurl)
                                        <div class="hidden sm:block">
                                            <img src="{{ $manifestation->afficheurl }}"
                                                 alt="{{ $manifestation->nom }}"
                                                 class="h-16 w-16 rounded-xl object-cover border border-white/10">
                                        </div>
                                    @else
                                        <div class="hidden sm:flex h-16 w-16 rounded-xl bg-[#0E1016] border border-white/10 items-center justify-center">
                                            <ion-icon name="musical-notes-outline" class="w-6 h-6 text-white/40"></ion-icon>
                                        </div>
                                    @endif

                                    <div>
                                        <h3 class="text-sm font-semibold">
                                            {{ $manifestation->nom }}
                                        </h3>
                                        <p class="text-xs text-white/60">
                                            {{ optional($manifestation->datedebut)->format('d/m/Y H:i') }}
                                            @if($manifestation->lieux)
                                                • {{ $manifestation->lieux->nom }}
                                            @endif
                                        </p>
                                        <p class="text-[11px] text-white/40 mt-1">
                                            @if($payante)
                                                Prix unitaire : {{ number_format($prix, 2, ',', ' ') }} €
                                            @else
                                                Événement gratuit
                                            @endif
                                        </p>
                                    </div>
                                </div>

                                <div class="flex flex-col items-start md:items-end gap-2 w-full md:w-auto">
                                    {{-- Quantité + total ligne --}}
                                    <div class="flex items-center gap-3">
                                        <form action="{{ route('panier.update', $manifestation) }}" method="POST" class="flex items-center gap-2">
                                            @csrf
                                            @method('PATCH')

                                            <div class="relative">
                                                <input
                                                    type="number"
                                                    name="nbplaces"
                                                    min="1"
                                                    value="{{ $manifestation->pivot->nbplaces }}"
                                                    class="w-16 bg-[#0E1016] border border-white/20 rounded-lg px-2 py-1 text-xs text-center focus:outline-none focus:border-[#008DD5] focus:ring-1 focus:ring-[#008DD5]/60"
                                                >
                                            </div>
                                            <button type="submit"
                                                    class="inline-flex items-center gap-1 text-[11px] text-[#4cc9ff] hover:text-[#F56476]">
                                                <ion-icon name="refresh-outline" class="w-3 h-3"></ion-icon>
                                                Mettre à jour
                                            </button>
                                        </form>

                                        <div class="text-right text-sm">
                                            @if($payante)
                                                <span class="block text-xs text-white/50">Total ligne</span>
                                                <span class="font-semibold text-[#4cc9ff]">
                                                    {{ number_format($ligneTotal, 2, ',', ' ') }} €
                                                </span>
                                            @else
                                                <span class="text-xs text-emerald-300">Gratuit</span>
                                            @endif
                                        </div>
                                    </div>

                                    {{-- Actions --}}
                                    <form action="{{ route('panier.remove', $manifestation) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="inline-flex items-center gap-1 text-[11px] text-red-300 hover:text-red-100">
                                            <ion-icon name="close-circle-outline" class="w-3 h-3"></ion-icon>
                                            Retirer du panier
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>

                {{-- Résumé & validation --}}
                <section class="relative z-10 rounded-2xl bg-[#1B1F2A]/90 backdrop-blur-md border border-white/10 shadow-xl shadow-black/40 px-6 py-5 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <div>
                        <p class="text-xs text-white/50 uppercase tracking-wide">
                            Total panier
                        </p>
                        <p class="text-2xl font-bold text-[#4cc9ff]">
                            {{ number_format($total, 2, ',', ' ') }} €
                        </p>
                        <p class="text-xs text-white/50 mt-1">
                            Les réservations seront définitivement créées à la validation du panier.
                        </p>
                    </div>

                    <form action="{{ route('panier.checkout') }}" method="POST">
                        @csrf
                        <button type="submit"
                                class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-gradient-to-r from-[#008DD5] to-[#F56476] text-sm font-semibold shadow-lg shadow-[#008DD5]/30 hover:scale-105 transition-transform">
                            <ion-icon name="checkmark-circle-outline" class="w-5 h-5"></ion-icon>
                            Valider mon panier
                        </button>
                    </form>
                </section>
            @endif

        </div>
    </main>

</x-app-layout>
