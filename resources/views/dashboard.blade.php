<x-app-layout>
    @section('without-loader', false)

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



