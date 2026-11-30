<?php

namespace App\Console\Commands;

use App\Models\Card;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

class ImportNoel extends Command
{
    protected $signature = 'cards:import-noel';
    protected $description = 'Importe les cartes du calendrier de Noël (storage/app/private/noel)';

    public function handle(): int
    {
        $disk = Storage::disk('local');
        $count = 0;

        $uploader = User::where('role', 'dev')->value('id')
            ?? User::value('id');

        foreach ($disk->allFiles('noel') as $file) {
            if (! preg_match('/^(\d{1,2})(?!\d)/', pathinfo($file, PATHINFO_FILENAME), $m)) {
                $this->warn("Ignoré (nom sans numéro de jour) : $file");
                continue;
            }

            $day = (int) $m[1];
            if ($day < 1 || $day > 24) {
                $this->warn("Ignoré (jour hors 1-24) : $file");
                continue;
            }

            if (Card::where('path', $file)->exists()) {
                continue;
            }

            if (Card::noel()->whereDate('available_on', Carbon::create(2026, 12, $day))->exists()) {
                $this->warn("Jour $day déjà importé, ignoré : $file");
                continue;
            }

            Card::forceCreate([
                'title' => "Noël - Jour $day",
                'path' => $file,
                'type' => 'member',
                'visibility' => 'internal',
                'status' => 'approved',
                'rarity' => 'rare',
                'number' => 1000 + $day,
                'event' => 'noel',
                'available_on' => Carbon::create(2026, 12, $day)->toDateString(),
                'uploaded_by' => $uploader,
            ]);
            $count++;
        }

        $this->info("$count carte(s) de Noël importée(s)");

        return self::SUCCESS;
    }
}
