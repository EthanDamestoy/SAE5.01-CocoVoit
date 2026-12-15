<?php

namespace App\Database\Seeds;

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
            // Un trajet « femmes uniquement » n'accepte que des passagères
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

                // Dates toujours dans le passé et avant le départ
                $finResa  = min(new DateTime(), (clone $depart)->modify('-2 hours'));
                $dateResa = $faker->dateTimeBetween((clone $finResa)->modify('-14 days'), $finResa);
                $dateTrait = $statut === 'en_attente'
                    ? null
                    : $faker->dateTimeBetween($dateResa, min(new DateTime(), (clone $depart)->modify('-1 hour')));

                $qrCode   = null;
                $dateScan = null;
                if ($statut === 'acceptee') {
                    $placesRestantes -= $nbPlaces;
                    $qrCode = bin2hex(random_bytes(32)); // 64 caractères hexadécimaux
                    if ($t['statut_trajet'] === 'termine') {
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
            'termine' => $faker->randomElement(['acceptee', 'acceptee', 'acceptee', 'refusee']),
            'annule'  => 'annulee',
            default   => $faker->randomElement(['en_attente', 'acceptee', 'acceptee', 'refusee', 'annulee']),
        };
    }
}
