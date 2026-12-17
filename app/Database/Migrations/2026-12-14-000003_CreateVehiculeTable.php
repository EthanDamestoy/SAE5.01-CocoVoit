<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateVehiculeTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id_vehicule' => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'marque'      => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => false],
            'modele'      => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => false],
            'couleur'     => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => false],
            'nb_places'   => ['type' => 'INT', 'null' => false],
            'moteur'      => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => false, 'default' => 'thermique'],
            'id_user'     => ['type' => 'INT', 'unsigned' => true, 'null' => false],
        ]);
        $this->forge->addPrimaryKey('id_vehicule');
        $this->forge->addForeignKey('id_user', 'utilisateur', 'id_user', '', '', 'fk_vehicule_user');
        $this->forge->createTable('vehicule', true);
    }

    public function down(): void
    {
        $this->forge->dropTable('vehicule', true, true);
    }
}
