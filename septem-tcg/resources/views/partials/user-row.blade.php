<div class="flex flex-col gap-3 py-4 sm:flex-row sm:items-center sm:justify-between">
    <div class="min-w-0">
        <p class="font-bold truncate">{{ $user->name }}</p>
        <p class="text-muted text-sm truncate">
            {{ $user->email }} · inscrit·e le {{ $user->created_at->format('d/m/Y') }}
        </p>
    </div>

    <div class="flex flex-wrap items-center gap-2 sm:justify-end">
        <span class="rounded-full border px-3 py-1 text-xs uppercase tracking-wide
            {{ $user->role === 'pending' ? 'border-gold text-gold' : 'border-white/20 text-muted' }}">
            {{ $user->role === 'pending' ? 'Public' : $user->role }}
        </span>

        @if (in_array($user->role, ['pending', 'member']))
            <form method="POST" action="{{ route('validator.users.role', $user) }}">
                @csrf
                <input type="hidden" name="role" value="{{ $user->role === 'pending' ? 'member' : 'pending' }}">
                <button class="rounded-full px-5 py-2 text-sm font-bold cursor-pointer
                    {{ $user->role === 'pending' ? 'bg-gold text-ink' : 'border border-white/20 text-cream' }}">
                    {{ $user->role === 'pending' ? 'Valider' : 'Retirer' }}
                </button>
            </form>
        @endif

        @if ($user->isMember() && $user->id !== auth()->id())
            @include('partials.booster-gift-form', ['user' => $user])
        @endif
    </div>
</div>
