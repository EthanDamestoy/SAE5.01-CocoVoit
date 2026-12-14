<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTrajetTable extends Migration
{
    public function up(): void
    {
        $coord = ['type' => 'NUMERIC', 'constraint' => '9,6', 'null' => false];

        $this->forge->addField([
            'id_trajet'                 => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'lieu_depart'               => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => false],
            'lieu_arrivee'              => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => false],
            'lat_depart'                => $coord,
            'long_depart'               => $coord,
            'lat_arrivee'               => $coord,
            'long_arrivee'              => $coord,
            'date_heure_depart_estime'  => ['type' => 'TIMESTAMP', 'null' => false],
            'date_heure_arrivee_estime' => ['type' => 'TIMESTAMP', 'null' => false],
            'prix_par_place'            => ['type' => 'NUMERIC', 'constraint' => '6,2', 'null' => false],
            'nb_places_proposees'       => ['type' => 'INT', 'null' => false],
            'statut_trajet'             => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => false, 'default' => 'a_venir'],
            'id_conducteur'             => ['type' => 'INT', 'unsigned' => true, 'null' => false],
            'id_vehicule'               => ['type' => 'INT', 'unsigned' => true, 'null' => false],
            'id_pref'                   => ['type' => 'INT', 'unsigned' => true, 'null' => false],
        ]);
        $this->forge->addPrimaryKey('id_trajet');
        $this->forge->addForeignKey('id_conducteur', 'Utilisateur', 'id_user', '', '', 'fk_trajet_conducteur');
        $this->forge->addForeignKey('id_vehicule', 'Vehicule', 'id_vehicule', '', '', 'fk_trajet_vehicule');
        $this->forge->addForeignKey('id_pref', 'Preference', 'id_pref', '', '', 'fk_trajet_pref');
        $this->forge->createTable('Trajet', true);
    }

    public function down(): void
    {
        $this->forge->dropTable('Trajet', true, true);
    }
}
