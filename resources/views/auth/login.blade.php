{{-- resources/views/auth/login.blade.php --}}
<x-guest-layout bodyClass="bg-[#0E1016]">
    {{-- Message de statut (optionnel, au-dessus du formulaire) --}}
    {{-- <x-auth-session-status class="mb-4" :status="session('status')" /> --}}
    {{-- HERO --}}
    <section class="relative pt-10 pb-10">
        <div class="absolute inset-0">
            <div class="pointer-events-none absolute -left-40 -top-40 h-96 w-96 rounded-full bg-[#F56476]/50 blur-3xl">
            </div>
            <div
                class="pointer-events-none absolute right-0 top-20 h-[28rem] w-[28rem] rounded-full bg-[#008DD5]/50 blur-3xl">
            </div>
            <div class="absolute inset-0 opacity-15 mix-blend-soft-light"
                style="background-image: radial-gradient(circle at 0 0,#EBCBC2 0,transparent 55%), radial-gradient(circle at 100% 100%,#F56476 0,transparent 55%);">
            </div>
        </div>
    </section>
    <div class="justify-center pb-10">
        <x-login-form :action="route('login')" :show-error="$errors->any()" />
    </div>
</x-guest-layout>
