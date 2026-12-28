<x-layouts.site>
    <x-slot:title>Booster</x-slot:title>

    <div class="flex flex-wrap items-end justify-between gap-4">
        <div class="flex flex-col gap-2">
            @isset($cards)
                <h1 class="font-display uppercase text-4xl md:text-6xl leading-none">Ton booster</h1>
                <p class="text-muted">Clique sur une carte pour la retourner.</p>
            @else
                <h1 class="font-display uppercase text-4xl md:text-6xl leading-none">Ouvrir un booster</h1>
                <p class="text-muted max-w-xl">Cinq cartes tirées au hasard parmi celles que tu peux voir. Plus la rareté est haute, plus elle est difficile à croiser.</p>
            @endisset
        </div>

        <p class="inline-flex items-center gap-2 rounded-full bg-card border border-white/10 px-4 py-2 font-medium">
            <span @class(['w-2.5 h-2.5 rounded-full', 'bg-gray-400' => $stock < 1, 'bg-green-400' => $stock >= 1])></span>
            {{ $stock }}/{{ $stockMax }} {{ $stock > 1 ? 'boosters' : 'booster' }}
            @if ($next)
                · prochain {{ $next->diffForHumans() }}
            @else
                · stock plein
            @endif
        </p>
    </div>

    @error('booster')
    <p class="mt-6 text-red-400">{{ $message }}</p>
    @enderror

    @isset($cards)
        <div class="mt-10 grid grid-cols-6 md:gap-3 gap-1 md:grid-cols-5 md:gap-5">
            @foreach ($cards as $card)
                @php $qty = auth()->user()->cards()->find($card->id)?->pivot->quantity; @endphp
                <button type="button" data-flip aria-label="Carte face cachée, clique pour la retourner"
                    @class([
                        'card-flip block w-full aspect-[1240/1754] cursor-pointer col-span-2 md:col-span-1',
                        'col-start-2 md:col-start-auto' => $loop->iteration === 4,
                    ])>
                    <div class="card-flip-inner">
                        <div class="card-face card-back">
                            <img src="{{ asset('storage/logo/Logo_FNpng.png') }}" alt="Logo Septem 24" class="w-3/4 h-auto">
                        </div>
                        <div class="card-face card-front">
                            <img src="{{ route('cards.image', $card) }}" alt="{{ $card->title }}"
                                 class="w-full h-full rounded-xl shadow-2xl">
                            <span class="absolute md:right-2.5 md:top-2.5 right-1 top-1 rounded-full bg-gold text-ink font-display md:px-3 md:py-1 px-2 py-1">
                                {{ $qty > 1 ? 'x'.$qty : 'NEW' }}
                            </span>
                        </div>
                    </div>
                </button>
            @endforeach
        </div>

        <div class="mt-10 flex flex-wrap items-center justify-center gap-4">
            @if ($stock > 0)
                <form method="POST" action="{{ route('booster') }}">
                    @csrf
                    <button type="submit"
                            class="rounded-full border-2 border-gold text-gold px-8 py-3 font-bold cursor-pointer">
                        Ouvrir un autre booster
                    </button>
                </form>
            @endif
            <button type="button" id="reveal-all"
                    class="rounded-full border-2 border-white/30 px-8 py-3 font-bold cursor-pointer hover:border-gold">
                Tout révéler
            </button>
            <a href="{{ route('collection') }}"
               class="inline-block rounded-full bg-gold text-ink font-bold px-8 py-3">
                Voir ma collection
            </a>
        </div>
    @else
        <div class="mt-10 flex flex-col items-center gap-9">
            <img src="{{ asset('storage/layouts/sleeve.png') }}?v=2" alt="Pochette de booster"
                @class(['w-70 h-auto rounded-lg', 'opacity-50' => $stock < 1])>

            @if ($stock < 1)
                <button disabled class="rounded-full bg-gold text-ink font-bold px-10 py-4 opacity-50">
                    Ouvrir mon booster
                </button>
            @else
                <form method="POST" action="{{ route('booster') }}">
                    @csrf
                    <button type="submit" class="rounded-full bg-gold text-ink font-bold px-10 py-4 cursor-pointer">
                        Ouvrir mon booster
                    </button>
                </form>
            @endif
        </div>
    @endisset

    @if (auth()->user()->isMember() || auth()->user()->canValidate())
        <p class="mt-12 text-center">
            <a href="{{ route('events') }}" class="text-gold font-bold">Voir les événements en cours →</a>
        </p>
    @endif
</x-layouts.site>
