<x-layouts.site>
    <x-slot:title>Dashboard</x-slot:title>

    <div>
        <h1 class="font-display uppercase text-4xl md:text-6xl leading-none">Dashboard validateur</h1>
        <p class="text-muted mt-3">Valide les nouveaux comptes et gère les membres.</p>
    </div>

    <section class="bg-card rounded-2xl p-6 my-10">
        <h2 class="font-display uppercase text-2xl mb-4">Utilisateurs</h2>

        @if (session('status'))
            <p class="text-gold mb-4">{{ session('status') }}</p>
        @endif

        <div class="divide-y divide-white/10">
            @foreach ($users as $user)
                <div class="flex flex-col gap-3 py-4 sm:flex-row sm:items-center sm:justify-between">
                    <div class="min-w-0">
                        <p class="font-bold truncate">{{ $user->name }}</p>
                        <p class="text-muted text-sm truncate">
                            {{ $user->email }} · inscrit·e le {{ $user->created_at->format('d/m/Y') }}
                        </p>
                    </div>

                    <div class="flex items-center gap-3">
                        <span class="rounded-full border px-3 py-1 text-xs uppercase tracking-wide
                            {{ $user->role === 'pending' ? 'border-gold text-gold' : 'border-white/20 text-muted' }}">
                            {{ $user->role === 'pending' ? 'Pulbic' : $user->role }}
                        </span>

                        @if (in_array($user->role, ['pending', 'member']))
                            <form method="POST" action="{{ route('validator.users.role', $user) }}">
                                @csrf
                                <input type="hidden" name="role" value="{{ $user->role === 'pending' ? 'member' : 'pending' }}">
                                <button class="rounded-full px-5 py-2 text-sm font-bold
                                    {{ $user->role === 'pending' ? 'bg-gold text-ink' : 'border border-white/20 text-cream' }}">
                                    {{ $user->role === 'pending' ? 'Valider' : 'Retirer' }}
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <section class="bg-card rounded-2xl p-6 my-10">
        <h2 class="font-display uppercase text-2xl mb-4">Retrouver un utilisateur</h2>

        <form method="GET">
            <div class="gap-10">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Pseudo ou email"
                       class="rounded-2xl border border-white p-2 focus:border-gold">
                <button class="rounded-full px-5 py-2 text-sm font-bold bg-gold text-ink border border-white/20">
                    Rechercher
                </button>
            </div>
        </form>

        @if ($results !== null)
            <div class="divide-y divide-white/10 mt-6">
                @forelse ($results as $user)
                    <div class="min-w-0">
                        <p class="font-bold truncate">{{ $user->name }}</p>
                        <p class="text-muted text-sm truncate">
                            {{ $user->email }} · inscrit·e le {{ $user->created_at->format('d/m/Y') }}
                        </p>
                    </div>
                @empty
                    <p class="text-muted py-4">Aucun résultat pour « {{ request('q') }} ».</p>
                @endforelse
            </div>
        @endif
    </section>
</x-layouts.site>
