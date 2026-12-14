<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use DateTime;
use Faker\Factory;

class MessageSeeder extends Seeder
{
    private const QUESTIONS = [
        'Bonjour, est-ce qu\'il reste de la place pour un sac de sport ?',
        'Le point de rendez-vous est exactement où ?',
        'Est-ce possible de me déposer un peu avant l\'arrivée ?',
        'Vous partez bien à l\'heure indiquée ?',
        'Je peux venir avec mon vélo pliant ?',
        'Bonjour, je serai peut-être 5 minutes en retard, désolé !',
    ];

    private const REPONSES = [
        'Oui, pas de souci !',
        'Devant l\'entrée principale, voiture garée à droite.',
        'Oui, aucun problème, dites-moi où.',
        'Oui, départ à l\'heure pile.',
        'Malheureusement non, le coffre est plein.',
        'D\'accord, je vous attends.',
    ];

    public function run(): void
    {
        $faker = Factory::create('fr_FR');
        $faker->seed(2031);

        $trajets = $this->db->table('trajet')->orderBy('id_trajet')->get()->getResultArray();

        foreach ($trajets as $t) {
            $passagers = array_column(
                $this->db->table('reservation')->select('id_passager')
                    ->where('id_trajet', $t['id_trajet'])->get()->getResultArray(),
                'id_passager',
            );
            if ($passagers === []) {
                continue;
            }

            $depart = new DateTime($t['date_heure_depart_estime']);
            $fin    = min(new DateTime(), (clone $depart)->modify('-3 hours'));
            $date   = $faker->dateTimeBetween((clone $fin)->modify('-7 days'), $fin);

            foreach ($faker->randomElements($passagers, $faker->numberBetween(1, count($passagers))) as $idPassager) {
                $idx = $faker->numberBetween(0, count(self::QUESTIONS) - 1);

                // Question du passager
                $this->db->table('message')->insert([
                    'contenu'       => self::QUESTIONS[$idx],
                    'date_envoi'    => $date->format('Y-m-d H:i:s'),
                    'est_censure'   => false,
                    'id_expediteur' => $idPassager,
                    'id_trajet'     => $t['id_trajet'],
                ]);
                $idQuestion = (int) $this->db->insertID();
                $date->modify('+' . $faker->numberBetween(5, 120) . ' minutes');

                // Réponse du conducteur (70%)
                if ($faker->boolean(70)) {
                    $this->db->table('message')->insert([
                        'contenu'           => self::REPONSES[$idx],
                        'date_envoi'        => $date->format('Y-m-d H:i:s'),
                        'est_censure'       => false,
                        'id_expediteur'     => $t['id_conducteur'],
                        'id_trajet'         => $t['id_trajet'],
                        'id_message_parent' => $idQuestion,
                    ]);
                    $date->modify('+' . $faker->numberBetween(5, 60) . ' minutes');
                }
            }

            // Quelques messages censurés
            if ($faker->boolean(10)) {
                $this->db->table('message')->insert([
                    'contenu'       => 'Message supprimé par la modération.',
                    'date_envoi'    => $date->format('Y-m-d H:i:s'),
                    'est_censure'   => true,
                    'id_expediteur' => $faker->randomElement($passagers),
                    'id_trajet'     => $t['id_trajet'],
                ]);
            }
        }
    }
}
