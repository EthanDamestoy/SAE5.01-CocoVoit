<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Paiement Stripe d'une réservation : montant, session de paiement et remboursement.
 */
class AddPaiementReservation extends Migration
{
    public function up(): void
    {
        $this->forge->addColumn('reservation', [
            'montant_paye'          => ['type' => 'NUMERIC', 'constraint' => '7,2', 'null' => true],
            'stripe_session_id'     => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'stripe_payment_intent' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'date_remboursement'    => ['type' => 'TIMESTAMP', 'null' => true],
        ]);

        // Une session de paiement ne crée qu'une réservation, même si la page de retour est rechargée.
        $this->forge->addUniqueKey('stripe_session_id', 'uq_reservation_stripe_session');
        $this->forge->processIndexes('reservation');
    }

    public function down(): void
    {
        $this->forge->dropColumn('reservation', ['montant_paye', 'stripe_session_id', 'stripe_payment_intent', 'date_remboursement']);
    }
}
