<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class CreateUtilisateurTable extends Migration
{
    public function up(): void
    {
        $bool = ['type' => 'BOOLEAN', 'null' => false, 'default' => false];

        $this->forge->addField([
            'id_user'           => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'nom'               => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => false],
            'prenom'            => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => false],
            'email_univ'        => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => false, 'unique' => true],
            'email_facultatif'  => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'sexe'              => ['type' => 'CHAR', 'constraint' => 1, 'null' => false],
            'mot_de_passe'      => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => false],
            'photo'             => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'est_anonyme'       => $bool,
            'est_verifie'       => $bool,
            'est_pilote_campus' => $bool,
            'date_inscription'  => ['type' => 'DATE', 'null' => false, 'default' => new RawSql('(CURRENT_DATE)')],
            'est_admin'         => $bool,
            'est_bloque'        => $bool,
            'id_pref'           => ['type' => 'INT', 'unsigned' => true, 'null' => false],
            'token_reinit'      => ['type' => 'VARCHAR', 'constraint' => 64, 'null' => true],
            'expiration_token'  => ['type' => 'TIMESTAMP', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id_user');
        $this->forge->addForeignKey('id_pref', 'preference', 'id_pref', '', '', 'fk_utilisateur_pref');
        $this->forge->createTable('utilisateur', true);
    }

    public function down(): void
    {
        $this->forge->dropTable('utilisateur', true, true);
    }
}
