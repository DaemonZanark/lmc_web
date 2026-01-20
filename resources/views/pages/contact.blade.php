<x-guest-layout bodyClass="bg-[#0E1016]">
    <section class="relative min-h-screen flex items-center justify-center">
        <div class="absolute inset-0">
            {{-- halo coloré + texture --}}
            <div class="pointer-events-none absolute -left-40 -top-40 h-96 w-96 rounded-full bg-[#F56476]/40 blur-3xl">
            </div>
            <div
                class="pointer-events-none absolute right-0 bottom-0 h-[28rem] w-[28rem] rounded-full bg-[#008DD5]/40 blur-3xl">
            </div>
            <div class="absolute inset-0 opacity-15 mix-blend-soft-light"
                style="background-image: radial-gradient(circle at 0 0,#EBCBC2 0,transparent 55%), radial-gradient(circle at 100% 100%,#F56476 0,transparent 55%);">
            </div>
        </div>
        <div class="py-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="bg-white shadow rounded-lg p-6">
                    <h2 class="text-lg font-semibold mb-4">Contact</h2>
                    <p class="text-gray-600">Contenu de la page Contact...</p>
                </div>
            </div>
        </div>
    </section>
</x-guest-layout>
