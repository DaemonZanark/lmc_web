<x-app-layout bodyClass="bg-[#0E1016]">
    @section('without-loader', false)

    {{-- BACKGROUND --}}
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
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-6">

            <div class="flex items-center justify-between gap-4 relative z-10">
                <div>
                    <h1 class="text-2xl md:text-3xl font-bold mb-1">
                        Confirmation de paiement
                    </h1>
                    <p class="text-sm text-white/60">
                        Vérifiez le récapitulatif puis simulez la validation de votre banque.
                    </p>
                </div>

                <div class="hidden md:flex items-center gap-2 px-4 py-2 rounded-full bg-[#1B1F2A]/80 border border-white/10">
                    <ion-icon name="card-outline" class="w-5 h-5 text-[#4cc9ff]"></ion-icon>
                    <span class="text-xs text-white/70">
                        Paiement sécurisé (simulation)
                    </span>
                </div>
            </div>

            @if(session('success'))
                <div class="relative z-10 rounded-xl border border-emerald-500/40 bg-emerald-900/40 px-4 py-3 text-sm text-emerald-200 flex items-center gap-2">
                    <ion-icon name="checkmark-circle-outline" class="w-4 h-4"></ion-icon>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            {{-- Récapitulatif des réservations en attente --}}
            <section class="relative z-10 rounded-2xl bg-[#1B1F2A]/90 backdrop-blur-md border border-white/10 shadow-xl shadow-black/40">
                <div class="px-6 py-4 border-b border-white/10 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <ion-icon name="receipt-outline" class="w-5 h-5 text-[#4cc9ff]"></ion-icon>
                        <h2 class="text-sm font-semibold">Récapitulatif de votre commande</h2>
                    </div>
                </div>

                <div class="px-6 py-5 space-y-3 text-sm">
                    @foreach($reservations as $reservation)
                        @php
                            $event = $reservation->manifestation;
                            $prix = ($event && $event->payante) ? ($event->montant ?? 0) : 0;
                            $ligneTotal = $prix * $reservation->nbplacesreservees;
                        @endphp
                        <div class="flex items-start justify-between gap-3 py-2 border-b border-white/5 last:border-b-0">
                            <div>
                                <p class="text-xs text-white/40">
                                    Réservation #{{ $reservation->idreservation }}
                                </p>
                                <p class="text-sm font-semibold">
                                    {{ $event->nom ?? 'Événement inconnu' }}
                                </p>
                                <p class="text-xs text-white/60">
                                    {{ $reservation->nbplacesreservees }} place(s)
                                </p>
                            </div>
                            <div class="text-right">
                                <p class="text-xs text-white/50">Montant</p>
                                <p class="text-sm font-semibold text-[#4cc9ff]">
                                    {{ number_format($ligneTotal, 2, ',', ' ') }} €
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="px-6 py-4 border-t border-white/10 flex items-center justify-between">
                    <p class="text-xs text-white/60 uppercase tracking-wide">
                        Total à payer
                    </p>
                    <p class="text-2xl font-bold text-[#4cc9ff]">
                        {{ number_format($total, 2, ',', ' ') }} €
                    </p>
                </div>
            </section>

            {{-- Interface fake banque --}}
            <section class="relative z-10 rounded-2xl bg-[#1B1F2A]/90 backdrop-blur-md border border-white/10 shadow-xl shadow-black/40 px-6 py-5 space-y-4">
                <div class="flex items-center gap-2 mb-2">
                    <ion-icon name="shield-checkmark-outline" class="w-5 h-5 text-emerald-400"></ion-icon>
                    <h2 class="text-sm font-semibold">
                        Simulation de validation bancaire
                    </h2>
                </div>

                <p class="text-xs text-white/60">
                    Dans un environnement réel, vous seriez redirigé vers la page de votre banque ou d’un prestataire de paiement
                    (Stripe, PayPal, etc.). Ici, on simule ce comportement pour valider vos réservations.
                </p>

                <form action="{{ route('paiement.confirmer') }}" method="POST" class="space-y-3">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-xs">
                        {{-- Titulaire --}}
                        <div class="space-y-1">
                            <span class="text-white/50">Titulaire de la carte</span>
                            <div class="flex items-center gap-2 bg-[#0E1016] border border-white/10 rounded-lg px-3 py-2">
                                <ion-icon name="person-outline" class="w-4 h-4 text-white/40"></ion-icon>
                                <input
                                    type="text"
                                    name="card_holder"
                                    value="{{ old('card_holder') }}"
                                    placeholder="John Doe"
                                    class="bg-transparent border-none outline-none text-xs w-full"
                                >
                            </div>
                            @error('card_holder')
                            <p class="text-[11px] text-red-400 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Banque --}}
                        <div class="space-y-1">
                            <span class="text-white/50">Banque</span>
                            <div class="flex items-center gap-2 bg-[#0E1016] border border-white/10 rounded-lg px-3 py-2">
                                <ion-icon name="business-outline" class="w-4 h-4 text-white/40"></ion-icon>
                                <select
                                    name="bank"
                                    class="bg-transparent border-none outline-none text-xs w-full text-white/80"
                                >
                                    <option value="" class="bg-[#1B1F2A] text-white/80">Sélectionnez une banque</option>
                                    <option value="banque_legendes" class="bg-[#1B1F2A] text-white/80" @selected(old('bank') === 'banque_legendes')>
                                        Banque des Légendes
                                    </option>
                                    <option value="banque_demo" class="bg-[#1B1F2A] text-white/80" @selected(old('bank') === 'banque_demo')>
                                        Banque de démo
                                    </option>
                                    <option value="banque_internationale" class="bg-[#1B1F2A] text-white/80" @selected(old('bank') === 'banque_internationale')>
                                        Banque internationale
                                    </option>
                                </select>
                            </div>
                            @error('bank')
                            <p class="text-[11px] text-red-400 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>

                    {{-- Numéro + expirations + CVC --}}
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3 text-xs">
                        {{-- Numéro de carte --}}
                        <div class="space-y-1 md:col-span-2">
                            <span class="text-white/50">Numéro de carte</span>
                            <div class="flex items-center gap-2 bg-[#0E1016] border border-white/10 rounded-lg px-3 py-2">
                                <ion-icon name="card-outline" class="w-4 h-4 text-white/40"></ion-icon>
                                <input
                                    type="text"
                                    name="card_number"
                                    id="card-number-input"
                                    inputmode="numeric"
                                    autocomplete="off"
                                    placeholder="4242 4242 4242 4242"
                                    value="{{ old('card_number') }}"
                                    class="bg-transparent border-none outline-none text-xs w-full tracking-widest"
                                >
                            </div>
                            @error('card_number')
                            <p class="text-[11px] text-red-400 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Expiration + CVC --}}
                        <div class="space-y-1">
                            <span class="text-white/50">Expiration & CVC</span>
                            <div class="flex items-center gap-2">
                                <input
                                    type="number"
                                    name="exp_month"
                                    min="1" max="12"
                                    placeholder="MM"
                                    value="{{ old('exp_month') }}"
                                    class="w-14 bg-[#0E1016] border border-white/10 rounded-lg px-2 py-2 text-xs text-center"
                                >
                                <span>/</span>
                                <input
                                    type="number"
                                    name="exp_year"
                                    min="{{ now()->year }}"
                                    max="{{ now()->year + 10 }}"
                                    placeholder="AAAA"
                                    value="{{ old('exp_year') }}"
                                    class="w-20 bg-[#0E1016] border border-white/10 rounded-lg px-2 py-2 text-xs text-center"
                                >
                                <input
                                    type="password"
                                    name="cvc"
                                    inputmode="numeric"
                                    autocomplete="off"
                                    placeholder="CVC"
                                    class="w-16 bg-[#0E1016] border border-white/10 rounded-lg px-2 py-2 text-xs text-center"
                                >
                            </div>
                            @error('exp_month')
                            <p class="text-[11px] text-red-400 mt-1">{{ $message }}</p>
                            @enderror
                            @error('exp_year')
                            <p class="text-[11px] text-red-400 mt-1">{{ $message }}</p>
                            @enderror
                            @error('cvc')
                            <p class="text-[11px] text-red-400 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 pt-3">
                        <a href="{{ route('panier.index') }}"
                           class="inline-flex items-center gap-2 text-xs text-white/60 hover:text-white/80">
                            <ion-icon name="arrow-back-outline" class="w-4 h-4"></ion-icon>
                            Retour au panier
                        </a>

                        <div class="flex flex-wrap items-center gap-2 justify-end">

                            {{-- Confirmer le paiement --}}
                            <button type="submit"
                                    class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-gradient-to-r from-[#008DD5] to-[#F56476] text-sm font-semibold shadow-lg shadow-[#008DD5]/30 hover:scale-105 transition-transform">
                                <ion-icon name="checkmark-circle-outline" class="w-5 h-5"></ion-icon>
                                Confirmer le paiement
                            </button>
                        </div>
                    </div>
                </form>
                <div class="mt-3 flex justify-end">
                    <form action="{{ route('paiement.annuler') }}" method="POST">
                        @csrf
                        <button type="submit"
                                class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-[#0E1016] border border-red-500/50 text-[11px] text-red-300 hover:bg-red-500/10 transition">
                            <ion-icon name="close-circle-outline" class="w-4 h-4"></ion-icon>
                            Annuler le paiement
                        </button>
                    </form>
                </div>

            </section>

        </div>
    </main>
    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const cardInput = document.getElementById('card-number-input');
                const preview = document.getElementById('card-number-preview');

                if (!cardInput) return;

                const formatCardNumber = (value) => {
                    const digits = value.replace(/\D/g, '').slice(0, 16);
                    return digits.replace(/(.{4})/g, '$1 ').trim();
                };

                const maskCardNumber = (value) => {
                    const digits = value.replace(/\D/g, '').slice(0, 16);
                    if (!digits.length) return '•••• •••• •••• ••••';

                    const visible = digits.slice(-4);
                    const masked = '•••• •••• •••• ' + visible.padStart(4, '•');
                    return masked.replace(/(.{4})/g, '$1 ').trim();
                };

                cardInput.addEventListener('input', (e) => {
                    const formatted = formatCardNumber(e.target.value);
                    e.target.value = formatted;
                    preview.textContent = maskCardNumber(formatted);
                });
            });
        </script>
    @endpush

</x-app-layout>
