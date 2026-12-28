<form method="POST" action="{{ route('validator.boosters.gift') }}" class="flex items-center gap-2">
    @csrf
    <input type="hidden" name="to_user_id" value="{{ $user->id }}">

    <select name="quantity" aria-label="Nombre de boosters à offrir"
            class="rounded-lg bg-ink border border-white/20 px-2 py-2 text-sm text-cream">
        @foreach ([1, 2, 3] as $n)
            <option value="{{ $n }}">{{ $n }}</option>
        @endforeach
    </select>

    <button type="submit"
            class="rounded-full border border-gold text-gold px-4 py-2 text-sm font-bold cursor-pointer">
        Offrir
    </button>
</form>
