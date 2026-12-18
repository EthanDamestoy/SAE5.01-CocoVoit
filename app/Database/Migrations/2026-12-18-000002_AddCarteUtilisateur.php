<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Carte bancaire enregistrée chez Stripe : seules ses références et ce qu'il faut pour l'afficher sont gardés ici.
 */
class AddCarteUtilisateur extends Migration
{
    private const COLONNES = ['stripe_client_id', 'stripe_carte_id', 'carte_marque', 'carte_fin', 'carte_expiration'];

    public function up(): void
    {
        $this->forge->addColumn('utilisateur', [
            'stripe_client_id' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'stripe_carte_id'  => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'carte_marque'     => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'carte_fin'        => ['type' => 'CHAR', 'constraint' => 4, 'null' => true],
            'carte_expiration' => ['type' => 'CHAR', 'constraint' => 7, 'null' => true], // MM/AAAA
        ]);
    }

    public function down(): void
    {
        $this->forge->dropColumn('utilisateur', self::COLONNES);
    }
}
