<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class DropEstAnonyme extends Migration
{
    public function up(): void
    {
        $this->forge->dropColumn('utilisateur', 'est_anonyme');
    }

    public function down(): void
    {
        $this->forge->addColumn('utilisateur', [
            'est_anonyme' => ['type' => 'BOOLEAN', 'null' => false, 'default' => false],
        ]);
    }
}
