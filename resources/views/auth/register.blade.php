<x-guest-layout>
    {{-- Optionnel : message de statut au‑dessus du formulaire --}}
    {{-- <x-auth-session-status class="mb-4" :status="session('status')" /> --}}

    <div class="justify-center pt-10 pb-12 bg-gray-100">
        <x-register-form
            :action="route('register')"
            :show-error="$errors->any()"
        />
    </div>
    
</x-guest-layout>