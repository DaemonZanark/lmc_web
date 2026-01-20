@props([
    'action' => route('register'),
    'method' => 'POST',
    'showError' => false,
    'countries' => \App\Models\Pay::all(),
])
<div class="mx-auto max-w-md h-20 rounded-lg bg-[#f5667a] px-8 flex items-center justify-between shadow-sm">
    <h1 class="text-3xl text-white">Inscription</h1>
    <ion-icon class="text-white w-10 h-10" name="musical-notes-outline"></ion-icon>
</div>
<section class="mx-auto max-w-md rounded-lg bg-white mt-2 pb-10 shadow-sm">
    
    <div class="px-8 pt-2 space-y-6">
        {{-- Alerte erreur --}}
        @if($showError && $errors->any())
            <div class="flex items-start gap-3 rounded-full border border-[#f5667a] bg-[#fff5f7] px-5 py-3 text-sm text-[#333]">
                <div
                    class="flex h-8 w-8 items-center justify-center rounded-full bg-[#f5667a] text-white text-xl font-bold">
                    !
                </div>
                <p>Erreur lors de l’inscription, merci de vérifier vos informations.</p>
            </div>
        @endif

        <form method="POST" action="{{ $action }}" class="space-y-5">
            @csrf

            {{-- last_name --}}
            <div class="space-y-1">
                <label for="last_name" class="text-sm font-medium text-gray-900">
                    Nom <span class="text-[#f5667a]">*</span>
                </label>
                <input
                    id="last_name"
                    name="last_name"
                    type="text"
                    value="{{ old('last_name') }}"
                    class="block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm text-gray-900 focus:border-[#00a0df] focus:outline-none focus:ring-1 focus:ring-[#00a0df]"
                    placeholder="Entrez votre nom de famille"
                    required
                >
                @error('last_name')
                    <p class="text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- first_name --}}
            <div class="space-y-1">
                <label for="first_name" class="text-sm font-medium text-gray-900">
                    Prénom <span class="text-[#f5667a]">*</span>
                </label>
                <input
                    id="first_name"
                    name="first_name"
                    type="text"
                    value="{{ old('first_name') }}"
                    class="block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm text-gray-900 focus:border-[#00a0df] focus:outline-none focus:ring-1 focus:ring-[#00a0df]"
                    placeholder="Entrez votre prénom"
                    required
                >
                @error('first_name')
                    <p class="text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>


            {{-- Nom --}}
            <div class="space-y-1">
                <label for="name" class="text-sm font-medium text-gray-900">
                    Nom d'utilisateur <span class="text-[#f5667a]">*</span>
                </label>
                <input
                    id="name"
                    name="name"
                    type="text"
                    value="{{ old('name') }}"
                    class="block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm text-gray-900 focus:border-[#00a0df] focus:outline-none focus:ring-1 focus:ring-[#00a0df]"
                    placeholder="Entrez un nom d'utilisateur"
                    required
                    autocomplete="name"
                >
                @error('name')
                    <p class="text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>

            
            {{-- Email --}}
            <div class="space-y-1">
                <label for="email" class="text-sm font-medium text-gray-900">
                    Email <span class="text-[#f5667a]">*</span>
                </label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    class="block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm text-gray-900 focus:border-[#00a0df] focus:outline-none focus:ring-1 focus:ring-[#00a0df]"
                    placeholder="Entrez votre adresse mail"
                    required
                    autocomplete="email"
                >
                @error('email')
                    <p class="text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- Mot de passe --}}
            <div class="space-y-1">
                <label for="password" class="text-sm font-medium text-gray-900">
                    Mot de passe <span class="text-[#f5667a]">*</span>
                </label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    class="block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm text-gray-900 focus:border-[#00a0df] focus:outline-none focus:ring-1 focus:ring-[#00a0df]"
                    placeholder="Entrez votre mot de passe"
                    required autocomplete="new-password"
                >
                @error('password')
                    <p class="text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- Confirmation --}}
            <div class="space-y-1">
                <label for="password_confirmation" class="text-sm font-medium text-gray-900">
                    Confirmation de mot de passe <span class="text-[#f5667a]">*</span>
                </label>
                <input
                    id="password_confirmation"
                    name="password_confirmation"
                    type="password"
                    class="block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm text-gray-900 focus:border-[#00a0df] focus:outline-none focus:ring-1 focus:ring-[#00a0df]"
                    placeholder="Entrez votre mot de passe à nouveau"
                    required
                    autocomplete="new-password"
                >
            </div>

            {{-- Téléphone --}}
            <div class="space-y-1">
                <label for="phone" class="text-sm font-medium text-gray-900">
                    Numéro de téléphone <span class="text-[#f5667a]"></span>
                </label>
                <input
                    id="phone"
                    name="phone"
                    type="tel"
                    value="{{ old('phone') }}"
                    class="block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm text-gray-900 focus:border-[#00a0df] focus:outline-none focus:ring-1 focus:ring-[#00a0df]"
                    placeholder="Entrez votre numéro de téléphone"
                >
                @error('phone')
                    <p class="text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>
            
            {{-- Pays avec drapeaux (utilise l'accessor getCodeAttribute) --}}
            <div>
                <label for="idpays" class="block text-gray-900 text-sm font-medium mb-2">
                    Pays de résidence <span class="text-red-400">*</span>
                </label>
                <div class="relative">
                    <select 
                        name="idpays" 
                        id="idpays" 
                        class="w-full pl-14 pr-10 py-3 bg-white/5 border border-white/10 rounded-xl text-gray-900 focus:ring-2 focus:ring-[#008DD5] focus:border-transparent transition-all duration-200 appearance-none cursor-pointer hover:bg-white/10"
                        required
                        onchange="updateFlag(this)"
                        placeholder="Sélectionner votre pays"
                    >
                        <option value="" data-code="" class="bg-white">Sélectionnez votre pays</option>
                        @foreach($countries as $country)
                            <option 
                                value="{{ $country->idpays }}" 
                                data-code="{{ strtolower($country->code) }}"
                                class="bg-white"
                                {{ old('idpays') == $country->idpays ? 'selected' : '' }}
                            >
                                {{ $country->nompays }}
                            </option>
                        @endforeach
                    </select>
                    
                    {{-- Drapeau dynamique --}}
                    <span id="selected-flag" class="absolute left-4 top-1/2 -translate-y-1/2 text-2xl pointer-events-none">
                        🌍 
                    </span>
                    
                    {{-- Icône chevron --}}
                    <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none">
                        <svg class="w-5 h-5 text-white/40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </div>
                </div>
                @error('idpays')
                    <p class="flex items-center gap-1 text-red-400 text-xs mt-1.5">
                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                        </svg>
                        {{ $message }}
                    </p>
                @enderror
            </div>
             
            {{-- Code postal --}}
            <div class="space-y-1">
                <label for="zip" class="text-sm font-medium text-gray-900">
                    Code Postal <span class="text-[#f5667a]">*</span>
                </label>
                <input
                    id="zip"
                    name="zip"
                    type="text"
                    value="{{ old('zip') }}"
                    class="block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm text-gray-900 focus:border-[#00a0df] focus:outline-none focus:ring-1 focus:ring-[#00a0df]"
                    placeholder="Entrez votre code postal"
                    required
                >
                @error('zip')
                    <p class="text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- Lien vers la page de connexion --}}
            <div class="flex flex-col items-center pt-4">
                <a href="{{ route('login') }}"
                       class="text-sm text-[#00a0df] underline-offset-2 hover:underline">
                    Déjà inscrit ? Connectez-vous !
                </a>
            </div>

            {{-- Bouton --}}
            <div class="pt-2">
                <button
                    type="submit"
                    class="mx-auto flex h-11 w-40 items-center justify-center rounded-full bg-[#00a0df] text-sm font-medium text-white shadow hover:bg-[#008cc2] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#00a0df]"
                >
                    S’inscrire
                </button>
            </div>

            
        </form>
    </div>
</section>

{{-- Script pour mettre à jour le drapeau --}}
<script>
    function updateFlag(select) {
        const selectedOption = select.options[select.selectedIndex];
        const countryCode = selectedOption.getAttribute('data-code');
        const flagElement = document.getElementById('selected-flag');
        
        if (countryCode && countryCode !== '') {
            // Utilise flag-icons CSS
            flagElement.innerHTML = `<span class="fi fi-${countryCode}"></span>`;
        } else {
            flagElement.textContent = '🌍';
        }
    }

    // Met à jour le drapeau au chargement si un pays est pré-sélectionné
    document.addEventListener('DOMContentLoaded', function() {
        const select = document.getElementById('idpays');
        if (select.value) {
            updateFlag(select);
        }
    });
</script>
