<x-guest-layout bodyClass="bg-[#0E1016]">
    <main class="text-white max-w-6xl mx-auto px-4 py-16 space-y-12">

        {{-- BANNIÈRE --}}
        <section class="text-center">
            <h1 class="text-4xl md:text-5xl font-bold">
                <span class="bg-gradient-to-r from-[#008DD5] via-[#F56476] to-[#E43F6F] bg-clip-text text-transparent">
                    Lieux et Accès
                </span>
            </h1>
            <p class="text-[#EBCBC2] mt-3">
                Découvrez tous les lieux et leurs accès pour profiter pleinement de l'événement.
            </p>
        </section>

        {{-- LISTE DES LIEUX --}}
        <section>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">

                @foreach ($lieux as $lieu)
                    @php
                        $mapUrl = 'https://www.google.com/maps/search/?api=1&query=' . urlencode($lieu->adresse);
                    @endphp

                    <div class="bg-[#1A1C22] rounded-xl shadow-lg overflow-hidden
                                transition transform hover:-translate-y-1 hover:shadow-xl
                                flex flex-col h-full">

                        {{-- Image --}}
                        <img
                            src="{{ asset('assets/img/' . trim($lieu->nom) . '.jpg') }}"
                            alt="{{ $lieu->nom }}"
                            class="w-full h-48 object-cover"
                        >

                        {{-- Contenu --}}
                        <div class="p-6 flex flex-col flex-1">
                            <h2 class="text-xl font-bold mb-4">
                                {{ $lieu->nom }}
                            </h2>

                            {{-- Bouton collé en bas --}}
                            <a
                                href="{{ $mapUrl }}"
                                target="_blank"
                                class="mt-auto justify-center inline-flex gap-2 px-4 py-2 rounded-lg
                                       bg-gradient-to-r from-[#008DD5] to-[#E43F6F]
                                       text-white font-semibold text-sm
                                       hover:opacity-90 transition"
                            >
                                Voir sur Google Maps
                                ↗
                            </a>
                        </div>
                    </div>
                @endforeach

            </div>
        </section>
    </main>
</x-guest-layout>
