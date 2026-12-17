<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePreferenceTable extends Migration
{
    public function up(): void
    {
        $bool = ['type' => 'BOOLEAN', 'null' => false, 'default' => false];

        $this->forge->addField([
            'id_pref'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'prise_elec'      => $bool,
            'pmr'             => $bool,
            'fumeur'          => $bool,
            'animaux'         => $bool,
            'trajet_regulier' => $bool,
            'place_arr'       => $bool,
            'femme_only'      => $bool,
            'velo'            => $bool,
            'bagage'          => $bool,
        ]);
        $this->forge->addPrimaryKey('id_pref');
        $this->forge->createTable('preference', true);
    }

    public function down(): void
    {
        $this->forge->dropTable('preference', true, true);
    }
}
