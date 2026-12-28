<?php

namespace App\Http\Controllers;

use App\Models\BoosterGift;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BoosterGiftController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'to_user_id' => ['required', 'integer', 'exists:users,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:3'],
        ]);

        $giver = $request->user();
        $target = User::findOrFail($data['to_user_id']);

        abort_if($target->is($giver), 403);

        if (! $target->isMember()) {
            return back()->withErrors(['to_user_id' => "Ce compte n'est pas membre."]);
        }

        DB::transaction(function () use ($target, $giver, $data) {
            $locked = User::whereKey($target->id)->lockForUpdate()->firstOrFail();

            $locked->refreshBoosterStock();

            $locked->increment('booster_stock', $data['quantity']);

            BoosterGift::create([
                'from_user_id' => $giver->id,
                'to_user_id' => $locked->id,
                'quantity' => $data['quantity'],
            ]);
        });

        return back()->with(
            'status',
            $data['quantity'].' booster'.($data['quantity'] > 1 ? 's' : '').' offert'.($data['quantity'] > 1 ? 's' : '').' à '.$target->name.'.'
        );
    }
}
