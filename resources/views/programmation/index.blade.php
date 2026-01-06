<x-guest-layout bodyClass="bg-[#0E1016]">


    <main class="min-h-screen text-white">
        {{-- Hero section --}}
        <section class="relative py-24 ">
            {{-- Halo background --}}
            <div class="absolute inset-0 pointer-events-none">
                <div class="absolute top-1/4 left-1/4 w-96 h-96 bg-[#008DD5]/20 rounded-full blur-3xl"></div>
                <div class="absolute top-1/3 right-1/4 w-80 h-80 bg-[#E43F6F]/15 rounded-full blur-3xl"></div>
            </div>

            <div class="container mx-auto px-4 relative z-10">
                <h1 class="text-5xl md:text-6xl font-bold text-center mb-6 bg-gradient-to-r from-[#008DD5] via-[#F56476] to-[#E43F6F] bg-clip-text text-transparent">
                    Programmation
                </h1>
                <p class="text-lg text-white/70 text-center max-w-2xl mx-auto mb-12">
                    Découvrez tous les événements du festival Cale Sons
                </p>

                {{-- Filtres --}}
                <div class="flex flex-wrap justify-center gap-3 mb-8">
                    <a href="{{ route('programmation.index') }}"
                       class="px-6 py-2 rounded-full border transition {{ !request('type') ? 'bg-[#008DD5] border-[#008DD5] text-white' : 'border-white/20 text-white/70 hover:border-[#008DD5] hover:text-white' }}">
                        Tout
                    </a>
                    <a href="{{ route('programmation.index', ['type' => 'concert']) }}"
                       class="px-6 py-2 rounded-full border transition {{ request('type') === 'concert' ? 'bg-[#008DD5] border-[#008DD5] text-white' : 'border-white/20 text-white/70 hover:border-[#008DD5] hover:text-white' }}">
                        Concerts
                    </a>
                    <a href="{{ route('programmation.index', ['type' => 'atelier']) }}"
                       class="px-6 py-2 rounded-full border transition {{ request('type') === 'atelier' ? 'bg-[#008DD5] border-[#008DD5] text-white' : 'border-white/20 text-white/70 hover:border-[#008DD5] hover:text-white' }}">
                        Ateliers
                    </a>
                    <a href="{{ route('programmation.index', ['type' => 'conference']) }}"
                       class="px-6 py-2 rounded-full border transition {{ request('type') === 'conference' ? 'bg-[#008DD5] border-[#008DD5] text-white' : 'border-white/20 text-white/70 hover:border-[#008DD5] hover:text-white' }}">
                        Conférences
                    </a>
                    <a href="{{ route('programmation.index', ['type' => 'exposition']) }}"
                       class="px-6 py-2 rounded-full border transition {{ request('type') === 'exposition' ? 'bg-[#008DD5] border-[#008DD5] text-white' : 'border-white/20 text-white/70 hover:border-[#008DD5] hover:text-white' }}">
                        Expositions
                    </a>
                </div>
            </div>
        </section>

        {{-- Liste des manifestations --}}
        <section class="pb-24">
            <div class="container mx-auto px-4">
                @if($manifestations->isEmpty())
                    <div class="text-center py-16">
                        <p class="text-xl text-white/50">Aucune manifestation à venir pour le moment.</p>
                    </div>
                @else
                    <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                        @foreach ($manifestations as $manifestation)
                            <x-manifestation-card :manifestation="$manifestation" />
                        @endforeach
                    </div>

                    {{-- Pagination --}}
                    <div class="mt-12">
                        {{ $manifestations->links() }}
                    </div>
                @endif
            </div>
        </section>
    </main>

</x-guest-layout>
