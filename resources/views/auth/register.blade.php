<x-guest-layout>
    {{-- Optionnel : message de statut au‑dessus du formulaire --}}
    {{-- <x-auth-session-status class="mb-4" :status="session('status')" /> --}}

    <div class="justify-center pt-48 pb-12 bg-gray-100">
        <x-register-form
            :action="route('register')"
            :show-error="$errors->any()"
            :countries="[
                'FR' => 'France',
                'BE' => 'Belgique',
                'CH' => 'Suisse',
            ]"
        />
    </div>
</x-guest-layout>