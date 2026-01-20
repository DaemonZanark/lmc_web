<x-guest-layout bodyClass="bg-[#0E1016]">
    <main class="text-white">

        {{-- HERO --}}
        <section class="relative pt-20 pb-20">
            <div class="absolute inset-0">
                <div
                    class="pointer-events-none absolute -left-40 -top-40 h-96 w-96 rounded-full bg-[#F56476]/40 blur-3xl">
                </div>
                <div
                    class="pointer-events-none absolute right-0 top-20 h-[28rem] w-[28rem] rounded-full bg-[#008DD5]/40 blur-3xl">
                </div>
                <div class="absolute inset-0 opacity-15 mix-blend-soft-light"
                    style="background-image: radial-gradient(circle at 0 0,#EBCBC2 0,transparent 55%), radial-gradient(circle at 100% 100%,#F56476 0,transparent 55%);">
                </div>
            </div>

            <div class="relative max-w-5xl mx-auto px-4 text-center">

                <h1 class="text-4xl md:text-5xl font-bold mb-4">
                    <span
                        class="bg-gradient-to-r from-[#008DD5] via-[#F56476] to-[#E43F6F] bg-clip-text text-transparent">
                        Conditions Générales d’Utilisation
                    </span>
                </h1>

                <p class="text-[#EBCBC2] max-w-2xl mx-auto">
                    Cadre légal d’utilisation du site Festival Cale Sons et de ses services de billetterie.
                </p>
            </div>
        </section>

        {{-- CONTENU --}}
        <section class="relative pb-24">
            <div class="absolute inset-0 pointer-events-none">
                <div
                    class="absolute left-1/2 bottom-0 -translate-x-1/2 h-[22rem] w-[22rem] rounded-full bg-[#EBCBC2]/25 blur-3xl">
                </div>
            </div>

            <div class="relative max-w-5xl mx-auto px-4 space-y-10">

                {{-- BLOC 1 : INFORMATIONS GÉNÉRALES --}}
                <div class="rounded-3xl bg-[#373F51]/70 border border-white/10 px-6 sm:px-10 py-10">
                    <h2 class="text-2xl font-semibold mb-6 text-[#E43F6F]">
                        Informations générales
                    </h2>

                    <div class="space-y-6 text-sm text-[#EBCBC2]">
                        <section>
                            <h3 class="font-semibold text-white mb-2">1. Objet</h3>
                            <p>
                                Les présentes Conditions Générales d’Utilisation (CGU) définissent les modalités d’accès
                                et d’utilisation du site <strong>Festival CaleSong</strong>,
                                accessible à l’adresse <strong>festival-calessong.com</strong>.
                            </p>
                        </section>

                        <section>
                            <h3 class="font-semibold text-white mb-2">2. Mentions légales</h3>
                            <p class="mb-2">
                                <strong>Éditeur :</strong><br>
                                Les Merges Conflicateurs – SARL<br>
                                ANGERS – contact@festival-calessong.com
                            </p>
                            <p>
                                <strong>Hébergeur :</strong><br>
                                OVH – 2 rue Kellermann, 59100 Roubaix, France
                            </p>
                        </section>

                        <section>
                            <h3 class="font-semibold text-white mb-2">3. Accès au site</h3>
                            <p>
                                Le Site est accessible gratuitement à tout utilisateur disposant d’un accès à Internet.
                                L’éditeur se réserve le droit d’en suspendre l’accès pour maintenance ou sécurité.
                            </p>
                        </section>
                    </div>
                </div>

                {{-- BLOC 2 : COMPTE & BILLETTERIE --}}
                <div class="rounded-3xl bg-[#373F51]/70 border border-white/10 px-6 sm:px-10 py-10">
                    <h2 class="text-2xl font-semibold mb-6 text-[#E43F6F]">
                        Compte & billetterie
                    </h2>

                    <div class="space-y-6 text-sm text-[#EBCBC2]">
                        <section>
                            <h3 class="font-semibold text-white mb-2">4. Compte utilisateur</h3>
                            <p>
                                La création d’un compte est nécessaire pour accéder à la billetterie.
                                L’utilisateur est responsable de la confidentialité de ses identifiants.
                            </p>
                        </section>

                        <section>
                            <h3 class="font-semibold text-white mb-2">5. Billetterie</h3>
                            <p class="mb-2">
                                Les billets sont délivrés sous forme électronique après validation du paiement.
                            </p>
                            <p>
                                Les prix sont indiqués en euros TTC. Les paiements sont sécurisés via un prestataire
                                externe.
                            </p>
                        </section>
                    </div>
                </div>

                {{-- BLOC 3 : RESPONSABILITÉS & DROIT --}}
                <div class="rounded-3xl bg-[#373F51]/70 border border-white/10 px-6 sm:px-10 py-10">
                    <h2 class="text-2xl font-semibold mb-6 text-[#E43F6F]">
                        Responsabilités & cadre légal
                    </h2>

                    <div class="space-y-6 text-sm text-[#EBCBC2]">
                        <section>
                            <h3 class="font-semibold text-white mb-2">Responsabilité & données</h3>
                            <p class="mb-2">
                                L’éditeur ne peut être tenu responsable de l’annulation ou de la modification d’un
                                événement.
                            </p>
                            <p>
                                Les données personnelles sont traitées conformément au RGPD.
                                Contact : <strong>contact@festival-calessong.com</strong>
                            </p>
                        </section>

                        <section>
                            <h3 class="font-semibold text-white mb-2">Droit applicable</h3>
                            <p>
                                Les présentes CGU sont soumises au droit français.
                                Tout litige relèvera des tribunaux compétents d’ANGERS.
                            </p>
                        </section>
                    </div>
                </div>
            </div>
        </section>
    </main>
</x-guest-layout>
