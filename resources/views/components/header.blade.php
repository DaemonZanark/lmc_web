@props(['loginUrl' => route('dashboard')])

<header class="w-full bg-[#373f51] text-white">

    <div class="mx-auto flex h-20 max-w-max items-center justify-between px-8">
        {{-- Logo --}}
        <div class="flex items-center mx-4">
            <div class="flex h-16 w-20 items-center justify-center rounded-sm">
                <span class="text-xl font-normal">
                    <a href="/">
                        <img src="{{ asset('assets/img/festival-cale-son-logo.png') }}" alt="Logo LMC">
                    </a>

                </span>
            </div>
        </div>
        {{-- Nav centre --}}
        <nav class="flex items-center gap-20 text-sm">

            <div>
                <span><a href="{{ route('welcome') }}" class="hover:text-red-500">Accueil</a></span>
            </div>

            {{-- Festivals & Événements --}}
            <div x-data="{ open: false }" class="relative">
                <button
                    @click="open = !open"
                    @click.outside="open = false"
                    class="flex items-center gap-1 hover:opacity-80 focus-visible:outline focus-visible:outline-2 focus-visible:outline-white"
                >
                    <span>Festivals &amp; Événements</span>
                    <span class="ms-1">
                        <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                        </svg>
                    </span>
                </button>

                <div
                    x-show="open"
                    x-transition
                    class="absolute left-0 mt-2 w-56 rounded-md bg-white text-gray-900 shadow-lg z-50"
                >
                    <a href="{{ route('actu') }}"
                    class="block px-4 py-2 text-sm hover:bg-red-100">
                        Actualités
                    </a>
                    <a href="{{ route('programmation.index') }}" class="block px-4 py-2 text-sm hover:bg-red-100">
                        Agenda des festivals
                    </a>
                </div>
            </div>

            {{-- Autres --}}
            <div x-data="{ open: false }" class="relative">
                <button
                    @click="open = !open"
                    @click.outside="open = false"
                    class="flex items-center gap-1 hover:opacity-80 focus-visible:outline focus-visible:outline-2 focus-visible:outline-white"
                >
                    <span>Autres</span>
                    <span class="ms-1">
                        <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                        </svg>
                    </span>
                </button>

                <div
                    x-show="open"
                    x-transition
                    class="absolute left-0 mt-2 w-48 rounded-md bg-white text-gray-900 shadow-lg z-50"
                >
                    <a href="{{ route('about') }}" class="block px-4 py-2 text-sm hover:bg-red-100">
                        À propos
                    </a>
                    <a href="{{ route('contact') }}" class="block px-4 py-2 text-sm hover:bg-red-100">
                        Contact
                    </a>
                </div>
            </div>

            @guest
                <div>
                    <span><a href="{{ route('login') }}" class="hover:text-red-500">Connexion / Inscription</a></span>
                </div>
            @endguest

            {{-- Menu utilisateur connecté : profil + logout --}}
            @auth
                {{-- Devenir membre --}}
                <div x-data="{ open: false }" class="relative">
                    <button
                        @click="open = !open"
                        @click.outside="open = false"
                        class="flex items-center flex-row gap-1 hover:opacity-80 focus-visible:outline focus-visible:outline-2 focus-visible:outline-white"
                    >
                        <span>Devenir un membre</span>
                        <span class="ms-1">
                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                </svg>
            </span>
                    </button>
                    <div
                        x-show="open"
                        x-transition
                        class="absolute left-0 mt-2 w-48 rounded-md bg-white text-gray-900 shadow-lg z-50"
                    >
                        <a href="{{ route('demandes.create') }}" class="block px-4 py-2 text-sm hover:bg-red-100">
                            Faire une demande
                        </a>
                        <a href="{{ route('demandes.mes-demandes') }}" class="block px-4 py-2 text-sm hover:bg-red-100">
                            Mes demandes
                        </a>
                    </div>
                </div>

                {{-- Mes réservations --}}
                <div>
                    <span><a href="{{ route('reservations.index') }}" class="hover:text-red-500">Mes réservations</a></span>
                </div>

                {{-- Panier --}}
                <div>
                    <a href="{{ route('panier.index')}}" class="border-gray-100">
                        <ion-icon name="cart-outline" class="w-7 h-7"></ion-icon>
                    </a>
                </div>

                {{-- Profil utilisateur --}}
                <div x-data="{ open: false }" class="relative">
                    <button
                        @click="open = !open"
                        @click.outside="open = false"
                        class="inline-flex items-center gap-3 rounded-full bg-[#424a59]/90 px-3 py-1.5 text-xs shadow-sm hover:bg-[#454f60] focus-visible:outline focus-visible:outline-2 focus-visible:outline-white"
                    >
                        {{-- Avatar --}}
                        <div class="relative flex h-9 w-9 items-center justify-center rounded-full overflow-hidden bg-[#0E1016] border border-white/15">
                            @if (Auth::user()->profile_photo)
                                <img
                                    src="{{ asset('storage/'.Auth::user()->profile_photo) }}"
                                    alt="Photo de profil"
                                    class="h-full w-full object-cover"
                                >
                            @else
                                <ion-icon name="person-circle-outline" class="h-7 w-7 text-white/70"></ion-icon>
                            @endif
                        </div>

                        {{-- Nom --}}
                        <span class="text-sm truncate max-w-[140px]">
                {{ Auth::user()->name }}
            </span>

                        {{-- Chevron --}}
                        <svg class="ms-1 h-3 w-3 fill-current text-white/80" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                        </svg>
                    </button>

                    {{-- Menu déroulant --}}
                    <div
                        x-show="open"
                        x-transition
                        class="absolute right-0 mt-2 w-48 rounded-md bg-white text-gray-900 shadow-lg z-50"
                    >
                        <a href="{{ $loginUrl ?? route('dashboard') }}"
                           class="block px-4 py-2 text-sm hover:bg-red-100">
                            Mon espace
                        </a>

                        <a href="{{ route('profile.edit') }}"
                           class="block px-4 py-2 text-sm hover:bg-red-100">
                            Profil
                        </a>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button
                                type="submit"
                                class="w-full text-left px-4 py-2 text-sm hover:bg-red-100"
                            >
                                Déconnexion
                            </button>
                        </form>
                    </div>
                </div>
            @endauth

        </nav>
    </div>
</header>
