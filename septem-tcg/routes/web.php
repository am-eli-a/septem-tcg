<?php

use App\Actions\OpenBooster;
use App\Http\Controllers\AdventController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ValidatorController;
use App\Http\Controllers\BoosterGiftController;
use App\Models\Card;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

// Cartes d'événements (Noël, etc.) pour la page Événements
$eventsData = function (User $user): array {
    if (! ($user->isMember() || $user->canValidate())) {
        return ['events' => collect(), 'ownedIds' => []];
    }

    $cards = Card::whereNotNull('event')->orderBy('available_on')->orderBy('number')->get();
    $ownedIds = $user->cards()
        ->whereIn('cards.id', $cards->pluck('id'))
        ->pluck('cards.id')
        ->all();

    return ['events' => $cards->groupBy('event'), 'ownedIds' => $ownedIds];
};

Route::get('/', function () {
    return view('welcome', [
        'cards' => Card::visibleTo(null)->inRandomOrder()->limit(4)->get(),
    ]);
})->name('home');

Route::middleware(['auth'])->group(function () use ($eventsData) {
    Route::view('dashboard', 'dashboard')->name('dashboard');

    Route::get('collection', function () {
        $user = auth()->user();

        $slots = Card::withoutEvent()
            ->visibleTo($user)
            ->leftJoin('user_cards', function ($join) use ($user) {
                $join->on('cards.id', '=', 'user_cards.card_id')
                    ->where('user_cards.user_id', $user->id);
            })
            ->select('cards.*', 'user_cards.quantity')
            ->displayOrder()
            ->get();

        return view('collection', ['slots' => $slots]);
    })->name('collection');

    Route::get('booster', function () {
        $user = auth()->user();
        $user->refreshBoosterStock();

        return view('booster', [
            'stock' => $user->booster_stock,
            'stockMax' => config('booster.stock_max'),
            'next' => $user->nextBoosterAt(),
        ]);
    })->name('booster');

    Route::post('booster', function () {
        $user = auth()->user();

        try {
            $cards = (new OpenBooster)->handle($user);
        } catch (\RuntimeException $e) {
            return back()->withErrors(['booster' => $e->getMessage()]);
        }

        return view('booster', [
            'cards' => $cards,
            'stock' => $user->booster_stock,
            'stockMax' => config('booster.stock_max'),
            'next' => $user->nextBoosterAt(),
        ]);
    });

    Route::post('validator/boosters/donner', [BoosterGiftController::class, 'store'])->name('validator.boosters.gift');

    Route::get('evenements', function () use ($eventsData) {
        $user = auth()->user();

        abort_unless($user->isMember() || $user->canValidate(), 403);

        return view('events', $eventsData($user));
    })->name('events');

    Route::post('evenements/{card}/recuperer', [AdventController::class, 'claim'])->name('events.claim');

    Route::get('profil', [ProfileController::class, 'show'])->name('profil');
    Route::get('profil-edit', [ProfileController::class, 'edit'])->name('profil-edit');

    Route::delete('profil', [ProfileController::class, 'destroy'])->name('profil.destroy');

    Route::put('profil', [ProfileController::class, 'update'])->name('profil.update');
    Route::put('profil/password', [ProfileController::class, 'updatePassword'])->name('profil.password');
});

Route::middleware(['auth', 'validator'])->group(function () {
    Route::get('validator/dashboard', [ValidatorController::class, 'dashboard'])->name('validator.dashboard');
    Route::post('validator/users/{user}/role', [ValidatorController::class, 'updateRole'])->name('validator.users.role');
});

Route::get('galerie', function () {
    $cards = Card::withoutEvent()->visibleTo(auth()->user())->displayOrder()->get();

    return view('galerie', ['cards' => $cards]);
})->name('galerie');

Route::get('cartes/{card}/image', function (Card $card) {
    abort_unless(Card::visibleTo(auth()->user())->whereKey($card->id)->exists(), 404);

    return Storage::disk($card->visibility === 'public' ? 'public' : 'local')
        ->response($card->path, null, ['Cache-Control' => 'private, max-age=604800']);
})->name('cards.image');

require __DIR__.'/settings.php';
