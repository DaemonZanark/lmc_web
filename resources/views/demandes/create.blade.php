<x-app-layout>
    <div class="max-w-3xl mx-auto px-4 py-8">
        <h1 class="text-2xl font-semibold mb-6">Faire une nouvelle demande de profil</h1>

        @if (session('success'))
            <div class="mb-4 p-4 bg-green-100 text-green-800 rounded">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-4 p-4 bg-red-100 text-red-800 rounded">
                {{ session('error') }}
            </div>
        @endif

        <form method="POST" action="{{ route('demandes.store') }}" class="space-y-6">
            @csrf

            <div>
                <x-input-label for="type_profil" :value="__('Type de profil')" />
                <select id="type_profil" name="type_profil" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="">-- Sélectionnez un type de profil --</option>
                    <option value="intervenant" {{ old('type_profil') == 'intervenant' ? 'selected' : '' }}>Intervenant</option>
                    <option value="artiste" {{ old('type_profil') == 'artiste' ? 'selected' : '' }}>Artiste</option>
                    <option value="animateur" {{ old('type_profil') == 'animateur' ? 'selected' : '' }}>Animateur</option>
                </select>
                <x-input-error class="mt-2" :messages="$errors->get('type_profil')" />
            </div>

            <div>
                <x-input-label for="domaine_competence" :value="__('Domaine de compétence (optionnel)')" />
                <x-text-input id="domaine_competence" name="domaine_competence" type="text" class="mt-1 block w-full" :value="old('domaine_competence')" autocomplete="domaine_competence" />
                <x-input-error class="mt-2" :messages="$errors->get('domaine_competence')" />
            </div>

            <div>
                <x-input-label for="motivation" :value="__('Motivation')" />
                <textarea id="motivation" name="motivation" rows="5" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">{{ old('motivation') }}</textarea>
                <x-input-error class="mt-2" :messages="$errors->get('motivation')" />
            </div>
            <div>
                <x-input-label for="experience" :value="__('Expérience (optionnel)')" />
                <textarea id="experience" name="experience" rows="5" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">{{ old('experience') }}</textarea>
                <x-input-error class="mt-2" :messages="$errors->get('experience')" />
            </div>      

            <div>
                <x-primary-button>{{ __('Envoyer la demande') }}</x-primary-button>
            </div>
        </form>
    </div>
</x-app-layout>