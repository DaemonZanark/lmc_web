@props([
    'action' => route('register'),
    'method' => 'POST',
    'showError' => false,
    'countries' => ['FR' => 'France', 'BE' => 'Belgique', 'CH' => 'Suisse'], // tableau ['FR' => 'France', ...]
])

<section class="mx-auto max-w-md rounded-lg bg-white pb-10 shadow-sm">
    {{-- Bandeau titre --}}
    <div class="h-20 rounded-t-lg bg-[#f5667a] px-8 flex items-center">
        <h1 class="text-2xl font-semibold text-white">S’inscrire</h1>
    </div>

    <div class="px-8 pt-6 space-y-6">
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

            {{-- Nom --}}
            <div class="space-y-1">
                <label for="name" class="text-sm font-medium text-gray-900">
                    Nom <span class="text-[#f5667a]">*</span>
                </label>
                <input
                    id="name"
                    name="name"
                    type="text"
                    value="{{ old('name') }}"
                    class="block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm text-gray-900 focus:border-[#00a0df] focus:outline-none focus:ring-1 focus:ring-[#00a0df]"
                    placeholder="Entrez votre nom"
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
                    required
                >
                @error('phone')
                    <p class="text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- Pays --}}
            <div class="space-y-1">
                <label for="country" class="text-sm font-medium text-gray-900">
                    Pays de résidence <span class="text-[#f5667a]">*</span>
                </label>
                <div class="relative">
                    <select
                        id="country"
                        name="country"
                        class="block w-full appearance-none rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-900 focus:border-[#00a0df] focus:outline-none focus:ring-1 focus:ring-[#00a0df]"
                        required
                    >
                        <option value="">Sélectionnez votre pays</option>
                        @foreach($countries as $code => $label)
                            <option value="{{ $code }}" @selected(old('country') == $code)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <span class="pointer-events-none absolute inset-y-0 right-3 flex items-center text-gray-500">
                        ▾
                    </span>
                </div>
                @error('country')
                    <p class="text-xs text-red-500">{{ $message }}</p>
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
