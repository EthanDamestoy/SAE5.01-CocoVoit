<?php

namespace App\Services;

use App\Constantes\StatutReservation;
use App\Models\ReservationModel;
use App\Models\TrajetModel;
use App\Models\UtilisateurModel;
use CodeIgniter\I18n\Time;
use RuntimeException;

/**
 * Réservation d'un trajet : la réservation n'est créée qu'une fois les places payées,
 * et son annulation rembourse le passager.
 */
class ReservationService
{
    public function __construct(private readonly PaiementService $paiements) {}

    /**
     * Pourquoi le passager ne peut pas réserver $places places du trajet ; null s'il le peut.
     *
     * @param array<string, mixed>|null $trajet ligne de TrajetModel::pourReservation()
     */
    public function motifRefus(?array $trajet, int $idPassager, int $places): ?string
    {
        if ($trajet === null || ! TrajetModel::estAVenir($trajet)) {
            return lang('Reservations.trajetIndisponible');
        }
        if ((int) $trajet['id_conducteur'] === $idPassager) {
            return lang('Reservations.propreTrajet');
        }
        if ($trajet['preferences']['femme_only'] && $this->sexe($idPassager) !== 'F') {
            return lang('Reservations.femmesUniquement');
        }
        if (model(ReservationModel::class)->aUneReservationActive($idPassager, (int) $trajet['id_trajet'])) {
            return lang('Reservations.dejaReserve');
        }
        if ($places > $trajet['places_restantes']) {
            return lang('Reservations.placesInsuffisantes', ['places' => $trajet['places_restantes']]);
        }

        return null;
    }

    /**
     * Crée la demande de réservation payée, par la page Stripe ($idSession) ou par la carte enregistrée (null).
     *
     * @param array{id_trajet: int, id_passager: int, places: int, montant: float, payment_intent: string} $paiement
     */
    public function enregistrer(array $paiement, ?string $idSession): void
    {
        model(ReservationModel::class)->insert([
            'nb_places_reservees'   => $paiement['places'],
            'statut_reservation'    => StatutReservation::EN_ATTENTE,
            'montant_paye'          => $paiement['montant'],
            'stripe_session_id'     => $idSession,
            'stripe_payment_intent' => $paiement['payment_intent'],
            'id_passager'           => $paiement['id_passager'],
            'id_trajet'             => $paiement['id_trajet'],
        ]);
    }

    /**
     * Annule la réservation et rembourse ce qui a été payé (les réservations d'avant le paiement n'ont rien à rembourser).
     *
     * @param array<string, mixed> $reservation ligne de ReservationModel::annulable()
     *
     * @throws RuntimeException si le remboursement échoue : la réservation reste alors valable
     */
    public function annuler(array $reservation): void
    {
        $modifs = ['statut_reservation' => StatutReservation::ANNULEE];

        if ($reservation['stripe_payment_intent'] !== null && $reservation['date_remboursement'] === null) {
            $this->paiements->rembourser($reservation['stripe_payment_intent']);
            $modifs['date_remboursement'] = Time::now()->toDateTimeString();
        }

        model(ReservationModel::class)->update($reservation['id_reservation'], $modifs);
    }

    private function sexe(int $idUser): ?string
    {
        return model(UtilisateurModel::class)->select('sexe')->find($idUser)['sexe'] ?? null;
    }
}
