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
        <section class="grid grid-cols-1 md:grid-cols-3 gap-6">

            <!-- LIGNE 1 -->
            <article class="group relative rounded-xl overflow-hidden border border-white/10 bg-[#0E1016] transition md:col-span-2">
                <div class="relative h-72 overflow-hidden">
                    <img src="{{ asset('assets/img/billet.png') }}" alt="Actualité"
                        class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105" />
                    <div class="absolute inset-0 bg-gradient-to-t from-[#0E1016]/90 via-transparent to-transparent">
                    </div>
                </div>
                <div class="p-5 space-y-2">
                    <p class="text-xs uppercase tracking-widest text-[#F56476]">18 aout 2026</p>
                    <h2 class="text-xl font-bold leading-tight group-hover:underline">
                        Ouverture de la billetterie officielle
                    </h2>
                    <p class="text-sm text-[#EBCBC2]">
                        Les pass 3 jours et VIP sont désormais disponibles pour le public.
                    </p>
                </div>
                <span
                    class="pointer-events-none absolute inset-0 border border-[#F56476]/0 group-hover:border-[#F56476]/40 transition"></span>
            </article>

            <article class="group relative rounded-xl overflow-hidden border border-white/10 bg-[#0E1016] transition">
                <div class="relative h-56 overflow-hidden">
                    <img src="{{ asset('assets/img/partner.jpg') }}" alt="Actualité"
                        class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105" />
                    <div class="absolute inset-0 bg-gradient-to-t from-[#0E1016]/90 via-transparent to-transparent">
                    </div>
                </div>
                <div class="p-5 space-y-2">
                    <p class="text-xs uppercase tracking-widest text-[#F56476]">20 aout 2026</p>
                    <h2 class="text-lg font-bold leading-tight group-hover:underline">
                        Nouveau partenaire annoncé
                    </h2>
                    <p class="text-sm text-[#EBCBC2]">
                        Une grande marque rejoint l’événement cette année.
                    </p>
                </div>
                <span
                    class="pointer-events-none absolute inset-0 border border-[#F56476]/0 group-hover:border-[#F56476]/40 transition"></span>
            </article>

            <!-- LIGNE 2 -->
            <article class="group relative rounded-xl overflow-hidden border border-white/10 bg-[#0E1016] transition">
                <div class="relative h-56 overflow-hidden">
                    <img src="{{ asset('assets/img/festival.jpg') }}" alt="Actualité"
                        class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105" />
                    <div class="absolute inset-0 bg-gradient-to-t from-[#0E1016]/90 via-transparent to-transparent">
                    </div>
                </div>
                <div class="p-5 space-y-2">
                    <p class="text-xs uppercase tracking-widest text-[#F56476]">2 aout 2026</p>
                    <h2 class="text-lg font-bold leading-tight group-hover:underline">
                        Focus sur la scène alternative
                    </h2>
                    <p class="text-sm text-[#EBCBC2]">
                        Une programmation audacieuse et immersive.
                    </p>
                </div>
                <span
                    class="pointer-events-none absolute inset-0 border border-[#F56476]/0 group-hover:border-[#F56476]/40 transition"></span>
            </article>

            <article
                class="group relative rounded-xl overflow-hidden border border-white/10 bg-[#0E1016] transition md:col-span-2">
                <div class="relative h-72 overflow-hidden">
                    <img src="{{ asset('assets/img/artiste.jpg') }}" alt="Actualité"
                        class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105" />
                    <div class="absolute inset-0 bg-gradient-to-t from-[#0E1016]/90 via-transparent to-transparent">
                    </div>
                </div>
                <div class="p-5 space-y-2">
                    <p class="text-xs uppercase tracking-widest text-[#F56476]">5 aout 2026</p>
                    <h2 class="text-xl font-bold leading-tight group-hover:underline">
                        Les têtes d’affiche internationales dévoilées
                    </h2>
                    <p class="text-sm text-[#EBCBC2]">
                        Plusieurs artistes majeurs rejoignent l’affiche 2026.
                    </p>
                </div>
                <span
                    class="pointer-events-none absolute inset-0 border border-[#F56476]/0 group-hover:border-[#F56476]/40 transition"></span>
            </article>

            <!-- LIGNE 3 -->
            <article
                class="group relative rounded-xl overflow-hidden border border-white/10 bg-[#0E1016] transition md:col-span-2">
                <div class="relative h-72 overflow-hidden">
                    <img src="{{ asset('assets/img/scene.png') }}" alt="Actualité"
                        class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105" />
                    <div class="absolute inset-0 bg-gradient-to-t from-[#0E1016]/90 via-transparent to-transparent">
                    </div>
                </div>
                <div class="p-5 space-y-2">
                    <p class="text-xs uppercase tracking-widest text-[#F56476]">15 aout 2026</p>
                    <h2 class="text-xl font-bold leading-tight group-hover:underline">
                        Une expérience scénographique repensée
                    </h2>
                    <p class="text-sm text-[#EBCBC2]">
                        Des installations visuelles inédites pour le public.
                    </p>
                </div>
                <span
                    class="pointer-events-none absolute inset-0 border border-[#F56476]/0 group-hover:border-[#F56476]/40 transition"></span>
            </article>

            <article class="group relative rounded-xl overflow-hidden border border-white/10 bg-[#0E1016] transition">
                <div class="relative h-56 overflow-hidden">
                    <img src="{{ asset('assets/img/idea.webp') }}" alt="Actualité"
                        class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105" />
                    <div class="absolute inset-0 bg-gradient-to-t from-[#0E1016]/90 via-transparent to-transparent">
                    </div>
                </div>
                <div class="p-5 space-y-2">
                    <p class="text-xs uppercase tracking-widest text-[#F56476]">18 aout 2026</p>
                    <h2 class="text-lg font-bold leading-tight group-hover:underline">
                        Infos pratiques & accès
                    </h2>
                    <p class="text-sm text-[#EBCBC2]">
                        Transports, horaires et conseils pour venir sereinement.
                    </p>
                </div>
                <span
                    class="pointer-events-none absolute inset-0 border border-[#F56476]/0 group-hover:border-[#F56476]/40 transition"></span>
            </article>

        </section>

    </main>
</x-guest-layout>
