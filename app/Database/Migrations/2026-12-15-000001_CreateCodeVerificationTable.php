<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class CreateCodeVerificationTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id_code'          => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'code_hash'        => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => false],
            'nb_essais'        => ['type' => 'INT', 'null' => false, 'default' => 0],
            'date_creation'    => ['type' => 'TIMESTAMP', 'null' => false, 'default' => new RawSql('CURRENT_TIMESTAMP')],
            'date_expiration'  => ['type' => 'TIMESTAMP', 'null' => false],
            'date_utilisation' => ['type' => 'TIMESTAMP', 'null' => true],
            'id_user'          => ['type' => 'INT', 'unsigned' => true, 'null' => false],
        ]);
        $this->forge->addPrimaryKey('id_code');
        $this->forge->addKey('id_user');
        $this->forge->addForeignKey('id_user', 'utilisateur', 'id_user', '', 'CASCADE', 'fk_code_verification_user');
        $this->forge->createTable('code_verification', true);
    }

    public function down(): void
    {
        $this->forge->dropTable('code_verification', true, true);
    }
}
