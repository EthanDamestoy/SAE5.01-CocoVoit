<?php

namespace App\Database\Seeds;

use App\Constantes\StatutReservation;
use App\Constantes\StatutTrajet;
use CodeIgniter\Database\Seeder;
use DateTime;
use Faker\Factory;
use RuntimeException;

/**
 * Ajoute des trajets terminés au conducteur de test, avec des avis pour lui et pour la passagère de test.
 *
 * Usage : php spark db:seed AvisComptesTestSeeder (chaque lancement ajoute de nouveaux trajets)
 */
class AvisComptesTestSeeder extends Seeder
{
    /** Avis reçus par le conducteur : [note, commentaire] */
    private const AVIS_CONDUCTEUR = [
        [5, 'Super trajet, très ponctuel !'],
        [4, 'Sympa, petit retard mais rien de grave.'],
        [5, 'Conduite agréable, je recommande.'],
        [3, 'Correct, sans plus.'],
        [5, null],
        [4, 'Bon trajet dans l\'ensemble.'],
    ];

    public function run(): void
    {
        $faker = Factory::create('fr_FR');

        $vehicule = $this->db->table('vehicule v')
            ->select('v.id_vehicule, v.id_user')
            ->join('utilisateur u', 'u.id_user = v.id_user')
            ->where('u.email_univ', 'conducteur@etu.univ.fr')
            ->get()->getRowArray();

        $passagers = array_column(
            $this->db->table('utilisateur')
                ->select('id_user')
                ->where(['est_admin' => false, 'est_bloque' => false, 'est_verifie' => true])
                ->where('email_univ !=', 'conducteur@etu.univ.fr')
                ->orderBy("CASE WHEN email_univ = 'passager@etu.univ.fr' THEN 0 ELSE 1 END, id_user", '', false)
                ->limit(3)
                ->get()->getResultArray(),
            'id_user',
        );

        if ($vehicule === null || $passagers === []) {
            throw new RuntimeException('Comptes de test absents : lancer d\'abord DatabaseSeeder.');
        }

        $this->db->transStart();

        foreach (self::AVIS_CONDUCTEUR as $i => [$note, $commentaire]) {
            $depart          = new DateTime('-' . (($i + 1) * 5) . ' days 08:00');
            $arrivee         = (clone $depart)->modify('+30 minutes');
            $idPassager      = (int) $passagers[$i % count($passagers)];
            [$dep, $arr]     = $faker->randomElements(TrajetSeeder::LIEUX, 2);

            $this->db->table('trajet')->insert([
                'lieu_depart'               => $dep[0],
                'lieu_arrivee'              => $arr[0],
                'lat_depart'                => $dep[1],
                'long_depart'               => $dep[2],
                'lat_arrivee'               => $arr[1],
                'long_arrivee'              => $arr[2],
                'date_heure_depart_estime'  => $depart->format('Y-m-d H:i:s'),
                'date_heure_arrivee_estime' => $arrivee->format('Y-m-d H:i:s'),
                'prix_par_place'            => 2,
                'nb_places_proposees'       => 3,
                'statut_trajet'             => StatutTrajet::TERMINE,
                'id_conducteur'             => $vehicule['id_user'],
                'id_vehicule'               => $vehicule['id_vehicule'],
                'id_pref'                   => PreferenceFactory::create($this->db, $faker, 'M'),
            ]);
            $idTrajet = (int) $this->db->insertID();

            $this->db->table('reservation')->insert([
                'nb_places_reservees' => 1,
                'statut_reservation'  => StatutReservation::ACCEPTEE,
                'date_reservation'    => (clone $depart)->modify('-3 days')->format('Y-m-d H:i:s'),
                'date_traitement'     => (clone $depart)->modify('-2 days')->format('Y-m-d H:i:s'),
                'qr_code'             => bin2hex(random_bytes(32)),
                'date_scan'           => $depart->format('Y-m-d H:i:s'),
                'id_passager'         => $idPassager,
                'id_trajet'           => $idTrajet,
            ]);
            $idReservation = (int) $this->db->insertID();

            $avis = [
                'date_avis'      => (clone $arrivee)->modify('+3 hours')->format('Y-m-d H:i:s'),
                'id_reservation' => $idReservation,
            ];
            $this->db->table('avis')->insert($avis + [
                'note'            => $note,
                'commentaire'     => $commentaire,
                'id_auteur'       => $idPassager,
                'id_destinataire' => $vehicule['id_user'],
            ]);
            $this->db->table('avis')->insert($avis + [
                'note'            => 5,
                'commentaire'     => 'À l\'heure et sympathique.',
                'id_auteur'       => $vehicule['id_user'],
                'id_destinataire' => $idPassager,
            ]);
        }

        $this->db->transComplete();
    }
}
