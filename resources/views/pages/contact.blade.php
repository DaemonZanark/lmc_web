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
                        Contactez-nous
                    </span>
                </h1>

                <p class="text-[#EBCBC2] max-w-2xl mx-auto">
                    Une question, un partenariat ou une demande d’information ?
                    L’équipe Cale Son vous répond.
                </p>
            </div>
        </section>

        {{-- CONTENU --}}
        <section class="relative pb-24">
            <div class="absolute inset-0 pointer-events-none">
                <div class="absolute left-1/2 bottom-0 -translate-x-1/2 h-[22rem] w-[22rem] rounded-full bg-[#EBCBC2]/25 blur-3xl"></div>
            </div>

            <div class="relative max-w-5xl mx-auto px-4 space-y-10">

                {{-- BLOC 1 : INFORMATIONS DE CONTACT --}}
                <div class="rounded-3xl bg-[#373F51]/70 border border-white/10 px-6 sm:px-10 py-10">
                    <h2 class="text-2xl font-semibold mb-6 text-[#E43F6F]">
                        Informations de contact
                    </h2>

                    <div class="grid gap-6 sm:grid-cols-3 text-sm text-[#EBCBC2]">
                        <div>
                            <p class="font-semibold text-white mb-1">Adresse</p>
                            <p>ANGERS, France</p>
                        </div>

                        <div>
                            <p class="font-semibold text-white mb-1">Email</p>
                            <p>contact@festival-calesSon.com</p>
                        </div>

                        <div>
                            <p class="font-semibold text-white mb-1">Organisation</p>
                            <p>Les Merges Conflicateurs</p>
                        </div>
                    </div>
                </div>

                {{-- BLOC 2 : FORMULAIRE DE CONTACT --}}
                <div class="rounded-3xl bg-[#373F51]/70 border border-white/10 px-6 sm:px-10 py-10">
                    <h2 class="text-2xl font-semibold mb-6 text-[#E43F6F]">
                        Envoyer un message
                    </h2>

                    <form method="POST" action="{{ route('contact.envoyer') }}" class="space-y-6">
                        @csrf

                        <div class="grid gap-6 sm:grid-cols-2">
                            <div>
                                <label class="block text-sm text-white mb-2">Nom</label>
                                <input type="text" name="name"
                                    class="w-full rounded-xl bg-black/30 border border-white/10 px-4 py-3 text-sm text-white placeholder-[#EBCBC2]/50 focus:outline-none focus:border-[#F56476]"
                                    placeholder="Votre nom">
                            </div>

                            <div>
                                <label class="block text-sm text-white mb-2">Email</label>
                                <input type="email" name="email"
                                    class="w-full rounded-xl bg-black/30 border border-white/10 px-4 py-3 text-sm text-white placeholder-[#EBCBC2]/50 focus:outline-none focus:border-[#008DD5]"
                                    placeholder="votre@email.com">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm text-white mb-2">Sujet</label>
                            <input type="text" name="subject"
                                class="w-full rounded-xl bg-black/30 border border-white/10 px-4 py-3 text-sm text-white placeholder-[#EBCBC2]/50 focus:outline-none focus:border-[#E43F6F]"
                                placeholder="Objet de votre message">
                        </div>

                        <div>
                            <label class="block text-sm text-white mb-2">Message</label>
                            <textarea name="message" rows="5"
                                class="w-full rounded-xl bg-black/30 border border-white/10 px-4 py-3 text-sm text-white placeholder-[#EBCBC2]/50 focus:outline-none focus:border-[#F56476]"
                                placeholder="Écrivez votre message ici..."></textarea>
                        </div>

                        <div class="pt-2">
                            <button type="submit"
                                class="inline-flex items-center justify-center rounded-full bg-gradient-to-r from-[#008DD5] to-[#E43F6F] px-8 py-3 text-sm font-semibold text-white hover:scale-105 transition-transform shadow-lg shadow-[#008DD5]/30">
                                Envoyer le message
                            </button>
                        </div>
                    </form>
                </div>

                {{-- BLOC 3 : PARTENARIATS --}}
                <div class="rounded-3xl bg-[#373F51]/70 border border-white/10 px-6 sm:px-10 py-10">
                    <h2 class="text-2xl font-semibold mb-6 text-[#E43F6F]">
                        Partenariats & presse
                    </h2>

                    <div class="space-y-4 text-sm text-[#EBCBC2]">
                        <p>
                            Vous souhaitez devenir partenaire du festival, sponsoriser un événement
                            ou obtenir des informations presse ?
                        </p>
                        <p>
                            Contactez-nous directement à l’adresse :
                            <strong class="text-white">partenariats@festival-calesSon.com</strong>
                        </p>
                    </div>
                </div>

            </div>
        </section>
    </main>
</x-guest-layout>
