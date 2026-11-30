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
    protected $signature = 'cards:renumber';
    protected $description = 'Renumérote les cartes selon l\'ordre d\'affichage (hors événements)';

    public function handle(): int
    {
        DB::transaction(function () {
            $ids = Card::withoutEvent()->displayOrder()->pluck('id');

            Card::withoutEvent()->increment('number', 100000);

            foreach ($ids as $i => $id) {
                Card::whereKey($id)->update(['number' => $i + 1]);
            }
        });

        $this->info(Card::withoutEvent()->count().' carte(s) renumérotée(s)');

        return self::SUCCESS;
    }
}
