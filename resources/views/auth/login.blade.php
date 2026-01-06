{{-- resources/views/auth/login.blade.php --}}
<x-guest-layout>
    {{-- Message de statut (optionnel, au-dessus du formulaire) --}}
    {{-- <x-auth-session-status class="mb-4" :status="session('status')" /> --}}

    <div class="justify-center pt-36 pb-12 bg-gray-100">
        <x-login-form
            :action="route('login')"
            :show-error="$errors->any()"
        />
    </div>
</x-guest-layout>

