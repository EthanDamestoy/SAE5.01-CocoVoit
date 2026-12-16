<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class CreateReservationTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id_reservation'      => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'nb_places_reservees' => ['type' => 'INT', 'null' => false],
            'statut_reservation'  => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => false, 'default' => 'en_attente'],
            'date_reservation'    => ['type' => 'TIMESTAMP', 'null' => false, 'default' => new RawSql('CURRENT_TIMESTAMP')],
            'date_traitement'     => ['type' => 'TIMESTAMP', 'null' => true],
            'qr_code'             => ['type' => 'VARCHAR', 'constraint' => 64, 'null' => true],
            'date_scan'           => ['type' => 'TIMESTAMP', 'null' => true],
            'id_passager'         => ['type' => 'INT', 'unsigned' => true, 'null' => false],
            'id_trajet'           => ['type' => 'INT', 'unsigned' => true, 'null' => false],
        ]);
        $this->forge->addPrimaryKey('id_reservation');
        $this->forge->addForeignKey('id_passager', 'utilisateur', 'id_user', '', '', 'fk_reservation_passager');
        $this->forge->addForeignKey('id_trajet', 'trajet', 'id_trajet', '', '', 'fk_reservation_trajet');
        $this->forge->createTable('reservation', true);
    }

    public function down(): void
    {
        $this->forge->dropTable('reservation', true, true);
    }
}
