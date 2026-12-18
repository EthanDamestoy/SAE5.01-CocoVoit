<?php

namespace App\Database\Seeds;

use App\Constantes\StatutReservation;
use App\Constantes\StatutTrajet;
use CodeIgniter\Database\Seeder;
use DateTime;
use Faker\Factory;
use Faker\Generator;

/**
 * Remplit le compte admin@etu.univ.fr
 * pour avoir un profil complet à tester. Les avis sont créés ensuite par AvisSeeder.
 */
class AdminSeeder extends Seeder
{
    private const VEHICULES = [
        ['marque' => 'Peugeot', 'modele' => '308',     'couleur' => 'Grise',  'nb_places' => 4, 'moteur' => 'thermique'],
        ['marque' => 'Renault', 'modele' => 'Clio',    'couleur' => 'Blanche', 'nb_places' => 4, 'moteur' => 'hybride'],
        ['marque' => 'Tesla',   'modele' => 'Model 3', 'couleur' => 'Noire',  'nb_places' => 4, 'moteur' => 'electrique'],
    ];

    public function run(): void
    {
        $faker = Factory::create('fr_FR');
        $faker->seed(2033);

        $admin = $this->db->table('utilisateur')->where('email_univ', 'admin@etu.univ.fr')->get()->getRowArray();
        if (! $admin) {
            return;
        }
        $idAdmin = (int) $admin['id_user'];

        $this->db->table('utilisateur')->where('id_user', $idAdmin)->update([
            'email_facultatif' => 'super.admin@example.com',
        ]);
        $this->db->table('preference')->where('id_pref', $admin['id_pref'])->update([
            'prise_elec'      => true,
            'animaux'         => true,
            'trajet_regulier' => true,
            'place_arr'       => true,
            'bagage'          => true,
        ]);

        $vehicules = [];
        foreach (self::VEHICULES as $v) {
            $this->db->table('vehicule')->insert($v + ['id_user' => $idAdmin]);
            $vehicules[] = (int) $this->db->insertID();
        }

        $passagers = array_column(
            $this->db->table('utilisateur')->select('id_user')
                ->where('est_admin', false)->where('est_bloque', false)
                ->get()->getResultArray(),
            'id_user',
        );

        $statuts = array_merge(array_fill(0, 8, StatutTrajet::TERMINE), [StatutTrajet::ANNULE], array_fill(0, 3, StatutTrajet::A_VENIR));
        foreach ($statuts as $statut) {
            $depart = $statut === StatutTrajet::A_VENIR
                ? $faker->dateTimeBetween('+1 day', '+1 month')
                : $faker->dateTimeBetween('-3 months', '-2 days');
            $depart->setTime($faker->numberBetween(7, 19), $faker->randomElement([0, 15, 30, 45]));

            $idTrajet = $this->creerTrajet($faker, $idAdmin, $faker->randomElement($vehicules), $depart, $statut);

            if ($statut === StatutTrajet::ANNULE) {
                continue;
            }
            foreach ($faker->randomElements($passagers, $faker->numberBetween(1, 3)) as $idPassager) {
                $resa = $statut === StatutTrajet::TERMINE ? StatutReservation::ACCEPTEE : $faker->randomElement([StatutReservation::ACCEPTEE, StatutReservation::EN_ATTENTE]);
                $this->creerReservation($idPassager, $idTrajet, $depart, $resa, $statut === StatutTrajet::TERMINE);
            }
        }

        // Trajets en tant que passager, sur des trajets terminés d'autres conducteurs
        $trajets = $this->db->table('trajet t')
            ->select('t.id_trajet, t.date_heure_depart_estime')
            ->join('preference p', 'p.id_pref = t.id_pref')
            ->where('t.statut_trajet', StatutTrajet::TERMINE)
            ->where('t.id_conducteur !=', $idAdmin)
            ->where('p.femme_only', false)
            ->get()->getResultArray();

        foreach ($faker->randomElements($trajets, min(6, count($trajets))) as $t) {
            $this->creerReservation($idAdmin, (int) $t['id_trajet'], new DateTime($t['date_heure_depart_estime']), StatutReservation::ACCEPTEE, true);
        }
    }

    private function creerTrajet(Generator $faker, int $idConducteur, int $idVehicule, DateTime $depart, string $statut): int
    {
        [$dep, $arr] = $faker->randomElements(TrajetSeeder::LIEUX, 2);

        $this->db->table('trajet')->insert([
            'lieu_depart'               => $dep[0],
            'lieu_arrivee'              => $arr[0],
            'lat_depart'                => $dep[1],
            'long_depart'               => $dep[2],
            'lat_arrivee'               => $arr[1],
            'long_arrivee'              => $arr[2],
            'date_heure_depart_estime'  => $depart->format('Y-m-d H:i:s'),
            'date_heure_arrivee_estime' => (clone $depart)->modify('+' . $faker->numberBetween(20, 120) . ' minutes')->format('Y-m-d H:i:s'),
            'prix_par_place'            => $faker->randomFloat(2, 1, 15),
            'nb_places_proposees'       => 3,
            'statut_trajet'             => $statut,
            'id_conducteur'             => $idConducteur,
            'id_vehicule'               => $idVehicule,
            'id_pref'                   => PreferenceFactory::create($this->db, $faker, 'M'),
        ]);

        return (int) $this->db->insertID();
    }

    private function creerReservation(int $idPassager, int $idTrajet, DateTime $depart, string $statut, bool $termine): void
    {
        $this->db->table('reservation')->insert([
            'nb_places_reservees' => 1,
            'statut_reservation'  => $statut,
            'date_reservation'    => (clone $depart)->modify('-3 days')->format('Y-m-d H:i:s'),
            'date_traitement'     => $statut === StatutReservation::EN_ATTENTE ? null : (clone $depart)->modify('-2 days')->format('Y-m-d H:i:s'),
            'qr_code'             => $statut === StatutReservation::ACCEPTEE ? bin2hex(random_bytes(32)) : null,
            'date_scan'           => $termine ? $depart->format('Y-m-d H:i:s') : null,
            'id_passager'         => $idPassager,
            'id_trajet'           => $idTrajet,
        ]);
    }
}
