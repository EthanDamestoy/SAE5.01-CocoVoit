<?php

namespace App\Controllers;

use App\Constantes\CleSession;
use App\Constantes\Notif;
use App\Constantes\Page;
use App\Services\CarteService;
use CodeIgniter\HTTP\RedirectResponse;
use Config\Services;
use RuntimeException;

/**
 * Carte bancaire du compte : ajout sur la page de Stripe, puis retour ici. Connexion vérifiée par le filtre.
 */
class CarteBancaire extends BaseController
{
    private readonly CarteService $cartes;

    public function __construct()
    {
        $this->cartes = Services::carteService();
    }

    public function ajouter(): RedirectResponse
    {
        try {
            return redirect()->to($this->cartes->urlAjout($this->idUser()));
        } catch (RuntimeException $e) {
            return $this->erreur($e, 'Profil.carteIndisponible');
        }
    }

    /** Retour de Stripe une fois la carte saisie. */
    public function enregistrer(): RedirectResponse
    {
        try {
            $enregistree = $this->cartes->enregistrer($this->idUser(), (string) $this->request->getGet('session_id'));
        } catch (RuntimeException $e) {
            return $this->erreur($e, 'Profil.carteIndisponible');
        }

        return $enregistree
            ? redirect()->to(Page::COMPTE)->with(Notif::SUCCES, lang('Profil.carteEnregistree'))
            : redirect()->to(Page::COMPTE)->with(Notif::ERREUR, lang('Profil.carteNonEnregistree'));
    }

    public function supprimer(): RedirectResponse
    {
        try {
            $this->cartes->supprimer($this->idUser());
        } catch (RuntimeException $e) {
            return $this->erreur($e, 'Profil.carteIndisponible');
        }

        return redirect()->to(Page::COMPTE)->with(Notif::SUCCES, lang('Profil.carteSupprimee'));
    }

    private function erreur(RuntimeException $e, string $message): RedirectResponse
    {
        log_message('error', $e->getMessage());

        return redirect()->to(Page::COMPTE)->with(Notif::ERREUR, lang($message));
    }

    private function idUser(): int
    {
        return (int) session(CleSession::ID_USER);
    }
}
