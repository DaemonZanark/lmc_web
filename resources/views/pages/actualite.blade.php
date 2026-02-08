<x-guest-layout bodyClass="bg-[#0E1016]">
    <main class="text-white max-w-6xl mx-auto px-4 py-16 space-y-10">

        {{-- BANNIÈRE --}}
        <section class="text-center">
            <h1 class="text-4xl md:text-5xl font-bold">
                <span class="bg-gradient-to-r from-[#008DD5] via-[#F56476] to-[#E43F6F] bg-clip-text text-transparent">
                    Actualités
                </span>
            </h1>
            <p class="text-[#EBCBC2] mt-2">
                Toutes les dernières nouvelles autour du festival Cale Sons.
            </p>
        </section>

        {{-- LISTE DES NEWS --}}
        <section class="max-w-6xl mx-auto px-4 py-16">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                {{-- Exemple d'article --}}
                @for ($i = 0; $i < 6; $i++)
                    <article class="group relative overflow-hidden border border-white/10 bg-[#0E1016] transition">
                        {{-- IMAGE --}}
                        <div class="relative h-56 overflow-hidden">
                            {{-- A enlever --}}
                            <img src="https://via.placeholder.com/600x400" alt="Actualité"
                                class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105" />

                            {{-- OVERLAY --}}
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-[#0E1016]/90 via-transparent to-transparent">
                            </div>
                        </div>

                        {{-- CONTENT --}}
                        <div class="p-5 space-y-2">
                            {{-- DATE --}}
                            <p class="text-xs uppercase tracking-widest text-[#F56476]">
                                12 Janvier 2026
                            </p>

                            {{-- TITLE --}}
                            <h2 class="text-lg font-bold leading-tight group-hover:underline">
                                Annonce de la programmation 2026
                            </h2>

                            {{-- EXCERPT --}}
                            <p class="text-sm text-[#EBCBC2]">
                                Découvrez les premiers artistes annoncés pour cette nouvelle édition…
                            </p>
                        </div>

                        {{-- HOVER ACCENT --}}
                        <span
                            class="pointer-events-none absolute inset-0 border border-[#F56476]/0 group-hover:border-[#F56476]/40 transition"></span>
                    </article>
                @endfor
            </div>
            {{-- Ajoute ici une boucle @foreach ($news as $post) si tu as un modèle --}}
            {{-- Exemple : --}}
            {{-- @foreach ($news as $post) --}}
            {{-- <article>…</article> --}}
            {{-- @endforeach --}}
        </section>
    </main>
</x-guest-layout>
