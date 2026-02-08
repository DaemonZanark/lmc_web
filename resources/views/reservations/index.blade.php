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
        <div class="container mx-auto px-4 py-10 max-w-5xl space-y-6">

            {{-- Header --}}
            <div class="flex items-center justify-between gap-4 relative z-10">
                <div>
                    <h1 class="text-2xl md:text-3xl font-bold mb-1">
                        Mes réservations
                    </h1>
                    <p class="text-sm text-white/60">
                        Historique de vos réservations confirmées pour le festival.
                    </p>
                </div>

                <div class="hidden md:flex items-center gap-2 px-4 py-2 rounded-full bg-[#1B1F2A]/80 border border-white/10">
                    <ion-icon name="ticket-outline" class="w-5 h-5 text-[#4cc9ff]"></ion-icon>
                    <span class="text-xs text-white/70">
                        {{ $reservations->count() }} réservation(s)
                    </span>
                </div>
            </div>

            {{-- Messages flash --}}
            @if(session('success'))
                <div class="relative z-10 rounded-xl border border-emerald-500/40 bg-emerald-900/40 px-4 py-3 text-sm text-emerald-200 flex items-center gap-2">
                    <ion-icon name="checkmark-circle-outline" class="w-4 h-4"></ion-icon>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if($reservations->isEmpty())
                {{-- Aucun résultat --}}
                <section class="relative z-10 bg-[#1B1F2A]/90 backdrop-blur-md rounded-2xl border border-white/10 p-8 shadow-xl shadow-black/40 text-center">
                    <ion-icon name="ticket-outline" class="w-10 h-10 mx-auto mb-3 text-white/40"></ion-icon>
                    <h2 class="text-lg font-semibold mb-2">Aucune réservation pour le moment</h2>
                    <p class="text-sm text-white/60 mb-6">
                        Vos réservations confirmées apparaîtront ici après validation de votre panier.
                    </p>
                    <a href="{{ route('programmation.index') }}"
                       class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-gradient-to-r from-[#008DD5] to-[#F56476] text-sm font-semibold shadow-lg shadow-[#008DD5]/30 hover:scale-105 transition-transform">
                        <ion-icon name="compass-outline" class="w-4 h-4"></ion-icon>
                        Explorer la programmation
                    </a>
                </section>
            @else
                {{-- Liste des réservations --}}
                <section class="relative z-10 space-y-4">
                    @foreach($reservations as $reservation)
                        @php
                            $event = $reservation->manifestation;
                            $paid = !is_null($reservation->datepaiement);
                        @endphp

                        <div class="bg-[#1B1F2A]/90 backdrop-blur-md rounded-2xl border border-white/10 p-6 shadow-xl shadow-black/40 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                            <div class="flex items-start gap-3">
                                <div class="mt-1 hidden sm:block">
                                    <ion-icon name="ticket-outline" class="w-7 h-7 text-[#F56476]"></ion-icon>
                                </div>
                                <div class="space-y-1">
                                    <h2 class="text-lg font-semibold">
                                        {{ $event->nom ?? 'Événement inconnu' }}
                                    </h2>
                                    <p class="text-sm text-white/60">
                                        {{ $reservation->nbplacesreservees }} place(s) réservée(s)
                                        @if($reservation->montant !== null)
                                            • {{ number_format($reservation->montant, 2, ',', ' ') }} €
                                        @endif
                                    </p>
                                    <p class="text-xs text-white/40">
                                        Réservé le :
                                        {{ $reservation->datereservation?->format('d/m/Y à H:i') ?? 'N/A' }}
                                    </p>
                                </div>
                            </div>

                            <div class="flex flex-col items-start md:items-end gap-2">
                                {{-- Statut --}}
                                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-[11px]
                                    {{ $paid
                                        ? 'bg-emerald-900/40 text-emerald-300 border border-emerald-500/30'
                                        : 'bg-amber-900/40 text-amber-300 border border-amber-500/30' }}">
                                    <ion-icon name="{{ $paid ? 'checkmark-circle-outline' : 'time-outline' }}"
                                              class="w-3 h-3"></ion-icon>
                                    {{ $paid ? 'Payée' : 'En attente de paiement' }}
                                </span>

                                {{-- Lien vers l’événement --}}
                                @if($event)
                                    <a href="{{ route('programmation.show', $event) }}"
                                       class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-xs bg-white/10 hover:bg-white/20 transition">
                                        <ion-icon name="eye-outline" class="w-4 h-4"></ion-icon>
                                        Voir l'événement
                                    </a>
                                @endif

                                {{-- Placeholder futur téléchargement billets --}}
                                {{--
                                <a href="{{ route('reservations.download', $reservation) }}"
                                   class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-xs bg-[#008DD5]/20 text-[#4cc9ff] hover:bg-[#008DD5]/30 transition">
                                    <ion-icon name="download-outline" class="w-4 h-4"></ion-icon>
                                    Télécharger mes billets
                                </a>
                                --}}
                            </div>
                        </div>
                    @endforeach
                </section>
            @endif
        </div>
    </main>

</x-app-layout>
