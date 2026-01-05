<x-guest-layout bodyClass="bg-red">

    <x-header />

    <main class="text-red">
        <section class="py-16">
            <div class="container mx-auto px-4">
                <h1 class="text-3xl font-bold mb-8">Programmation</h1>

                <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($manifestations as $m)
                        <a href="{{ route('programmation.show', $m) }}"
                           class="block bg-[#1B1F2A]/80 rounded-xl border border-white/5 p-5 hover:-translate-y-1 hover:border-[#008DD5] transition">
                            <p class="text-xs uppercase tracking-widest text-[#008DD5] mb-2">
                                {{ $m->theme->libelletheme ?? 'Festival' }}
                            </p>
                            <h2 class="text-xl font-semibold mb-2">{{ $m->nom }}</h2>
                            <p class="text-sm text-white/70">
                                {{ optional($m->datedebut)->format('d/m/Y H:i') }} – {{ $m->lieu->nom ?? '' }}
                            </p>
                            @if ($m->resume)
                                <p class="text-sm text-white/60 mt-3 line-clamp-3">
                                    {{ $m->resume }}
                                </p>
                            @endif
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    </main>

</x-guest-layout>
