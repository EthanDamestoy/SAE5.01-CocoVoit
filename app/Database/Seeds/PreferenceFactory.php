<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\BaseConnection;
use Faker\Generator;

/**
 * Petit helper : insère une ligne Preference aléatoire et retourne son id.
 */
final class PreferenceFactory
{
    /**
     * @param BaseConnection<mixed, mixed> $db
     * @param string                       $sexe sexe de l'utilisateur ou du conducteur : femme_only est réservé aux femmes
     */
    public static function create(BaseConnection $db, Generator $faker, string $sexe): int
    {
        $db->table('preference')->insert([
            'prise_elec'      => $faker->boolean(30),
            'pmr'             => $faker->boolean(10),
            'fumeur'          => $faker->boolean(15),
            'animaux'         => $faker->boolean(25),
            'trajet_regulier' => $faker->boolean(40),
            'place_arr'       => $faker->boolean(50),
            'femme_only'      => $faker->boolean(10) && $sexe === 'F',
            'velo'            => $faker->boolean(15),
        ]);

        return (int) $db->insertID();
    }
}
