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
                <span><a href="/" class="hover:text-red-500">Accueil</a></span>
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
                    <a href="{{ route('lieux') }}"
                    class="block px-4 py-2 text-sm hover:bg-red-100">
                        Lieux et accès
                    </a>
                    <a href="#"
                    class="block px-4 py-2 text-sm hover:bg-red-100">
                        Archives
                    </a>
                </div>
            </div>

            {{-- Boutique --}}
            <div x-data="{ open: false }" class="relative">
                <button
                    @click="open = !open"
                    @click.outside="open = false"
                    class="flex items-center gap-1 hover:opacity-80 focus-visible:outline focus-visible:outline-2 focus-visible:outline-white"
                >
                    <span>Boutique</span>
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
                    <a href="/billets" class="block px-4 py-2 text-sm hover:bg-red-100">
                        Billets
                    </a>
                    <a href="#" class="block px-4 py-2 text-sm hover:bg-red-100">
                        Merchandising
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
                        <a href="{{ route('demandes.create') }}"
                        class="block px-4 py-2 text-sm hover:bg-red-100">
                            Faire une demande
                        </a>                        
                        
                        <a href="{{ route('demandes.mes-demandes') }}"
                        class="block px-4 py-2 text-sm hover:bg-red-100">
                            Mes demandes
                        </a>

                    </div>
                </div>

                <div x-data="{ open: false }" class="relative">
                    <button
                        @click="open = !open"
                        @click.outside="open = false"
                        class="inline-flex items-center gap-3 rounded-full bg-[#424a59]/90 px-4 py-2 text-xs shadow-sm hover:bg-[#424a59] focus-visible:outline focus-visible:outline-2 focus-visible:outline-white"
                    >
                        @if (Auth::user()->profile_photo)
                            <div class="flex h-12 w-12 items-center justify-center rounded-md overflow-hidden">
                                <img src="{{ asset('storage/'.Auth::user()->profile_photo) }}"
                                    alt="Photo de profil"
                                    class="h-full w-full object-cover">
                            </div>
                        @else
                            <div class="flex h-8 w-8 items-center justify-center rounded bg-white">
                                <ion-icon name="people-outline" class="h-6 w-6 text-black"></ion-icon>
                            </div>
                        @endif

                        <span class="text-sm">{{ Auth::user()->name }}</span>
                        <svg class="ms-1 h-3 w-3 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                        </svg>
                    </button>

                    <div
                        x-show="open"
                        x-transition
                        class="absolute right-0 mt-2 w-48 rounded-md bg-white text-gray-900 shadow-lg z-50"
                    >
                        <a href="{{$loginUrl ?? route('dashboard') }}"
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
