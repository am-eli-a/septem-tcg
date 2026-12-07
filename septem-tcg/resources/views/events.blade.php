<x-layouts.site>
    <x-slot:title>Événements</x-slot:title>

    @php
        $today = today();
        $claimedCard = session('claimed') ? $events->flatten()->firstWhere('id', session('claimed')) : null;
    @endphp

    <div class="flex flex-col gap-3">
        <h1 class="font-display uppercase text-4xl md:text-6xl leading-none">Événements</h1>
        <p class="text-muted max-w-xl md:mb-10 mb-5">Les cartes en édition limitée, à part de ta collection et de tes boosters.</p>
    </div>

    @if (session('status'))
        <p class="text-gold mb-6">{{ session('status') }}</p>
    @endif

    {{-- Carte qui vient d'être récupérée : même flip que les boosters --}}
    @if ($claimedCard)
        <div class="flex flex-col items-center gap-4 mb-12">
            <p class="font-display uppercase text-2xl">Ta carte du jour</p>
            <button type="button" data-flip aria-label="Carte face cachée, clique pour la retourner"
                    class="card-flip block w-56 aspect-[1240/1754] cursor-pointer">
                <div class="card-flip-inner">
                    <div class="card-face card-back">
                        <img src="{{ asset(config('events.'.$claimedCard->event.'.back', 'storage/logo/Logo_FNpng.png')) }}"
                             alt="Dos de la carte" class="w-full h-full object-cover rounded-xl">
                    </div>
                    <div class="card-face card-front">
                        <img src="{{ route('cards.image', $claimedCard) }}" alt="{{ $claimedCard->title }}"
                             class="w-full h-full rounded-xl shadow-2xl">
                    </div>
                </div>
            </button>
            <p class="text-muted">Clique sur la carte pour la retourner. Elle est ajoutée à ta collection.</p>
        </div>
    @endif

    @forelse ($events as $key => $cards)
        @php
            $conf = config('events.'.$key, []);
            $total = $cards->count();
            $owned = $cards->whereIn('id', $ownedIds)->count();
            $pct = $total ? round($owned / $total * 100) : 0;
        @endphp

        <section id="{{ $key }}" class="mt-12 first:mt-0">
            <div class="flex justify-between flex-wrap items-end gap-3 md:gap-7">
                <div class="flex flex-col gap-3">
                    <p class="text-xs uppercase tracking-widest text-noel-soft">{{ $conf['subtitle'] ?? 'Édition limitée' }}</p>
                    <h2 class="font-display uppercase text-4xl md:text-6xl leading-none">{{ $conf['title'] ?? ucfirst($key) }}</h2>
                    @if (! empty($conf['description']))
                        <p class="text-muted max-w-xl md:mb-10 mb-5">{{ $conf['description'] }}</p>
                    @endif
                </div>

                <div class="flex flex-col gap-2 w-full md:w-96">
                    <p class="font-display text-4xl md:text-6xl leading-none">
                        <span class="text-noel-soft">{{ $owned }}</span> / {{ $total }}
                    </p>
                    <div class="flex items-center gap-3 h-2.5 rounded-full bg-[#1E211E] overflow-hidden">
                        <div class="h-full rounded-full bg-noel" style="width: {{ $pct }}%"></div>
                    </div>
                    <p class="text-muted mb-5">{{ $pct }} % de l'événement récupéré</p>
                </div>
            </div>

            <div class="grid gap-4 grid-cols-[repeat(auto-fill,minmax(130px,1fr))] md:grid-cols-[repeat(auto-fill,minmax(160px,1fr))]">
                @foreach ($cards as $card)
                    @php
                        $label = $card->available_on?->day ?? $card->number;
                        $isOwned = in_array($card->id, $ownedIds);
                        $locked = $card->available_on?->gt($today);
                        $isToday = $card->available_on?->isSameDay($today);
                        $isYesterday = $card->available_on?->isSameDay($today->copy()->subDay());
                        $claimable = $isToday || $isYesterday;
                    @endphp

                    @if ($isOwned)
                        <div class="relative">
                            <img src="{{ $card->image_url }}" alt="{{ $card->title }}" class="rounded-2xl w-full h-auto">
                            <p class="absolute left-2 top-2 rounded-full text-s font-bold bg-[#0A0B0A95] text-white font-display px-3 py-1">
                                {{ $card->available_on ? 'Jour '.$label : 'N° '.$label }}
                            </p>
                        </div>
                    @elseif ($claimable)
                        <form method="POST" action="{{ route('events.claim', $card) }}">
                            @csrf
                            <button type="submit"
                                @class([
                                    'aspect-[1240/1754] w-full rounded-xl text-center content-center font-bold cursor-pointer',
                                    'bg-noel text-ink' => $isToday,
                                    'border-2 border-dashed border-gold text-gold bg-card' => ! $isToday,
                                ])>
                                <span class="block font-display text-4xl">{{ $label }}</span>
                                <span class="block text-xs uppercase tracking-widest">{{ $isToday ? "Aujourd'hui" : 'Dernier jour' }}</span>
                            </button>
                        </form>
                    @else
                        <div class="aspect-[1240/1754] w-full border-2 border-dashed border-white/20 rounded-xl bg-card text-center content-center">
                            <p class="font-display text-4xl text-muted">{{ $label }}</p>
                            <p class="text-xs uppercase tracking-widest">
                                {{ $locked ? 'Le '.$card->available_on->translatedFormat('j M') : 'Manquée' }}
                            </p>
                        </div>
                    @endif
                @endforeach
            </div>
        </section>
    @empty
        <p class="text-muted">Aucun événement pour l'instant.</p>
    @endforelse
</x-layouts.site>
