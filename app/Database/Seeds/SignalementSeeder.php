<?php

namespace App\Database\Seeds;

use App\Constantes\StatutReservation;
use App\Constantes\StatutTrajet;
use CodeIgniter\Database\Seeder;
use DateTime;
use Faker\Factory;

class SignalementSeeder extends Seeder
{
    private const MOTIFS = [
        'Retard important'         => 'Le conducteur est arrivé avec plus de 30 minutes de retard sans prévenir.',
        'Absence au rendez-vous'   => 'La personne ne s\'est pas présentée au point de rendez-vous.',
        'Comportement inapproprié' => 'Propos déplacés pendant le trajet.',
        'Conduite dangereuse'      => 'Excès de vitesse répétés sur l\'autoroute.',
        'Faux profil'              => null,
    ];

    public function run(): void
    {
        $faker = Factory::create('fr_FR');
        $faker->seed(2032);

        $resas = $this->db->table('reservation r')
            ->select('r.id_passager, t.id_conducteur, t.id_trajet, t.date_heure_arrivee_estime')
            ->join('trajet t', 't.id_trajet = r.id_trajet')
            ->where('t.statut_trajet', StatutTrajet::TERMINE)
            ->where('r.statut_reservation', StatutReservation::ACCEPTEE)
            ->get()->getResultArray();

        foreach ($faker->randomElements($resas, min(6, count($resas))) as $r) {
            $motif = $faker->randomKey(self::MOTIFS);
            [$auteur, $dest] = $faker->boolean(75)
                ? [$r['id_passager'], $r['id_conducteur']]
                : [$r['id_conducteur'], $r['id_passager']];

            $arrivee = new DateTime($r['date_heure_arrivee_estime']);

            $this->db->table('signalement')->insert([
                'motif'            => $motif,
                'description'      => self::MOTIFS[$motif],
                'date_signalement' => $faker->dateTimeBetween($arrivee, (clone $arrivee)->modify('+2 days'))->format('Y-m-d H:i:s'),
                'id_auteur'        => $auteur,
                'id_destinataire'  => $dest,
                'id_trajet'        => $r['id_trajet'],
            ]);
        }

        $bloque = $this->db->table('utilisateur')->select('id_user')->where('email_univ', 'bloque@etu.univ.fr')->get()->getRowArray();
        $admin  = $this->db->table('utilisateur')->select('id_user')->where('email_univ', 'admin@etu.univ.fr')->get()->getRowArray();
        if ($bloque && $admin) {
            $this->db->table('signalement')->insert([
                'motif'           => 'Faux profil',
                'description'     => 'Profil signalé par plusieurs utilisateurs, compte bloqué.',
                'id_auteur'       => $admin['id_user'],
                'id_destinataire' => $bloque['id_user'],
                'id_trajet'       => null,
            ]);
        }
    }
}
