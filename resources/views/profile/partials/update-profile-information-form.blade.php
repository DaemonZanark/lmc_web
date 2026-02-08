<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('Profile Information') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            {{ __("Update your account's profile information and email address.") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        {{-- Bloc photo de profil --}}
        <div class="mt-6 rounded-2xl bg-[#1B1F2A] border border-white/10 p-4 sm:p-5 space-y-4">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <h3 class="text-sm font-semibold text-white">
                        Photo de profil
                    </h3>
                    <p class="text-xs text-white/60 mt-1">
                        JPG, PNG, WEBP – max 5 Mo. Taille recommandée 160x160px.
                    </p>
                </div>

                @if ($user->profile_photo)
                    <img
                        src="{{ asset('storage/'.$user->profile_photo) }}"
                        alt="Photo de profil actuelle"
                        class="h-16 w-16 rounded-full object-cover border border-white/20 shadow-md"
                    >
                @else
                    <div class="h-16 w-16 rounded-full bg-[#0E1016] border border-dashed border-white/20 flex items-center justify-center text-[10px] text-white/40 text-center">
                        Aucune photo
                    </div>
                @endif
            </div>

            {{-- Input file custom --}}
            <div class="space-y-2">
                <label for="profile_photo" class="block text-xs font-medium text-white/70">
                    Nouvelle image
                </label>

                <div class="flex flex-col sm:flex-row sm:items-center gap-3">
                    <label
                        for="profile_photo"
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-[#0E1016] border border-white/10 text-xs text-white/80 cursor-pointer hover:border-[#008DD5] hover:text-white transition"
                    >
                        <ion-icon name="cloud-upload-outline" class="w-4 h-4 text-[#4cc9ff]"></ion-icon>
                        <span>Choisir une image</span>
                    </label>

                    <span id="profile-photo-filename" class="text-[11px] text-white/50 truncate max-w-xs">
                        Aucun fichier sélectionné
                    </span>
                </div>

                <input
                    id="profile_photo"
                    name="profile_photo"
                    type="file"
                    accept="image/*"
                    class="hidden"
                >

                @error('profile_photo')
                <p class="mt-1 text-[11px] text-red-400">{{ $message }}</p>
                @enderror
            </div>

            {{-- Bouton de suppression + option de redimensionnement --}}
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-2 border-t border-white/10">
                <div class="flex items-center gap-3">
                    @if ($user->profile_photo)
                        <button
                            type="button"
                            onclick="document.getElementById('remove_profile_photo_input').value = 1; this.disabled = true; this.classList.add('opacity-60');"
                            class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-[#2C1B1F] border border-red-500/50 text-[11px] text-red-200 hover:bg-red-500/15 transition"
                        >
                            <ion-icon name="trash-outline" class="w-4 h-4"></ion-icon>
                            Supprimer la photo actuelle
                        </button>
                    @endif

                    <input type="hidden" id="remove_profile_photo_input" name="remove_profile_photo" value="0">
                </div>

                <div class="flex items-center gap-2 text-[11px] text-white/50">
                    <input
                        type="checkbox"
                        id="auto_resize_photo"
                        name="auto_resize_photo"
                        value="1"
                        class="rounded border-white/30 bg-[#0E1016] text-[#008DD5] focus:ring-[#008DD5] w-3 h-3"
                    >
                    <label for="auto_resize_photo">
                        Redimensionner automatiquement l’image (max 512x512)
                    </label>
                </div>
            </div>
        </div>


        <div>
            <x-input-label for="name" :value="__('Nom d\'utilisateur')" />
            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="last_name" :value="__('Nom de famille')" />
            <x-text-input id="last_name" name="last_name" type="text" class="mt-1 block w-full" :value="old('last_name', $user->last_name)" required autofocus autocomplete="last_name" />
            <x-input-error class="mt-2" :messages="$errors->get('last_name')" />
        </div>

        <div>
            <x-input-label for="first_name" :value="__('Prénom')" />
            <x-text-input id="first_name" name="first_name" type="text" class="mt-1 block w-full" :value="old('first_name', $user->first_name)" required autofocus autocomplete="first_name" />
            <x-input-error class="mt-2" :messages="$errors->get('first_name')" />
        </div>

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div>
                    <p class="text-sm mt-2 text-gray-800">
                        {{ __('Your email address is unverified.') }}

                        <button form="send-verification" class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            {{ __('Click here to re-send the verification email.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm text-green-600">
                            {{ __('A new verification link has been sent to your email address.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Save') }}</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-gray-600"
                >{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>
@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const input = document.getElementById('profile_photo');
            const labelSpan = document.getElementById('profile-photo-filename');

            if (!input || !labelSpan) return;

            input.addEventListener('change', () => {
                const file = input.files[0];
                labelSpan.textContent = file ? file.name : 'Aucun fichier sélectionné';
            });
        });
    </script>
@endpush
