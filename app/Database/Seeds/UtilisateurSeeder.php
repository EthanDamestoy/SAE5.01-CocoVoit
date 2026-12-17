<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use Faker\Factory;

class UtilisateurSeeder extends Seeder
{
    /** Mot de passe de tous les comptes de test. */
    public const PASSWORD = 'password';

    public function run(): void
    {
        $faker = Factory::create('fr_FR');
        $faker->seed(2026);

        $hash = password_hash(self::PASSWORD, PASSWORD_DEFAULT);

        $fixes = [
            ['nom' => 'Admin',    'prenom' => 'Super',  'email_univ' => 'admin@etu.univ.fr',      'sexe' => 'M', 'est_admin' => true,  'est_verifie' => true, 'est_pilote_campus' => false],
            ['nom' => 'Martin',   'prenom' => 'Lucas',  'email_univ' => 'conducteur@etu.univ.fr', 'sexe' => 'M', 'est_admin' => false, 'est_verifie' => true, 'est_pilote_campus' => true],
            ['nom' => 'Bernard',  'prenom' => 'Emma',   'email_univ' => 'passager@etu.univ.fr',   'sexe' => 'F', 'est_admin' => false, 'est_verifie' => true, 'est_pilote_campus' => false],
            ['nom' => 'Bloqué',   'prenom' => 'Kevin',  'email_univ' => 'bloque@etu.univ.fr',     'sexe' => 'M', 'est_admin' => false, 'est_verifie' => true, 'est_pilote_campus' => false, 'est_bloque' => true],
        ];

        foreach ($fixes as $u) {
            $this->db->table('utilisateur')->insert($u + [
                'mot_de_passe'     => $hash,
                'est_anonyme'      => false,
                'est_bloque'       => false,
                'date_acceptation_cgu' => date('Y-m-d H:i:s'),
                'date_inscription' => $faker->dateTimeBetween('-1 year', '-1 month')->format('Y-m-d'),
                'id_pref'          => PreferenceFactory::create($this->db, $faker, $u['sexe']),
            ]);
        }

        // Utilisateurs aléatoires
        for ($i = 0; $i < 30; $i++) {
            $sexe   = $faker->randomElement(['M', 'F']);
            $prenom = $sexe === 'M' ? $faker->firstNameMale() : $faker->firstNameFemale();
            $nom    = $faker->lastName();
            $slug   = strtolower(iconv('UTF-8', 'ASCII//TRANSLIT', $prenom . '.' . $nom));
            $slug   = preg_replace('/[^a-z.]/', '', $slug);

            $this->db->table('utilisateur')->insert([
                'nom'               => $nom,
                'prenom'            => $prenom,
                'email_univ'        => $faker->unique()->numerify($slug . '##@etu.univ.fr'),
                'email_facultatif'  => $faker->optional(0.4)->safeEmail(),
                'sexe'              => $sexe,
                'mot_de_passe'      => $hash,
                'photo'             => $faker->optional(0.5)->passthrough('uploads/photos/user_' . ($i + 1) . '.jpg'),
                'est_anonyme'       => $faker->boolean(10),
                'est_verifie'       => $faker->boolean(85),
                'est_pilote_campus' => $faker->boolean(15),
                'date_inscription'  => $faker->dateTimeBetween('-1 year', 'now')->format('Y-m-d'),
                'est_admin'         => false,
                'date_acceptation_cgu' => date('Y-m-d H:i:s'),
                'est_bloque'        => $faker->boolean(5),
                'id_pref'           => PreferenceFactory::create($this->db, $faker, $sexe),
            ]);
        }
    }
}
