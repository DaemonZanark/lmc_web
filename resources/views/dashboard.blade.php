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

    <div class="py-10 relative">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- Carte principale : infos compte --}}
            <section class="rounded-lg bg-white shadow-sm border border-gray-100 relative z-10">
                <div class="flex items-center justify-between border-b border-gray-100 px-6 py-4 bg-[#f5667a]/5">
                    <h2 class="text-lg font-semibold text-[#373f51]">
                        Mon espace
                    </h2>
                    <span class="text-xs uppercase tracking-wide text-[#f5667a]">
                        Connecté
                        <span class="text-xs pl-3 uppercase text-[#00a0df]">
                            {{ $user->getUserRole() }}
                        </span>
                    </span>
                </div>

                <div class="px-6 py-5 space-y-4 text-sm text-gray-800">
                    <p>
                        Vous êtes connecté en tant que
                        <span class="font-semibold">{{ $user->email }}</span>.
                    </p>

                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('profile.edit') }}"
                           class="inline-flex items-center gap-2 rounded-full border border-[#00a0df] px-4 py-2 text-xs font-medium text-[#00a0df] hover:bg-[#00a0df] hover:text-white transition">
                            <ion-icon name="person-circle-outline" class="h-4 w-4"></ion-icon>
                            Modifier mon profil
                        </a>

                        <a href="{{ route('panier.index') }}"
                           class="inline-flex items-center gap-2 rounded-full border border-[#F56476] px-4 py-2 text-xs font-medium text-[#F56476] hover:bg-[#F56476] hover:text-white transition">
                            <ion-icon name="cart-outline" class="h-4 w-4"></ion-icon>
                            Voir mon panier
                        </a>

                        <a href="{{ route('reservations.index') }}"
                           class="inline-flex items-center gap-2 rounded-full border border-[#4cc9ff] px-4 py-2 text-xs font-medium text-[#4cc9ff] hover:bg-[#4cc9ff] hover:text-white transition">
                            <ion-icon name="ticket-outline" class="h-4 w-4"></ion-icon>
                            Toutes mes réservations
                        </a>
                    </div>
                </div>
            </section>

            {{-- Bloc : dernières réservations --}}
            <section class="rounded-lg bg-[#1B1F2A]/90 backdrop-blur-md border border-white/10 shadow-xl shadow-black/40 relative z-10">
                <div class="flex items-center justify-between px-6 py-4 border-b border-white/10">
                    <div class="flex items-center gap-2">
                        <ion-icon name="receipt-outline" class="h-5 w-5 text-[#4cc9ff]"></ion-icon>
                        <h2 class="text-sm font-semibold text-white">
                            Mes dernières réservations
                        </h2>
                    </div>
                    <a href="{{ route('reservations.index') }}"
                       class="text-[11px] inline-flex items-center gap-1 text-[#4cc9ff] hover:text-[#F56476] transition">
                        Voir tout
                        <ion-icon name="chevron-forward-outline" class="w-3 h-3"></ion-icon>
                    </a>
                </div>

                <div class="px-6 py-5 text-sm text-white">
                    @if($reservations->isEmpty())
                        <p class="text-white/70">
                            Vous n'avez pas encore de réservation confirmée.
                        </p>
                    @else
                        <div class="space-y-3">
                            @foreach($reservations as $reservation)
                                @php
                                    $event = $reservation->manifestation;
                                    $paid = !is_null($reservation->datepaiement);
                                @endphp

                                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 px-3 py-3 rounded-xl bg-[#0E1016]/70 border border-white/5">
                                    <div class="flex items-start gap-3">
                                        <div class="mt-1">
                                            <ion-icon name="ticket-outline" class="w-6 h-6 text-[#F56476]"></ion-icon>
                                        </div>
                                        <div>
                                            <p class="text-[11px] text-white/40">
                                                Réservation #{{ $reservation->idreservation }}
                                            </p>
                                            <h3 class="text-sm font-semibold">
                                                {{ $event->nom ?? 'Événement inconnu' }}
                                            </h3>
                                            <p class="text-xs text-white/60">
                                                {{ $reservation->nbplacesreservees }} place(s)
                                                @if(!is_null($reservation->montant))
                                                    • {{ number_format($reservation->montant, 2, ',', ' ') }} €
                                                @endif
                                            </p>
                                            <p class="text-[11px] text-white/40 mt-1">
                                                Réservé le
                                                {{ $reservation->datereservation?->format('d/m/Y à H:i') ?? 'N/A' }}
                                            </p>
                                        </div>
                                    </div>

                                    <div class="flex flex-col items-start md:items-end gap-2">
                                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-[11px]
                                            {{ $paid
                                                ? 'bg-emerald-900/40 text-emerald-300 border border-emerald-500/30'
                                                : 'bg-amber-900/40 text-amber-300 border border-amber-500/30' }}">
                                            <ion-icon name="{{ $paid ? 'checkmark-circle-outline' : 'time-outline' }}"
                                                      class="w-3 h-3"></ion-icon>
                                            {{ $paid ? 'Payée' : 'En attente de paiement' }}
                                        </span>

                                        @if($event)
                                            <a href="{{ route('programmation.show', $event) }}"
                                               class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-[11px] bg-white/10 hover:bg-white/20 transition">
                                                <ion-icon name="eye-outline" class="w-3 h-3"></ion-icon>
                                                Voir l'événement
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </section>

        </div>
    </div>

</x-app-layout>
