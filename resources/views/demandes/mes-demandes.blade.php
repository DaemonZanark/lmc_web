<x-app-layout bodyClass="bg-[#0E1016]">
    <main class="min-h-screen text-white">
        <section class="relative py-20">
            <div class="absolute inset-0 pointer-events-none">
                <div class="absolute top-1/4 left-1/5 w-72 h-72 bg-[#008DD5]/20 rounded-full blur-3xl"></div>
                <div class="absolute top-1/2 right-1/4 w-64 h-64 bg-[#E43F6F]/15 rounded-full blur-3xl"></div>
            </div>

            <div class="container mx-auto px-4 relative z-10 max-w-4xl">
                <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4 mb-10">
                    <div>
                        <h1 class="text-4xl md:text-5xl font-bold bg-gradient-to-r from-[#008DD5] via-[#F56476] to-[#E43F6F] bg-clip-text text-transparent">
                            Mes demandes de profil
                        </h1>
                        <p class="text-sm text-white/60 mt-2">
                            Suis le statut de tes demandes pour le Festival Calé Song 2026.
                        </p>
                    </div>

                    <a href="{{ route('demandes.create') }}"
                       class="inline-flex items-center px-4 py-2 rounded-full bg-[#008DD5] text-sm font-medium text-white
                              hover:bg-[#0395e0] shadow-lg shadow-black/40">
                        Nouvelle demande
                    </a>
                </div>

                @if ($demandes->isEmpty())
                    <div class="bg-[#141824]/90 border border-white/10 rounded-2xl p-10 text-center">
                        <p class="text-white/60">
                            Tu n’as pas encore effectué de demande de profil.
                        </p>
                    </div>
                @else
                    <div class="space-y-4">
                        @foreach ($demandes as $demande)
                            <div class="bg-[#141824]/90 border border-white/10 rounded-2xl p-5 md:p-6 flex justify-between gap-4 shadow-xl shadow-black/40">
                                <div>
                                    <div class="text-xs uppercase tracking-wide text-white/40 mb-1">
                                        Demande
                                    </div>
                                    <div class="flex flex-wrap items-center gap-2 mb-1">
                                        <span class="text-sm font-semibold">
                                            {{ ucfirst($demande->type_profil) }}
                                        </span>
                                        <span class="text-[11px] px-2 py-0.5 rounded-full
                                            @switch($demande->statut)
                                                @case('en_attente')
                                                    bg-amber-500/15 text-amber-300 border border-amber-500/40
                                                    @break
                                                @case('accepte')
                                                    bg-emerald-500/15 text-emerald-300 border border-emerald-500/40
                                                    @break
                                                @default
                                                    bg-rose-500/15 text-rose-300 border border-rose-500/40
                                                    @break
                                            @endswitch
                                            ">
                                            {{ str_replace('_', ' ', $demande->statut) }}
                                        </span>
                                    </div>
                                    <div class="text-xs text-white/40">
                                        Envoyée le
                                        {{ optional($demande->date_demande ?? $demande->created_at)->format('d/m/Y H:i') }}
                                    </div>
                                    <p class="mt-3 text-sm text-white/80 line-clamp-2">
                                        {{ $demande->motivation }}
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>
    </main>
</x-app-layout>