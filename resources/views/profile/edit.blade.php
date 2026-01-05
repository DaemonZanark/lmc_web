<x-app-layout>
    @section('without-loader', false)


    <x-slot name="header">
        <h1 class="text-2xl font-semibold text-[#373f51]">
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