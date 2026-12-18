<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use Faker\Factory;

class VehiculeSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Factory::create('fr_FR');
        $faker->seed(2027);

        $modeles = [
            'Peugeot'  => ['208', '308', '2008', '3008'],
            'Renault'  => ['Clio', 'Megane', 'Captur', 'Zoe'],
            'Citroën'  => ['C3', 'C4', 'Berlingo'],
            'Dacia'    => ['Sandero', 'Duster', 'Spring'],
            'Volkswagen' => ['Polo', 'Golf', 'Tiguan'],
            'Toyota'   => ['Yaris', 'Corolla', 'C-HR'],
            'Tesla'    => ['Model 3', 'Model Y'],
        ];
        $couleurs    = ['Blanche', 'Noire', 'Grise', 'Bleue', 'Rouge', 'Verte', 'Argent'];
        $electriques = ['Zoe', 'Spring', 'Model 3', 'Model Y'];

        $users = $this->db->table('utilisateur')
            ->select('id_user, email_univ')
            ->where('est_admin', false)
            ->where('est_bloque', false)
            ->orderBy('id_user')
            ->get()->getResultArray();

        foreach ($users as $u) {
            $estConducteur = $u['email_univ'] === 'conducteur@etu.univ.fr' || $faker->boolean(40);
            if (! $estConducteur || $u['email_univ'] === 'passager@etu.univ.fr') {
                continue;
            }

            $nbVehicules = $faker->boolean(15) ? 2 : 1;
            for ($i = 0; $i < $nbVehicules; $i++) {
                $marque = $faker->randomKey($modeles);
                $modele = $faker->randomElement($modeles[$marque]);
                $this->db->table('vehicule')->insert([
                    'marque'    => $marque,
                    'modele'    => $modele,
                    'couleur'   => $faker->randomElement($couleurs),
                    'nb_places' => $faker->numberBetween(2, 4),
                    'moteur'    => in_array($modele, $electriques, true) ? 'electrique' : $faker->randomElement(['thermique', 'thermique', 'hybride']),
                    'id_user'   => $u['id_user'],
                ]);
            }
        }
    }
}
