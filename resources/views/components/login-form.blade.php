@props([
    'action' => route('login'),
    'method' => 'POST',
    'showError' => false,
])

<section class="mx-auto max-w-md rounded-lg bg-white pb-10 shadow-sm">
    {{-- Bandeau titre --}}
    <div class="h-20 rounded-t-lg bg-[#f5667a] px-8 flex items-center">
        <h1 class="text-3xl font-semibold text-white">Se Connecter</h1>
    </div>

    <div class="px-8 pt-6 space-y-6">
        {{-- Alerte erreur --}}
        @if($showError && $errors->any())
            <div class="flex items-start gap-3 rounded-full border border-[#f5667a] bg-[#fff5f7] px-5 py-3 text-sm text-[#333]">
                <div
                    class="flex h-10 w-10 items-center justify-center rounded-full bg-[#f5667a] text-white text-2xl font-bold">
                    !
                </div>
                <p>Erreur lors de la connexion, merci de vérifier vos informations</p>
            </div>
        @endif

        <form method="POST" action="{{ $action }}" class="space-y-6">
            @csrf

            {{-- Email --}}
            <div class="space-y-1">
                <label for="email" class="text-lg font-medium text-gray-900">
                    Email <span class="text-[#f5667a]">*</span>
                </label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    class="block w-full rounded-lg border border-gray-300 px-4 py-3 text-sm text-gray-900 focus:border-[#00a0df] focus:outline-none focus:ring-1 focus:ring-[#00a0df]"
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
                <label for="password" class="text-lg font-medium text-gray-900">
                    Mot de passe <span class="text-[#f5667a]">*</span>
                </label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    class="block w-full rounded-lg border border-gray-300 px-4 py-3 text-sm text-gray-900 focus:border-[#00a0df] focus:outline-none focus:ring-1 focus:ring-[#00a0df]"
                    placeholder="Entrez votre mot de passe"
                    required
                    autocomplete="current-password"
                >
                @error('password')
                    <p class="text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="inline-flex items-center">
                    <input
                        type="checkbox"
                        name="remember"
                        class="h-4 w-4 rounded border-gray-300 text-[#f5667a] focus:ring-[#f5667a]"
                        {{ old('remember') ? 'checked' : '' }}
                    >
                    <span class="ms-2 text-sm text-gray-900">Se souvenir de moi</span>
                </label>
            </div>

            {{-- Lien mot de passe oublié --}}
            <div>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}"
                       class="text-sm text-[#00a0df] underline-offset-2 hover:underline">
                        Mot de passe oublié ?
                    </a>
                @endif
            </div>

            <div>
                <a href="{{ route('register') }}"
                       class="text-sm text-[#00a0df] underline-offset-2 hover:underline">
                        Pas encore de compte ? Inscrivez-vous !
                </a>
            </div>

            

            {{-- Bouton --}}
            <div class="pt-2">
                <button
                    type="submit"
                    class="mx-auto flex h-11 w-40 items-center justify-center rounded-full bg-[#00a0df] text-sm font-medium text-white shadow hover:bg-[#008cc2] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#00a0df]"
                >
                    Connexion
                </button>
            </div>
        </form>
    </div>
</section>
