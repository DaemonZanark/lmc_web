<x-app-layout bodyClass="bg-[#0E1016]">
    @section('without-loader', false)
    {{-- BACKGROUND EFFECTS --}}
    <div class="absolute inset-0 pointer-events-none">
        <div class="absolute -left-40 -top-40 h-96 w-96 rounded-full bg-[#008DD5]/40 blur-3xl"></div>
        <div class="absolute right-0 top-20 h-[28rem] w-[28rem] rounded-full bg-[#F56476]/40 blur-3xl"></div>
        <div class="absolute inset-0 opacity-15 mix-blend-soft-light"
            style="background-image: radial-gradient(circle at 0 0,#EBCBC2 0,transparent 55%), radial-gradient(circle at 100% 100%,#F56476 0,transparent 55%);">
        </div>
    </div>

    <x-slot name="header">
        <h1 class="text-2xl font-semibold text-[#ffffff]">
            Mon profil
        </h1>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">

            <section class="rounded-lg bg-white shadow-sm overflow-hidden">
                {{-- Bandeau titre --}}
                <div class="h-16 bg-[#f5667a] px-6 flex items-center">
                    <h2 class="text-xl font-semibold text-white">
                        Informations personnelles
                    </h2>
                </div>

                <div class="px-6 py-6 space-y-6">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </section>

            <section class="mt-8 rounded-lg bg-white shadow-sm overflow-hidden">
                <div class="h-16 bg-[#373f51] px-6 flex items-center">
                    <h2 class="text-xl font-semibold text-white">
                        Mot de passe
                    </h2>
                </div>

                <div class="px-6 py-6 space-y-6">
                    @include('profile.partials.update-password-form')
                </div>
            </section>

            <section class="mt-8 rounded-lg bg-white shadow-sm overflow-hidden">
                <div class="h-16 bg-red-600 px-6 flex items-center">
                    <h2 class="text-xl font-semibold text-white">
                        Supprimer le compte
                    </h2>
                </div>

                <div class="px-6 py-6 space-y-6">
                    @include('profile.partials.delete-user-form')
                </div>
            </section>

        </div>
    </div>
</x-app-layout>
