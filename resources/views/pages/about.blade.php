<x-guest-layout bodyClass="bg-[#0E1016]">
    <main class="text-white">

        {{-- HERO --}}
        <section class="relative pt-20 pb-20">
            <div class="absolute inset-0">
                <div class="pointer-events-none absolute -left-40 -top-40 h-96 w-96 rounded-full bg-[#008DD5]/50 blur-3xl"></div>
                <div class="pointer-events-none absolute right-0 top-20 h-[28rem] w-[28rem] rounded-full bg-[#F56476]/50 blur-3xl"></div>
                <div class="absolute inset-0 opacity-15 mix-blend-soft-light"
                    style="background-image: radial-gradient(circle at 0 0,#EBCBC2 0,transparent 55%), radial-gradient(circle at 100% 100%,#F56476 0,transparent 55%);">
                </div>
            </div>

            <div class="relative max-w-5xl mx-auto px-4 text-center">
                <h1 class="text-4xl md:text-5xl font-bold mb-4">
                    <span class="bg-gradient-to-r from-[#008DD5] via-[#F56476] to-[#E43F6F] bg-clip-text text-transparent">
                        À propos de Cale Sons
                    </span>
                </h1>

                <p class="text-[#EBCBC2] max-w-2xl mx-auto">
                    Un festival culturel pluridisciplinaire qui relie héritage,
                    création contemporaine et expériences immersives.
                </p>
            </div>
        </section>

        {{-- CONTENU --}}
        <section class="relative pb-24">
            <div class="absolute inset-0 pointer-events-none">
                <div class="absolute left-1/2 bottom-0 -translate-x-1/2 h-[22rem] w-[22rem] rounded-full bg-[#EBCBC2]/25 blur-3xl"></div>
            </div>

            <div class="relative max-w-5xl mx-auto px-4 space-y-10">

                {{-- BLOC 1 --}}
                <div class="rounded-3xl bg-[#373F51]/70 border border-white/10 px-6 sm:px-10 py-10">
                    <h2 class="text-2xl font-semibold mb-4 text-[#E43F6F]">
                        Une renaissance pour 2026
                    </h2>

                    <div class="space-y-3 text-sm text-[#EBCBC2]">
                        <p>
                            Après une annulation marquante, le festival
                            <strong class="text-white">Cale Sons revient en 2026</strong>
                            avec l’ambition de se réinventer.
                        </p>
                        <p>
                            Sur quatre jours en août, le festival propose une programmation
                            riche mêlant concerts, expositions, conférences et ateliers,
                            dans différents lieux culturels de la ville.
                        </p>
                    </div>
                </div>

                {{-- BLOC 2 --}}
                <div class="rounded-3xl bg-[#373F51]/70 border border-white/10 px-6 sm:px-10 py-10">
                    <h2 class="text-2xl font-semibold mb-4 text-[#E43F6F]">
                        Terres de Légendes
                    </h2>

                    <div class="space-y-3 text-sm text-[#EBCBC2]">
                        <p>
                            Chaque édition s’articule autour d’une thématique forte.
                            Celle de 2026,
                            <strong class="text-white">« Terres de Légendes : entre racines et futur »</strong>,
                            explore les liens entre héritage culturel et création contemporaine.
                        </p>
                        <p>
                            Toutes les manifestations du festival s’inscrivent dans ce fil conducteur,
                            offrant une expérience cohérente et immersive au public.
                        </p>
                    </div>
                </div>

                {{-- BLOC 3 --}}
                <div class="rounded-3xl bg-[#373F51]/70 border border-white/10 px-6 sm:px-10 py-10">
                    <h2 class="text-2xl font-semibold mb-4 text-[#E43F6F]">
                        Une expérience connectée
                    </h2>

                    <div class="space-y-3 text-sm text-[#EBCBC2]">
                        <p>
                            Le site Festival Cale Sons centralise la programmation,
                            la réservation des manifestations et l’accès aux billets
                            dématérialisés via QR Code.
                        </p>
                        <p>
                            Pensée pour un public jeune et connecté, la plateforme
                            accompagne les festivaliers avant, pendant et après
                            les événements.
                        </p>
                    </div>
                </div>

            </div>
        </section>
    </main>
</x-guest-layout>
