<x-guest-layout bodyClass="bg-[#0E1016]">
    <main class="text-white min-h-screen flex items-center justify-center px-4">

        {{-- BACKGROUND EFFECTS --}}
        <div class="absolute inset-0 pointer-events-none">
            <div class="absolute -left-40 -top-40 h-96 w-96 rounded-full bg-[#008DD5]/40 blur-3xl"></div>
            <div class="absolute right-0 top-20 h-[28rem] w-[28rem] rounded-full bg-[#F56476]/40 blur-3xl"></div>
            <div class="absolute inset-0 opacity-15 mix-blend-soft-light"
                style="background-image: radial-gradient(circle at 0 0,#EBCBC2 0,transparent 55%), radial-gradient(circle at 100% 100%,#F56476 0,transparent 55%);">
            </div>
        </div>

        {{-- CARD --}}
        <div class="relative w-full max-w-md rounded-3xl bg-[#373F51]/70 border border-white/10 px-8 py-10">

            <h1 class="text-3xl font-bold mb-4 text-center">
                <span class="bg-gradient-to-r from-[#008DD5] via-[#F56476] to-[#E43F6F] bg-clip-text text-transparent">
                    Mot de passe oublié
                </span>
            </h1>

            <p class="text-sm text-[#EBCBC2] text-center mb-6">
                Entrez votre adresse email et nous vous enverrons un lien pour
                réinitialiser votre mot de passe.
            </p>

            {{-- SESSION STATUS --}}
            <x-auth-session-status class="mb-4 text-sm text-[#EBCBC2]" :status="session('status')" />

            <form method="POST" action="{{ route('password.email') }}" class="space-y-6">
                @csrf

                {{-- EMAIL --}}
                <div>
                    <label for="email" class="block text-sm text-white mb-2">
                        Adresse email
                    </label>

                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        placeholder="votre@email.com"
                        class="w-full rounded-xl bg-black/30 border border-white/10 px-4 py-3 text-sm text-white placeholder-[#EBCBC2]/50 focus:outline-none focus:border-[#008DD5]"
                    >

                    <x-input-error :messages="$errors->get('email')" class="mt-2 text-sm" />
                </div>

                {{-- SUBMIT --}}
                <div class="pt-2 text-center">
                    <button
                        type="submit"
                        class="inline-flex items-center justify-center rounded-full bg-gradient-to-r from-[#008DD5] to-[#E43F6F] px-8 py-3 text-sm font-semibold text-white hover:scale-105 transition-transform shadow-lg shadow-[#008DD5]/30"
                    >
                        Envoyer le lien de réinitialisation
                    </button>
                </div>
            </form>
        </div>
    </main>
</x-guest-layout>
