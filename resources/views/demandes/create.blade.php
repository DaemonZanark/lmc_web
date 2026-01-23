<x-app-layout bodyClass="bg-[#0E1016]">
    <main class="min-h-screen text-white">
        <section class="relative py-20">
            {{-- Halo background --}}
            <div class="absolute inset-0 pointer-events-none">
                <div class="absolute top-1/4 left-1/4 w-72 h-72 bg-[#008DD5]/20 rounded-full blur-3xl"></div>
                <div class="absolute top-1/3 right-1/4 w-64 h-64 bg-[#E43F6F]/15 rounded-full blur-3xl"></div>
            </div>

            <div class="container mx-auto px-4 relative z-10 max-w-3xl">
                <h1 class="text-4xl md:text-5xl font-bold text-center mb-4 bg-gradient-to-r from-[#008DD5] via-[#F56476] to-[#E43F6F] bg-clip-text text-transparent">
                    Devenir membre du festival
                </h1>
                <p class="text-white/70 text-center mb-10">
                    Propose ton profil pour rejoindre la programmation du Festival Calé Sons 2026.
                </p>

                {{-- Messages flash --}}
                @if (session('success'))
                    <div class="mb-4 rounded-xl border border-emerald-500/40 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-200">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-4 rounded-xl border border-rose-500/40 bg-rose-500/10 px-4 py-3 text-sm text-rose-200">
                        {{ session('error') }}
                    </div>
                @endif

                {{-- Carte formulaire --}}
                <div class="bg-[#141824]/90 border border-white/10 rounded-2xl p-6 md:p-8 shadow-xl shadow-black/40">
                    <form method="POST" action="{{ route('demandes.store') }}" class="space-y-6">
                        @csrf

                        <div>
                            <label for="type_profil" class="block text-sm font-medium text-white/80">
                                Type de profil souhaité
                            </label>
                            <p class="text-xs text-white/40 mt-1">
                                Choisis le rôle avec lequel tu souhaites participer au festival.
                            </p>
                            <select
                                id="type_profil"
                                name="type_profil"
                                class="mt-2 block w-full rounded-xl bg-[#0E1016] border border-white/15 text-sm text-white/90
                                       focus:border-[#008DD5] focus:ring-2 focus:ring-[#008DD5]/60 focus:outline-none px-3 py-2.5"
                            >
                                <option value="" class="bg-[#0E1016]">-- Sélectionne un type de profil --</option>
                                <option value="intervenant" {{ old('type_profil') === 'intervenant' ? 'selected' : '' }}>Intervenant</option>
                                <option value="artiste" {{ old('type_profil') === 'artiste' ? 'selected' : '' }}>Artiste</option>
                                <option value="animateur" {{ old('type_profil') === 'animateur' ? 'selected' : '' }}>Animateur</option>
                                <option value="sponsor" {{ old('type_profil') === 'sponsor' ? 'selected' : '' }}>Sponsor</option>
                            </select>
                            <x-input-error class="mt-2" :messages="$errors->get('type_profil')" />
                        </div>

                        <div>
                            <label for="motivation" class="block text-sm font-medium text-white/80">
                                Lettre de Motivation
                            </label>
                            <p class="text-xs text-white/40 mt-1">
                                Explique pourquoi tu veux participer et ce que tu apportes au festival.
                            </p>
                            <textarea
                                id="motivation"
                                name="motivation"
                                rows="5"
                                class="mt-2 block w-full rounded-xl bg-[#0E1016] border border-white/15 text-sm text-white/90
                                       focus:border-[#008DD5] focus:ring-2 focus:ring-[#008DD5]/60 focus:outline-none px-3 py-2.5"
                            >{{ old('motivation') }}</textarea>
                            <x-input-error class="mt-2" :messages="$errors->get('motivation')" />
                        </div>

                        <div>
                            <label for="experience" class="block text-sm font-medium text-white/80">
                                Expérience (optionnel)
                            </label>
                            <p class="text-xs text-white/40 mt-1">
                                Précise ton expérience scénique, d’animation, ou tout élément pertinent.
                            </p>
                            <textarea
                                id="experience"
                                name="experience"
                                rows="4"
                                class="mt-2 block w-full rounded-xl bg-[#0E1016] border border-white/15 text-sm text-white/90
                                       focus:border-[#008DD5] focus:ring-2 focus:ring-[#008DD5]/60 focus:outline-none px-3 py-2.5"
                            >{{ old('experience') }}</textarea>
                            <x-input-error class="mt-2" :messages="$errors->get('experience')" />
                        </div>

                        <div class="flex items-center justify-between pt-4">
                            <a href="{{ route('demandes.mes-demandes') }}"
                               class="text-xs md:text-sm text-white/60 hover:text-white flex items-center gap-1">
                                Voir mes demandes
                            </a>

                            <button type="submit"
                                    class="inline-flex items-center px-5 py-2.5 rounded-full bg-gradient-to-r from-[#008DD5] via-[#F56476] to-[#E43F6F]
                                           text-sm font-semibold text-white shadow-lg shadow-[#000]/40 hover:brightness-110 transition">
                                Envoyer la demande
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </main>
</x-app-layout>
