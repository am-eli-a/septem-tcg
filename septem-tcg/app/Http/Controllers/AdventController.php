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
            && $card->available_on->lte(today())
            && $card->available_on->gte(today()->subDay()),
            404
        );

        $changes = $user->cards()->syncWithoutDetaching([$card->id => ['quantity' => 1]]);

        if (empty($changes['attached'])) {
            return redirect()->route('events')->with('status', 'Tu as déjà récupéré cette carte.');
        }

        return redirect()->route('events')->with('claimed', $card->id);
    }
}
