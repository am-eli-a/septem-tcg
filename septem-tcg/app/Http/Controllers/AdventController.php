<?php

namespace App\Http\Controllers;

use App\Models\Card;
use Illuminate\Http\Request;

class AdventController extends Controller
{
    public function claim(Request $request, Card $card)
    {
        $user = $request->user();

        abort_unless($user->isMember() || $user->canValidate(), 403);

        abort_unless(
            $card->event
            && $card->available_on
            && $card->available_on->isSameDay(today()),
            404
        );

        if ($user->cards()->where('cards.id', $card->id)->exists()) {
            return redirect()->route('events')->with('status', 'Tu as déjà récupéré cette carte.');
        }

        $user->cards()->attach($card->id, ['quantity' => 1]);

        return redirect()->route('events')->with('claimed', $card->id);
    }
}
