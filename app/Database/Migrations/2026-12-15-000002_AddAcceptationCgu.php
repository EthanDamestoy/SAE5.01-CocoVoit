<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddAcceptationCgu extends Migration
{
    public function up(): void
    {
        // null : CGU et politique de confidentialité pas encore acceptées
        $this->forge->addColumn('utilisateur', [
            'date_acceptation_cgu' => ['type' => 'TIMESTAMP', 'null' => true],
        ]);
    }

    public function down(): void
    {
        $this->forge->dropColumn('utilisateur', 'date_acceptation_cgu');
    }
}
