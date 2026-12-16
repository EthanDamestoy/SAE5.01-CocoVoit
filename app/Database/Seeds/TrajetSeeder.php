<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use Faker\Factory;

class TrajetSeeder extends Seeder
{
    /** Lieux de test : [libellé, latitude, longitude] */
    private const LIEUX = [
        ['Campus universitaire - Parking principal', 49.495700, 0.107900],
        ['Gare SNCF',                                49.492500, 0.125300],
        ['Centre-ville - Hôtel de Ville',            49.494200, 0.107800],
        ['Résidence universitaire',                  49.500100, 0.121400],
        ['Centre commercial',                        49.508300, 0.168700],
        ['Rouen - Place Saint-Marc',                 49.437600, 1.101800],
        ['Caen - Gare',                              49.176600, -0.348400],
        ['Fécamp - Port',                            49.761700, 0.369500],
        ['Étretat - Centre',                         49.707300, 0.205800],
        ['Honfleur - Vieux Bassin',                  49.419400, 0.233000],
        ['Paris - Porte Maillot',                    48.878000, 2.282900],
        ['Lillebonne - Centre',                      49.520300, 0.536600],
    ];

    public function run(): void
    {
        $faker = Factory::create('fr_FR');
        $faker->seed(2028);

        $vehicules = $this->db->table('vehicule v')
            ->select('v.id_vehicule, v.id_user, v.nb_places, u.sexe')
            ->join('utilisateur u', 'u.id_user = v.id_user')
            ->orderBy('v.id_vehicule')
            ->get()->getResultArray();

        if ($vehicules === []) {
            return;
        }

        for ($i = 0; $i < 40; $i++) {
            $v = $faker->randomElement($vehicules);
            [$dep, $arr] = $faker->randomElements(self::LIEUX, 2);

            // ~40% passés, ~60% à venir
            $passe  = $faker->boolean(40);
            $depart = $passe
                ? $faker->dateTimeBetween('-3 months', '-1 day')
                : $faker->dateTimeBetween('+1 day', '+2 months');
            $depart->setTime((int) $faker->numberBetween(6, 20), $faker->randomElement([0, 15, 30, 45]));

            $distanceKm = $this->distanceKm($dep[1], $dep[2], $arr[1], $arr[2]);
            $dureeMin   = max(10, (int) round($distanceKm * 1.1)); // ~55 km/h de moyenne
            $arrivee    = (clone $depart)->modify("+{$dureeMin} minutes");

            if ($passe) {
                $statut = $faker->boolean(90) ? 'termine' : 'annule';
            } else {
                $statut = $faker->boolean(92) ? 'a_venir' : 'annule';
            }

            $this->db->table('trajet')->insert([
                'lieu_depart'               => $dep[0],
                'lieu_arrivee'              => $arr[0],
                'lat_depart'                => $dep[1],
                'long_depart'               => $dep[2],
                'lat_arrivee'               => $arr[1],
                'long_arrivee'              => $arr[2],
                'date_heure_depart_estime'  => $depart->format('Y-m-d H:i:s'),
                'date_heure_arrivee_estime' => $arrivee->format('Y-m-d H:i:s'),
                'prix_par_place'            => round(max(1, $distanceKm * 0.06), 2),
                'nb_places_proposees'       => $faker->numberBetween(1, (int) $v['nb_places']),
                'statut_trajet'             => $statut,
                'id_conducteur'             => $v['id_user'],
                'id_vehicule'               => $v['id_vehicule'],
                'id_pref'                   => PreferenceFactory::create($this->db, $faker, $v['sexe']),
            ]);
        }
    }

    private function distanceKm(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $r    = 6371;
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a    = sin($dLat / 2) ** 2 + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon / 2) ** 2;

        return $r * 2 * atan2(sqrt($a), sqrt(1 - $a));
    }
}
