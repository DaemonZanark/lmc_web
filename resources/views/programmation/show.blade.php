<x-guest-layout>
    <main class="text-black">
        <section class="py-16">
            <div class="container mx-auto px-4 max-w-4xl">
                <a href="{{ route('programmation.index') }}" class="text-sm text-[#008DD5] hover:underline">
                    ← Retour à la programmation
                </a>

                <h1 class="text-3xl font-bold mt-4 mb-2">{{ $manifestation->nom }}</h1>

                <p class="text-sm text-white/60 mb-4">
                    {{ optional($manifestation->datedebut)->format('d/m/Y H:i') }}
                    @if($manifestation->datefin)
                        – {{ optional($manifestation->datefin)->format('d/m/Y H:i') }}
                    @endif
                    • {{ $manifestation->lieu->nom ?? '' }}
                </p>

                @if($manifestation->resume)
                    <p class="text-lg text-white/80 mb-6">{{ $manifestation->resume }}</p>
                @endif

                <div class="grid gap-6 md:grid-cols-2">
                    <div class="space-y-3">
                        <p><span class="text-white/60">Capacité max :</span> {{ $manifestation->capacitemax }}</p>
                        <p><span class="text-white/60">Places restantes :</span> {{ $manifestation->placerestante ?? '—' }}</p>
                        <p>
                            <span class="text-white/60">Type :</span>
                            @if($manifestation->payante)
                                Payant
                            @else
                                Gratuit
                            @endif
                        </p>
                    </div>
                    <div>
                        <a href="#reservation"
                           class="inline-flex items-center px-4 py-2 rounded-full bg-[#008DD5] hover:bg-[#F56476] text-sm font-semibold">
                            Réserver
                        </a>
                    </div>
                </div>

                @if($manifestation->description)
                    <div class="mt-8">
                        <h2 class="text-xl font-semibold mb-2">Description</h2>
                        <p class="text-white/80">{{ $manifestation->description }}</p>
                    </div>
                @endif
            </div>
        </section>
    </main>
</x-guest-layout>
