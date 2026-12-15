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
     */
    public static function create(BaseConnection $db, Generator $faker): int
    {
        $db->table('preference')->insert([
            'prise_elec'      => $faker->boolean(30),
            'pmr'             => $faker->boolean(10),
            'fumeur'          => $faker->boolean(15),
            'animaux'         => $faker->boolean(25),
            'trajet_regulier' => $faker->boolean(40),
            'place_arr'       => $faker->boolean(50),
            'femme_only'      => $faker->boolean(10),
            'velo'            => $faker->boolean(15),
        ]);

        return (int) $db->insertID();
    }
}
