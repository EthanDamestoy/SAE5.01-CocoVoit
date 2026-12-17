<?php

namespace App\Database\Seeds;

use App\Constantes\StatutReservation;
use App\Constantes\StatutTrajet;
use CodeIgniter\Database\Seeder;
use DateTime;
use Faker\Factory;

class ReservationSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Factory::create('fr_FR');
        $faker->seed(2029);

        $passagers = array_column(
            $this->db->table('utilisateur')
                ->select('id_user, sexe')
                ->where('est_admin', false)
                ->where('est_bloque', false)
                ->get()->getResultArray(),
            'sexe',
            'id_user',
        );

        $trajets = $this->db->table('trajet t')
            ->select('t.*, p.femme_only')
            ->join('preference p', 'p.id_pref = t.id_pref')
            ->orderBy('t.id_trajet')
            ->get()->getResultArray();

        foreach ($trajets as $t) {
            $placesRestantes = (int) $t['nb_places_proposees'];
            $autorises       = $t['femme_only'] === 't' ? array_keys($passagers, 'F', true) : array_keys($passagers);
            $candidats       = array_values(array_diff($autorises, [$t['id_conducteur']]));
            $nbDemandes      = $faker->numberBetween(0, min(4, count($candidats)));
            $depart          = new DateTime($t['date_heure_depart_estime']);

            foreach ($faker->randomElements($candidats, $nbDemandes) as $idPassager) {
                if ($placesRestantes <= 0) {
                    break;
                }

                $nbPlaces = $faker->numberBetween(1, min(2, $placesRestantes));
                $statut   = $this->statutPour($t['statut_trajet'], $faker);

                $finResa  = min(new DateTime(), (clone $depart)->modify('-2 hours'));
                $dateResa = $faker->dateTimeBetween((clone $finResa)->modify('-14 days'), $finResa);
                $dateTrait = $statut === StatutReservation::EN_ATTENTE
                    ? null
                    : $faker->dateTimeBetween($dateResa, min(new DateTime(), (clone $depart)->modify('-1 hour')));

                $qrCode   = null;
                $dateScan = null;
                if ($statut === StatutReservation::ACCEPTEE) {
                    $placesRestantes -= $nbPlaces;
                    $qrCode = bin2hex(random_bytes(32)); // 64 caractères hexadécimaux
                    if ($t['statut_trajet'] === StatutTrajet::TERMINE) {
                        $dateScan = (clone $depart)->modify('-' . $faker->numberBetween(0, 10) . ' minutes');
                    }
                }

                $this->db->table('reservation')->insert([
                    'nb_places_reservees' => $nbPlaces,
                    'statut_reservation'  => $statut,
                    'date_reservation'    => $dateResa->format('Y-m-d H:i:s'),
                    'date_traitement'     => $dateTrait?->format('Y-m-d H:i:s'),
                    'qr_code'             => $qrCode,
                    'date_scan'           => $dateScan?->format('Y-m-d H:i:s'),
                    'id_passager'         => $idPassager,
                    'id_trajet'           => $t['id_trajet'],
                ]);
            }
        }
    }

    private function statutPour(string $statutTrajet, \Faker\Generator $faker): string
    {
        return match ($statutTrajet) {
            StatutTrajet::TERMINE => $faker->randomElement([StatutReservation::ACCEPTEE, StatutReservation::ACCEPTEE, StatutReservation::ACCEPTEE, StatutReservation::REFUSEE]),
            StatutTrajet::ANNULE  => StatutReservation::ANNULEE,
            default   => $faker->randomElement([StatutReservation::EN_ATTENTE, StatutReservation::ACCEPTEE, StatutReservation::ACCEPTEE, StatutReservation::REFUSEE, StatutReservation::ANNULEE]),
        };
    }
}
