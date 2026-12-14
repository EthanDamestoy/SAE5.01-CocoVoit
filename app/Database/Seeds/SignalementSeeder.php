<?php

namespace App\Database\Seeds;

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

        $resas = $this->db->table('Reservation r')
            ->select('r.id_passager, t.id_conducteur, t.id_trajet, t.date_heure_arrivee_estime')
            ->join('Trajet t', 't.id_trajet = r.id_trajet')
            ->where('t.statut_trajet', 'termine')
            ->where('r.statut_reservation', 'acceptee')
            ->get()->getResultArray();

        foreach ($faker->randomElements($resas, min(6, count($resas))) as $r) {
            $motif = $faker->randomKey(self::MOTIFS);
            // Le plus souvent le passager signale le conducteur, parfois l'inverse
            [$auteur, $dest] = $faker->boolean(75)
                ? [$r['id_passager'], $r['id_conducteur']]
                : [$r['id_conducteur'], $r['id_passager']];

            $arrivee = new DateTime($r['date_heure_arrivee_estime']);

            $this->db->table('Signalement')->insert([
                'motif'            => $motif,
                'description'      => self::MOTIFS[$motif],
                'date_signalement' => $faker->dateTimeBetween($arrivee, (clone $arrivee)->modify('+2 days'))->format('Y-m-d H:i:s'),
                'id_auteur'        => $auteur,
                'id_destinataire'  => $dest,
                'id_trajet'        => $r['id_trajet'],
            ]);
        }

        // Un signalement hors trajet (id_trajet NULL) sur le compte bloqué
        $bloque = $this->db->table('Utilisateur')->select('id_user')->where('email_univ', 'bloque@etu.univ.fr')->get()->getRowArray();
        $admin  = $this->db->table('Utilisateur')->select('id_user')->where('email_univ', 'admin@etu.univ.fr')->get()->getRowArray();
        if ($bloque && $admin) {
            $this->db->table('Signalement')->insert([
                'motif'           => 'Faux profil',
                'description'     => 'Profil signalé par plusieurs utilisateurs, compte bloqué.',
                'id_auteur'       => $admin['id_user'],
                'id_destinataire' => $bloque['id_user'],
                'id_trajet'       => null,
            ]);
        }
    }
}
