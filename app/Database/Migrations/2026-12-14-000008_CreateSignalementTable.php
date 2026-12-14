<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class CreateSignalementTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id_signalement'   => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'motif'            => ['type' => 'VARCHAR', 'constraint' => 200, 'null' => false],
            'description'      => ['type' => 'VARCHAR', 'constraint' => 1000, 'null' => true],
            'date_signalement' => ['type' => 'TIMESTAMP', 'null' => false, 'default' => new RawSql('CURRENT_TIMESTAMP')],
            'id_auteur'        => ['type' => 'INT', 'unsigned' => true, 'null' => false],
            'id_destinataire'  => ['type' => 'INT', 'unsigned' => true, 'null' => false],
            'id_trajet'        => ['type' => 'INT', 'unsigned' => true, 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id_signalement');
        $this->forge->addForeignKey('id_auteur', 'utilisateur', 'id_user', '', '', 'fk_signalement_auteur');
        $this->forge->addForeignKey('id_destinataire', 'utilisateur', 'id_user', '', '', 'fk_signalement_destinataire');
        $this->forge->addForeignKey('id_trajet', 'trajet', 'id_trajet', '', '', 'fk_signalement_trajet');
        $this->forge->createTable('signalement', true);
    }

    public function down(): void
    {
        $this->forge->dropTable('signalement', true, true);
    }
}
