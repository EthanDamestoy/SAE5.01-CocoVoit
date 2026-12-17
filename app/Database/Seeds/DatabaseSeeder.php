<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * Remplit toute la base avec des données de test.
 *
 * Usage : php spark migrate:refresh && php spark db:seed DatabaseSeeder
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call('UtilisateurSeeder');  // crée aussi les Preference des utilisateurs
        $this->call('VehiculeSeeder');
        $this->call('TrajetSeeder');       // crée aussi les Preference des trajets
        $this->call('ReservationSeeder');
        $this->call('AdminSeeder');        // données du compte admin, avant les avis
        $this->call('AvisSeeder');
        $this->call('MessageSeeder');
        $this->call('SignalementSeeder');
    }
}
