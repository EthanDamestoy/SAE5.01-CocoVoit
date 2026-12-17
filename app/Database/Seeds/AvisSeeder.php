<?php

namespace App\Database\Seeds;

use App\Constantes\StatutReservation;
use App\Constantes\StatutTrajet;
use CodeIgniter\Database\Seeder;
use DateTime;
use Faker\Factory;

class AvisSeeder extends Seeder
{
    private const COMMENTAIRES = [
        5 => ['Super trajet, très ponctuel !', 'Conduite agréable, je recommande.', 'Parfait, merci beaucoup !'],
        4 => ['Bon trajet dans l\'ensemble.', 'Sympa, petit retard mais rien de grave.', 'Très bien.'],
        3 => ['Correct, sans plus.', 'Un peu en retard.', 'Trajet moyen.'],
        2 => ['Beaucoup de retard.', 'Conduite un peu brusque.', 'Peu communicatif.'],
        1 => ['Ne s\'est pas présenté au rendez-vous.', 'Très mauvaise expérience.', 'À éviter.'],
    ];

    public function run(): void
    {
        $faker = Factory::create('fr_FR');
        $faker->seed(2030);

        $resas = $this->db->table('reservation r')
            ->select('r.id_reservation, r.id_passager, t.id_conducteur, t.date_heure_arrivee_estime')
            ->join('trajet t', 't.id_trajet = r.id_trajet')
            ->where('r.statut_reservation', StatutReservation::ACCEPTEE)
            ->where('t.statut_trajet', StatutTrajet::TERMINE)
            ->get()->getResultArray();

        foreach ($resas as $r) {
            $arrivee = new DateTime($r['date_heure_arrivee_estime']);

            if ($faker->boolean(80)) {
                $this->insertAvis($faker, $r['id_passager'], $r['id_conducteur'], $r['id_reservation'], $arrivee);
            }
            if ($faker->boolean(50)) {
                $this->insertAvis($faker, $r['id_conducteur'], $r['id_passager'], $r['id_reservation'], $arrivee);
            }
        }
    }

    private function insertAvis(\Faker\Generator $faker, int $auteur, int $destinataire, int $idResa, DateTime $arrivee): void
    {
        $note = $faker->randomElement([5, 5, 5, 4, 4, 4, 3, 2, 1]);

        $this->db->table('avis')->insert([
            'note'            => $note,
            'commentaire'     => $faker->optional(0.8)->randomElement(self::COMMENTAIRES[$note]),
            'date_avis'       => $faker->dateTimeBetween($arrivee, (clone $arrivee)->modify('+3 days'))->format('Y-m-d H:i:s'),
            'id_auteur'       => $auteur,
            'id_destinataire' => $destinataire,
            'id_reservation'  => $idResa,
        ]);
    }
}
