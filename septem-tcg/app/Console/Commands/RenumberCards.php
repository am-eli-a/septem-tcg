<?php

namespace App\Console\Commands;

use App\Models\Card;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

#[Signature('cards:renumber')]
#[Description('Renumérote les cartes dans l\'ordre d\'affichage (persos puis membres, par rareté)')]
class RenumberCards extends Command
{
    public function handle()
    {
        DB::transaction(function () {
            $ids = Card::displayOrder()->pluck('id');

            Card::query()->increment('number', 100000);

            foreach ($ids as $i => $id) {
                Card::whereKey($id)->update(['number' => $i + 1]);
            }
        });

        $this->info(Card::count() . ' carte(s) renumérotée(s)');
    }
}
