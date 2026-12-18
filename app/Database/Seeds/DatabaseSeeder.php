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
        $this->call('UtilisateurSeeder');
        $this->call('VehiculeSeeder');
        $this->call('TrajetSeeder');
        $this->call('ReservationSeeder');
        $this->call('AdminSeeder');
        $this->call('AvisSeeder');
        $this->call('AvisComptesTestSeeder');
        $this->call('MessageSeeder');
        $this->call('SignalementSeeder');
    }
}
