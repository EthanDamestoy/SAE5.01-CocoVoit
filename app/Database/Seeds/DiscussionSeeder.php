<?php

namespace App\Database\Seeds;

use App\Constantes\StatutReservation;
use App\Constantes\StatutTrajet;
use CodeIgniter\Database\Seeder;
use RuntimeException;

/**
 * Ajoute des trajets à venir sans message, pour tester la création d'une discussion
 * entre conducteur@etu.univ.fr et passager@etu.univ.fr.
 *
 * Usage, après DatabaseSeeder : php spark db:seed DiscussionSeeder
 */
class DiscussionSeeder extends Seeder
{
    private const TRAJETS = [
        [['Gare SNCF', 49.492500, 0.125300], ['Rouen - Place Saint-Marc', 49.437600, 1.101800], 3, StatutReservation::ACCEPTEE],
        [['Étretat - Centre', 49.707300, 0.205800], ['Résidence universitaire', 49.500100, 0.121400], 5, StatutReservation::EN_ATTENTE],
        [['Centre commercial', 49.508300, 0.168700], ['Fécamp - Port', 49.761700, 0.369500], 7, StatutReservation::REFUSEE],
    ];

    public function run(): void
    {
        $vehicule = $this->db->table('vehicule v')
            ->select('v.id_vehicule, v.id_user')
            ->join('utilisateur u', 'u.id_user = v.id_user')
            ->where('u.email_univ', 'conducteur@etu.univ.fr')
            ->get()->getRowArray();
        $passager = $this->db->table('utilisateur')
            ->select('id_user')
            ->where('email_univ', 'passager@etu.univ.fr')
            ->get()->getRowArray();

        if ($vehicule === null || $passager === null) {
            throw new RuntimeException('Comptes de démo absents : lance d\'abord DatabaseSeeder.');
        }

        $this->db->transException(true)->transStart();

        foreach (self::TRAJETS as [$depart, $arrivee, $jours, $statut]) {
            $this->db->table('preference')->insert(['pmr' => false]);
            $idPref = (int) $this->db->insertID();
            $jour   = date('Y-m-d', strtotime("+{$jours} days"));

            $this->db->table('trajet')->insert([
                'lieu_depart'               => $depart[0],
                'lieu_arrivee'              => $arrivee[0],
                'lat_depart'                => $depart[1],
                'long_depart'               => $depart[2],
                'lat_arrivee'               => $arrivee[1],
                'long_arrivee'              => $arrivee[2],
                'date_heure_depart_estime'  => $jour . ' 08:00:00',
                'date_heure_arrivee_estime' => $jour . ' 09:15:00',
                'prix_par_place'            => 3,
                'nb_places_proposees'       => 2,
                'statut_trajet'             => StatutTrajet::A_VENIR,
                'id_conducteur'             => $vehicule['id_user'],
                'id_vehicule'               => $vehicule['id_vehicule'],
                'id_pref'                   => $idPref,
            ]);

            $this->db->table('reservation')->insert([
                'nb_places_reservees' => 1,
                'statut_reservation'  => $statut,
                'date_traitement'     => $statut === StatutReservation::EN_ATTENTE ? null : date('Y-m-d H:i:s'),
                'qr_code'             => $statut === StatutReservation::ACCEPTEE ? bin2hex(random_bytes(32)) : null,
                'id_passager'         => $passager['id_user'],
                'id_trajet'           => (int) $this->db->insertID(),
            ]);
        }

        $this->db->transComplete();
    }
}
