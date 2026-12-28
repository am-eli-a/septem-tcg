<?php

namespace App\Actions;

use App\Models\Card;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class OpenBooster
{
    private function pickRarity(): string
    {
        $weights = config('booster.weights');
        $total = array_sum($weights);
        $roll = random_int(1, $total);

        $cumul = 0;
        foreach ($weights as $rarity => $weight) {
            $cumul += $weight;
            if ($roll <= $cumul) {
                return $rarity;
            }
        }
        return 'common';
    }

    private function pickCard(User $user, string $rarity): ?Card
    {
        return Card::withoutEvent()
            ->visibleTo($user)
            ->where('status', 'approved')
            ->where('rarity', $rarity)
            ->inRandomOrder()
            ->first();
    }

    public function handle(User $user): Collection
    {
        return DB::transaction(function () use ($user) {

            // Verrou : deux ouvertures simultanées ne peuvent pas consommer le même booster
            $locked = User::whereKey($user->id)->lockForUpdate()->firstOrFail();
            $locked->refreshBoosterStock();

            if ($locked->booster_stock < 1) {
                $next = $locked->nextBoosterAt();

                throw new \RuntimeException(
                    $next ? 'Prochain booster ' . $next->diffForHumans() : 'Aucun booster disponible.'
                );
            }

            // Stock plein avant l'ouverture : le timer repart maintenant
            $wasFull = $locked->booster_stock >= config('booster.stock_max');

            $locked->forceFill([
                'booster_stock' => $locked->booster_stock - 1,
                'booster_stock_at' => $wasFull ? now() : $locked->booster_stock_at,
            ])->save();

            $owned = $user->cards()->pluck('cards.id')->all();
            $drawn = [];

            $cards = collect();
            for ($i = 0; $i < config('booster.size'); $i++) {
                for ($j = 0; $j <= config('booster.reroll_duplicates'); $j++) {
                    $card = $this->pickCard($user, $this->pickRarity())
                        ?? $this->pickCard($user, 'common');

                    if (!$card) {
                        break;
                    }
                    if (! in_array($card->id, $owned) && ! in_array($card->id, $drawn)) {
                        break;
                    }
                }

                if ($card) {
                    $drawn[] = $card->id;
                    $existing = $user->cards()->find($card->id);
                    if ($existing) {
                        $user->cards()->updateExistingPivot($card->id, ['quantity' => $existing->pivot->quantity + 1]);
                    } else {
                        $user->cards()->attach($card->id, ['quantity' => 1]);
                    }
                    $cards->push($card);
                }
            }

            $user->refresh();

            return $cards;
        });
    }
}
