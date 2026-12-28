<x-layouts.site>
    <x-slot:title>Dashboard</x-slot:title>

    <div>
        <h1 class="font-display uppercase text-4xl md:text-6xl leading-none">Dashboard validateur</h1>
        <p class="text-muted mt-3">Valide les nouveaux comptes et gère les membres.</p>
    </div>

    <section class="bg-card rounded-2xl p-4 sm:p-6 my-8">
        <h2 class="font-display uppercase text-2xl mb-4">Retrouver un utilisateur</h2>

        <form method="GET" class="flex flex-col gap-3 sm:flex-row">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Pseudo ou email"
                   class="flex-1 rounded-full bg-ink border border-white/20 px-5 py-3 text-cream
                          placeholder:text-muted focus:border-gold focus:outline-none">
            <div class="flex gap-3">
                <button class="flex-1 sm:flex-none rounded-full bg-gold text-ink px-6 py-3 font-bold cursor-pointer">
                    Rechercher
                </button>
                @if (request('q'))
                    <a href="{{ route('validator.dashboard') }}"
                       class="flex-1 sm:flex-none rounded-full border border-white/20 px-6 py-3 text-center font-bold">
                        Effacer
                    </a>
                @endif
            </div>
        </form>

        @if ($results !== null)
            <div class="divide-y divide-white/10 mt-6">
                @forelse ($results as $user)
                    @include('partials.user-row', ['user' => $user])
                @empty
                    <p class="text-muted py-4">Aucun résultat pour « {{ request('q') }} ».</p>
                @endforelse
            </div>
        @endif
    </section>

    <section class="bg-card rounded-2xl p-4 sm:p-6 my-8">
        <h2 class="font-display uppercase text-2xl mb-4">Utilisateurs</h2>

        @if (session('status'))
            <p class="text-gold mb-4">{{ session('status') }}</p>
        @endif

        @error('to_user_id')
        <p class="text-red-400 mb-4">{{ $message }}</p>
        @enderror
        @error('quantity')
        <p class="text-red-400 mb-4">{{ $message }}</p>
        @enderror

        <div class="divide-y divide-white/10">
            @foreach ($users as $user)
                @include('partials.user-row', ['user' => $user])
            @endforeach
        </div>

        @if ($users->hasPages())
            <nav class="mt-6 flex items-center justify-between gap-3 text-sm">
                @if ($users->onFirstPage())
                    <span class="rounded-full border border-white/10 px-4 py-2 text-muted opacity-40">← Précédent</span>
                @else
                    <a href="{{ $users->previousPageUrl() }}"
                       class="rounded-full border border-white/20 px-4 py-2 font-bold">← Précédent</a>
                @endif

                <span class="text-muted">Page {{ $users->currentPage() }} / {{ $users->lastPage() }}</span>

                @if ($users->hasMorePages())
                    <a href="{{ $users->nextPageUrl() }}"
                       class="rounded-full border border-white/20 px-4 py-2 font-bold">Suivant →</a>
                @else
                    <span class="rounded-full border border-white/10 px-4 py-2 text-muted opacity-40">Suivant →</span>
                @endif
            </nav>
        @endif
    </section>
</x-layouts.site>
