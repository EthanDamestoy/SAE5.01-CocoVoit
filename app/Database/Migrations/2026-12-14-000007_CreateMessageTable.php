<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class CreateMessageTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id_message'        => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'contenu'           => ['type' => 'VARCHAR', 'constraint' => 1000, 'null' => false],
            'date_envoi'        => ['type' => 'TIMESTAMP', 'null' => false, 'default' => new RawSql('CURRENT_TIMESTAMP')],
            'est_censure'       => ['type' => 'BOOLEAN', 'null' => false, 'default' => false],
            'id_expediteur'     => ['type' => 'INT', 'unsigned' => true, 'null' => false],
            'id_trajet'         => ['type' => 'INT', 'unsigned' => true, 'null' => false],
            'id_message_parent' => ['type' => 'INT', 'unsigned' => true, 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id_message');
        $this->forge->addForeignKey('id_expediteur', 'utilisateur', 'id_user', '', '', 'fk_message_expediteur');
        $this->forge->addForeignKey('id_trajet', 'trajet', 'id_trajet', '', '', 'fk_message_trajet');
        $this->forge->addForeignKey('id_message_parent', 'message', 'id_message', '', 'SET NULL', 'fk_message_parent');
        $this->forge->createTable('message', true);
    }

    public function down(): void
    {
        $this->forge->dropTable('message', true, true);
    }
}
