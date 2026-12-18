<?php

namespace App\Models;

use App\Constantes\StatutReservation;
use App\Constantes\StatutTrajet;
use CodeIgniter\I18n\Time;
use CodeIgniter\Model;

class ReservationModel extends Model
{
    /** Réservations encore valables : elles occupent des places. */
    public const STATUTS_ACTIFS = [StatutReservation::EN_ATTENTE, StatutReservation::ACCEPTEE];

    protected $table         = 'reservation';
    protected $primaryKey    = 'id_reservation';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'nb_places_reservees',
        'statut_reservation',
        'montant_paye',
        'stripe_session_id',
        'stripe_payment_intent',
        'date_remboursement',
        'id_passager',
        'id_trajet',
    ];

    public function aUneReservationActive(int $idPassager, int $idTrajet): bool
    {
        return $this->where('id_passager', $idPassager)
            ->where('id_trajet', $idTrajet)
            ->whereIn('statut_reservation', self::STATUTS_ACTIFS)
            ->countAllResults() > 0;
    }

    public function existePourSession(string $idSession): bool
    {
        return $this->where('stripe_session_id', $idSession)->countAllResults() > 0;
    }

    /**
     * Réservation active du passager sur un trajet qui n'est pas encore parti ; null sinon.
     *
     * @return array<string, mixed>|null
     */
    public function annulable(int $idReservation, int $idPassager): ?array
    {
        return $this->select('reservation.*')
            ->join('trajet', 'trajet.id_trajet = reservation.id_trajet')
            ->where('reservation.id_reservation', $idReservation)
            ->where('reservation.id_passager', $idPassager)
            ->whereIn('reservation.statut_reservation', self::STATUTS_ACTIFS)
            ->where('trajet.statut_trajet', StatutTrajet::A_VENIR)
            ->where('trajet.date_heure_depart_estime >', Time::now()->toDateTimeString())
            ->first();
    }
}
