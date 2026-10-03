<?php

namespace Database\Seeders;

use App\Support\Demo;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Boutique de démonstration « Le Palmier » : gerant@boutique.test / vendeur@boutique.test (mot de passe : password)
        Demo::reinitialiser();
    }
}
