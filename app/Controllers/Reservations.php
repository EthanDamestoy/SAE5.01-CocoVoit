<?php

namespace App\Controllers;

use App\Constantes\CleSession;
use App\Constantes\Notif;
use App\Constantes\Page;
use App\Models\ReservationModel;
use App\Models\TrajetModel;
use App\Services\CarteService;
use App\Services\PaiementService;
use App\Services\ReservationService;
use CodeIgniter\HTTP\RedirectResponse;
use Config\Services;
use RuntimeException;

/**
 * Réservation d'un trajet payée par Stripe Checkout, et son annulation. Connexion vérifiée par le filtre.
 */
class Reservations extends BaseController
{
    private readonly PaiementService $paiements;
    private readonly ReservationService $reservations;
    private readonly CarteService $cartes;

    public function __construct()
    {
        $this->paiements    = Services::paiementService();
        $this->reservations = Services::reservationService();
        $this->cartes       = Services::carteService();
    }

    public function reserver(int $idTrajet): RedirectResponse
    {
        if (! $this->validate(['places' => 'required|is_natural_no_zero'])) {
            return $this->erreur(lang('Reservations.placesInvalides'), redirect()->back());
        }

        $places = (int) $this->request->getPost('places');
        $trajet = model(TrajetModel::class)->pourReservation($idTrajet);
        $motif  = $this->reservations->motifRefus($trajet, $this->idUser(), $places);

        if ($motif !== null) {
            return $this->erreur($motif, redirect()->back());
        }

        if ($this->payerAvecCarte($trajet, $places)) {
            return redirect()->to(Page::TRAJETS)->with(Notif::SUCCES, lang('Reservations.reserveeAvecCarte'));
        }

        try {
            return redirect()->to($this->paiements->creerSession($trajet, $places, $this->idUser()));
        } catch (RuntimeException $e) {
            log_message('error', $e->getMessage());

            return $this->erreur(lang('Reservations.paiementIndisponible'), redirect()->back());
        }
    }

    /**
     * Retour de Stripe après le paiement : crée la réservation si la session est bien payée par l'utilisateur.
     */
    public function paiementReussi(): RedirectResponse
    {
        $idSession = (string) $this->request->getGet('session_id');

        if ($idSession === '') {
            return $this->erreur(lang('Reservations.paiementNonValide'));
        }
        // Page rechargée : la réservation est déjà faite.
        if (model(ReservationModel::class)->existePourSession($idSession)) {
            return redirect()->to(Page::TRAJETS)->with(Notif::SUCCES, lang('Reservations.reservee'));
        }

        try {
            $paiement = $this->paiements->sessionPayee($idSession);
        } catch (RuntimeException $e) {
            log_message('error', $e->getMessage());
            $paiement = null;
        }

        if ($paiement === null || $paiement['id_passager'] !== $this->idUser()) {
            return $this->erreur(lang('Reservations.paiementNonValide'));
        }

        // Le trajet a pu se remplir pendant le paiement : on rembourse.
        $trajet = model(TrajetModel::class)->pourReservation($paiement['id_trajet']);
        if ($this->reservations->motifRefus($trajet, $this->idUser(), $paiement['places']) !== null) {
            return $this->rembourserPaiement($paiement['payment_intent']);
        }

        $this->reservations->enregistrer($paiement, $idSession);

        return redirect()->to(Page::TRAJETS)->with(Notif::SUCCES, lang('Reservations.reservee'));
    }

    public function paiementAnnule(): RedirectResponse
    {
        return redirect()->to(Page::TRAJETS)->with(Notif::INFO, lang('Reservations.paiementAnnule'));
    }

    public function annuler(int $idReservation): RedirectResponse
    {
        $reservation = model(ReservationModel::class)->annulable($idReservation, $this->idUser());

        if ($reservation === null) {
            return $this->erreur(lang('Reservations.annulationImpossible'));
        }

        try {
            $this->reservations->annuler($reservation);
        } catch (RuntimeException $e) {
            log_message('error', $e->getMessage());

            return $this->erreur(lang('Reservations.remboursementErreur'));
        }

        $rembourse = $reservation['stripe_payment_intent'] !== null;

        return redirect()->to(Page::TRAJETS)
            ->with(Notif::SUCCES, lang($rembourse ? 'Reservations.annuleeRemboursee' : 'Reservations.annulee'));
    }

    /**
     * Débite la carte enregistrée et crée la réservation ; false sans carte ou si elle est refusée,
     * le passager paie alors sur la page de Stripe.
     *
     * @param array<string, mixed> $trajet
     */
    private function payerAvecCarte(array $trajet, int $places): bool
    {
        $carte = $this->cartes->carte($this->idUser());

        if ($carte === null) {
            return false;
        }

        try {
            $paiement = $this->paiements->payerAvecCarte($trajet, $places, $this->idUser(), $carte['client'], $carte['id']);
        } catch (RuntimeException $e) {
            log_message('warning', 'Carte enregistrée refusée : ' . $e->getMessage());

            return false;
        }

        $this->reservations->enregistrer($paiement, null);

        return true;
    }

    private function rembourserPaiement(string $paymentIntent): RedirectResponse
    {
        try {
            $this->paiements->rembourser($paymentIntent);
        } catch (RuntimeException $e) {
            log_message('error', 'Remboursement impossible de ' . $paymentIntent . ' : ' . $e->getMessage());

            return $this->erreur(lang('Reservations.remboursementErreur'));
        }

        return $this->erreur(lang('Reservations.devenuIndisponible'));
    }

    private function erreur(string $message, ?RedirectResponse $redirection = null): RedirectResponse
    {
        return ($redirection ?? redirect()->to(Page::TRAJETS))->with(Notif::ERREUR, $message);
    }

    private function idUser(): int
    {
        return (int) session(CleSession::ID_USER);
    }
}
