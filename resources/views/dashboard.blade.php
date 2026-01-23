<x-app-layout bodyClass="bg-[#0E1016]">
    @section('without-loader', false)
    {{-- BACKGROUND EFFECTS --}}
    <div class="absolute inset-0 pointer-events-none">
        <div class="absolute -left-40 -top-40 h-96 w-96 rounded-full bg-[#008DD5]/40 blur-3xl"></div>
        <div class="absolute right-0 top-20 h-[28rem] w-[28rem] rounded-full bg-[#F56476]/40 blur-3xl"></div>
        <div class="absolute inset-0 opacity-15 mix-blend-soft-light"
            style="background-image: radial-gradient(circle at 0 0,#EBCBC2 0,transparent 55%), radial-gradient(circle at 100% 100%,#F56476 0,transparent 55%);">
        </div>
    </div>
    <div class="py-10">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- Carte principale --}}
            <section class="rounded-lg bg-white shadow-sm border border-gray-100">
                <div class="flex items-center justify-between border-b border-gray-100 px-6 py-4 bg-[#f5667a]/5">
                    <h2 class="text-lg font-semibold text-[#373f51]">
                        Mon espace
                    </h2>
                    <span class="text-xs uppercase tracking-wide text-[#f5667a]">
                        Connecté
                        <span class="text-xs pl-7 uppercase text-[#00a0df]">
                            {{ Auth::user()->getUserRole() }}
                        </span>
                    </span>
                </div>

                <div class="px-6 py-5 space-y-4 text-sm text-gray-800">
                    <p>
                        Vous êtes connecté en tant que <span class="font-semibold">{{ Auth::user()->email }}</span>.
                    </p>

                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('profile.edit') }}"
                            class="inline-flex items-center gap-2 rounded-full border border-[#00a0df] px-4 py-2 text-xs font-medium text-[#00a0df] hover:bg-[#00a0df] hover:text-white transition">
                            <ion-icon name="person-circle-outline" class="h-4 w-4"></ion-icon>
                            Modifier mon profil
                        </a>

                        {{-- Exemple de futur lien vers réservations, etc. --}}
                        {{-- <a href="{{ route('reservations.index') }}" class="...">Mes réservations</a> --}}
                    </div>
                </div>
            </section>

        </div>
    </div>
</x-app-layout>
