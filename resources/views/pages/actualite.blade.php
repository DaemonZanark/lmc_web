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
        <section class="grid grid-cols-1 md:grid-cols-2 gap-8">

            {{-- Exemple d'article --}}
            <article class="relative rounded-3xl bg-[#373F51]/70 border border-white/10 p-6 hover:shadow-lg transition">
                {{-- Date --}}
                <p class="text-sm font-semibold text-[#F56476] mb-2">
                    12 janvier 2026
                </p>

                {{-- Titre --}}
                <h2 class="text-2xl font-semibold mb-3">
                    Retour sur la masterclass immersive
                </h2>

                {{-- Extrait --}}
                <p class="text-sm text-[#EBCBC2] mb-4">
                    Découvrez les temps forts de notre masterclass dédiée à la création sonore, animée par des artistes internationaux…
                </p>

                {{-- Lien vers page détail --}}
                <a href="#"
                   class="inline-block text-[#008DD5] font-semibold hover:underline">
                    Lire l’article
                </a>

                {{-- Glow décoratif --}}
                <div class="pointer-events-none absolute -top-8 -right-8 h-32 w-32 rounded-full bg-[#008DD5]/30 blur-2xl"></div>
            </article>

            <!-- Répéter pour chaque actualité -->
            <article class="relative rounded-3xl bg-[#373F51]/70 border border-white/10 p-6 hover:shadow-lg transition">
                <p class="text-sm font-semibold text-[#F56476] mb-2">
                    04 janvier 2026
                </p>
                <h2 class="text-2xl font-semibold mb-3">
                    Annonce des artistes phares
                </h2>
                <p class="text-sm text-[#EBCBC2] mb-4">
                    La programmation 2026 s’annonce épique avec une sélection d’artistes mêlant héritage et créativité.
                </p>
                <a href="#"
                   class="inline-block text-[#008DD5] font-semibold hover:underline">
                    Lire l’article
                </a>
                <div class="pointer-events-none absolute -bottom-8 -left-8 h-32 w-32 rounded-full bg-[#F56476]/30 blur-2xl"></div>
            </article>

            {{-- Ajoute ici une boucle @foreach($news as $post) si tu as un modèle --}}
            {{-- Exemple : --}}
            {{-- @foreach ($news as $post) --}}
            {{-- <article>…</article> --}}
            {{-- @endforeach --}}
        </section>

        {{-- PAGINATION --}}
        <section class="flex justify-center">
            <nav class="space-x-4">
                <a href="#"
                   class="px-4 py-2 bg-[#008DD5]/60 rounded-full text-sm font-semibold hover:bg-[#008DD5] transition">
                    ← Précédent
                </a>
                <a href="#"
                   class="px-4 py-2 bg-[#F56476]/60 rounded-full text-sm font-semibold hover:bg-[#F56476] transition">
                    Suivant →
                </a>
            </nav>
        </section>

    </main>
</x-guest-layout>
