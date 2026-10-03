<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Support\Demo;
use Illuminate\Console\Command;

class ReinitialiserDemo extends Command
{
    protected $signature = 'demo:reinitialiser {--si-absent : Ne fait rien si la démo existe déjà}';

    protected $description = 'Recrée la boutique de démonstration « Le Palmier » avec 30 jours de données fictives';

    public function handle()
    {
        if ($this->option('si-absent') && ! config('app.demo_actif')) {
            $this->info('Démo désactivée (DEMO_ACTIF=false).');

            return self::SUCCESS;
        }

        if ($this->option('si-absent') && User::where('email', config('app.demo_email'))->exists()) {
            $this->info('Démo déjà présente.');

            return self::SUCCESS;
        }

        Demo::reinitialiser();
        $this->info('Démo « '.Demo::NOM.' » recréée.');

        return self::SUCCESS;
    }
}
