<x-guest-layout bodyClass="bg-[#0E1016]">
    <main class="text-white">

        {{-- HERO --}}
        <section class="relative pt-20 pb-20">
            <div class="absolute inset-0">
                <div class="pointer-events-none absolute -left-40 -top-40 h-96 w-96 rounded-full bg-[#F56476]/40 blur-3xl"></div>
                <div class="pointer-events-none absolute right-0 top-20 h-[28rem] w-[28rem] rounded-full bg-[#008DD5]/40 blur-3xl"></div>
                <div class="absolute inset-0 opacity-15 mix-blend-soft-light"
                    style="background-image: radial-gradient(circle at 0 0,#EBCBC2 0,transparent 55%), radial-gradient(circle at 100% 100%,#F56476 0,transparent 55%);">
                </div>
            </div>

            <div class="relative max-w-5xl mx-auto px-4 text-center">
                <h1 class="text-4xl md:text-5xl font-bold mb-4">
                    <span class="bg-gradient-to-r from-[#008DD5] via-[#F56476] to-[#E43F6F] bg-clip-text text-transparent">
                        À propos de Cale Son
                    </span>
                </h1>

                <p class="text-[#EBCBC2] max-w-2xl mx-auto">
                    Un festival, une plateforme, et une vision :
                    relier les cultures, les légendes et les sons d’aujourd’hui.
                </p>
            </div>
        </section>

        {{-- CONTENU --}}
        <section class="relative pb-24">
            <div class="absolute inset-0 pointer-events-none">
                <div class="absolute left-1/2 bottom-0 -translate-x-1/2 h-[22rem] w-[22rem] rounded-full bg-[#EBCBC2]/25 blur-3xl"></div>
            </div>

            <div class="relative max-w-5xl mx-auto px-4 space-y-10">

                {{-- BLOC 1 : LE FESTIVAL --}}
                <div class="rounded-3xl bg-[#373F51]/70 border border-white/10 px-6 sm:px-10 py-10">
                    <h2 class="text-2xl font-semibold mb-6 text-[#E43F6F]">
                        Le festival Son
                    </h2>

                    <div class="space-y-4 text-sm text-[#EBCBC2]">
                        <p>
                            <strong class="text-white">Cale Son</strong> est un festival culturel pluridisciplinaire
                            qui se tient chaque été à Angers.
                            Il propose une programmation mêlant concerts, conférences, ateliers et expositions
                            dans des lieux emblématiques de la ville.
                        </p>

                        <p>
                            Chaque édition s’articule autour d’un thème fort, invitant le public à explorer
                            les liens entre traditions, récits mythologiques et créations contemporaines.
                        </p>

                        <p>
                            Le festival met en lumière des artistes émergents et confirmés,
                            favorisant la rencontre entre les publics et les disciplines.
                        </p>
                    </div>
                </div>

                {{-- BLOC 2 : L’UNIVERS & LA VISION --}}
                <div class="rounded-3xl bg-[#373F51]/70 border border-white/10 px-6 sm:px-10 py-10">
                    <h2 class="text-2xl font-semibold mb-6 text-[#E43F6F]">
                        Un univers entre racines et futur
                    </h2>

                    <div class="space-y-4 text-sm text-[#EBCBC2]">
                        <p>
                            L’univers de Cale Son s’inspire des <strong class="text-white">légendes, mythes et cultures
                            populaires</strong>, réinterprétés à travers des formes artistiques actuelles.
                        </p>

                        <p>
                            Musique électronique, arts visuels, récits oraux et innovations numériques
                            cohabitent pour créer des expériences immersives et accessibles à tous.
                        </p>

                        <p>
                            Le festival défend une vision ouverte et inclusive de la culture,
                            où la transmission et l’expérimentation vont de pair.
                        </p>
                    </div>
                </div>

                {{-- BLOC 3 : LA PLATEFORME --}}
                <div class="rounded-3xl bg-[#373F51]/70 border border-white/10 px-6 sm:px-10 py-10">
                    <h2 class="text-2xl font-semibold mb-6 text-[#E43F6F]">
                        Le site Festival Cale Son
                    </h2>

                    <div class="space-y-4 text-sm text-[#EBCBC2]">
                        <p>
                            Le site <strong class="text-white">festival-calesSon.com</strong> est la plateforme officielle
                            du festival.
                            Il permet de consulter la programmation, découvrir les artistes et réserver
                            des billets en ligne.
                        </p>

                        <p>
                            Chaque utilisateur peut créer un compte personnel pour gérer ses réservations
                            et accéder à ses billets dématérialisés via QR code.
                        </p>

                        <p>
                            Le site est conçu comme un prolongement du festival :
                            clair, immersif et centré sur l’expérience utilisateur.
                        </p>
                    </div>
                </div>

                {{-- BLOC 4 : L’ÉQUIPE & LES VALEURS --}}
                <div class="rounded-3xl bg-[#373F51]/70 border border-white/10 px-6 sm:px-10 py-10">
                    <h2 class="text-2xl font-semibold mb-6 text-[#E43F6F]">
                        L’équipe & les valeurs
                    </h2>

                    <div class="space-y-4 text-sm text-[#EBCBC2]">
                        <p>
                            Cale Son est porté par une équipe passionnée de professionnels et de bénévoles,
                            réunis autour de valeurs communes :
                            <strong class="text-white">créativité, partage et accessibilité culturelle</strong>.
                        </p>

                        <p>
                            Le festival s’inscrit dans une démarche responsable,
                            attentive à son impact environnemental et social.
                        </p>

                        <p>
                            Chaque édition est pensée comme une aventure collective,
                            ouverte aux artistes, partenaires et festivaliers.
                        </p>
                    </div>
                </div>

            </div>
        </section>
    </main>
</x-guest-layout>
