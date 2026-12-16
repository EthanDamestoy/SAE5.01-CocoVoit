<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class CreateAvisTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id_avis'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'note'            => ['type' => 'INT', 'null' => false],
            'commentaire'     => ['type' => 'VARCHAR', 'constraint' => 500, 'null' => true],
            'date_avis'       => ['type' => 'TIMESTAMP', 'null' => false, 'default' => new RawSql('CURRENT_TIMESTAMP')],
            'id_auteur'       => ['type' => 'INT', 'unsigned' => true, 'null' => false],
            'id_destinataire' => ['type' => 'INT', 'unsigned' => true, 'null' => false],
            'id_passager'     => ['type' => 'INT', 'unsigned' => true, 'null' => false],
            'id_trajet'       => ['type' => 'INT', 'unsigned' => true, 'null' => false],
        ]);
        $this->forge->addPrimaryKey('id_avis');
        $this->forge->addUniqueKey(['id_auteur', 'id_passager', 'id_trajet'], 'uq_avis_auteur_reservation');
        $this->forge->addForeignKey('id_auteur', 'utilisateur', 'id_user', '', '', 'fk_avis_auteur');
        $this->forge->addForeignKey('id_destinataire', 'utilisateur', 'id_user', '', '', 'fk_avis_destinataire');
        $this->forge->addForeignKey(['id_passager', 'id_trajet'], 'reservation', ['id_passager', 'id_trajet'], '', '', 'fk_avis_reservation');
        $this->forge->createTable('avis', true);
    }

    public function down(): void
    {
        $this->forge->dropTable('avis', true, true);
    }
}
