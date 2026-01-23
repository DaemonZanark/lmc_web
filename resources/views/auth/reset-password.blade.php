<x-guest-layout bodyClass="bg-[#0E1016]">
    <main class="min-h-screen flex items-center justify-center text-white px-4">

        {{-- BACKGROUND GLOW --}}
        <div class="absolute inset-0 pointer-events-none">
            <div class="absolute -left-40 -top-40 h-96 w-96 rounded-full bg-[#008DD5]/40 blur-3xl"></div>
            <div class="absolute right-0 top-32 h-[28rem] w-[28rem] rounded-full bg-[#F56476]/40 blur-3xl"></div>
        </div>

        {{-- CARD --}}
        <div class="relative w-full max-w-md rounded-3xl bg-[#373F51]/70 border border-white/10 px-8 py-10">

            {{-- TITLE --}}
            <div class="text-center mb-8">
                <h1 class="text-2xl font-bold mb-2">
                    <span class="bg-gradient-to-r from-[#008DD5] via-[#F56476] to-[#E43F6F] bg-clip-text text-transparent">
                        Réinitialiser le mot de passe
                    </span>
                </h1>
                <p class="text-sm text-[#EBCBC2]">
                    Choisis un nouveau mot de passe pour sécuriser ton compte.
                </p>
            </div>

            <form method="POST" action="{{ route('password.store') }}" class="space-y-5">
                @csrf

                <!-- Password Reset Token -->
                <input type="hidden" name="token" value="{{ $request->route('token') }}">

                <!-- Email -->
                <div>
                    <x-input-label for="email" value="Email" class="text-[#ffffff]" />
                    <x-text-input
                        id="email"
                        type="email"
                        name="email"
                        :value="old('email', $request->email)"
                        required
                        autofocus
                        autocomplete="username"
                        class="mt-1 w-full rounded-xl bg-[#0E1016]/60 border-white/10 text-white placeholder:text-white/40 focus:border-[#F56476] focus:ring-[#F56476]"
                    />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <!-- Password -->
                <div>
                    <x-input-label for="password" value="Nouveau mot de passe" class="text-[#ffffff]" />
                    <x-text-input
                        id="password"
                        type="password"
                        name="password"
                        required
                        autocomplete="new-password"
                        class="mt-1 w-full rounded-xl bg-[#0E1016]/60 border-white/10 text-white focus:border-[#F56476] focus:ring-[#F56476]"
                    />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <!-- Confirm Password -->
                <div>
                    <x-input-label for="password_confirmation" value="Confirmation" class="text-[#ffffff]" />
                    <x-text-input
                        id="password_confirmation"
                        type="password"
                        name="password_confirmation"
                        required
                        autocomplete="new-password"
                        class="mt-1 w-full rounded-xl bg-[#0E1016]/60 border-white/10 text-white focus:border-[#F56476] focus:ring-[#F56476]"
                    />
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                </div>

                <!-- Submit -->
                <div class="pt-4">
                    <button
                        type="submit"
                        class="w-full rounded-xl py-3 font-semibold bg-gradient-to-r from-[#008DD5] to-[#F56476] hover:opacity-90 transition"
                    >
                        Réinitialiser le mot de passe
                    </button>
                </div>
            </form>
        </div>
    </main>
</x-guest-layout>
