<?php

namespace App\Controllers;

use App\Constantes\CleSession;
use App\Constantes\Notif;
use App\Constantes\Page;
use App\Models\UtilisateurModel;
use CodeIgniter\HTTP\RedirectResponse;

class Connexion extends BaseController
{
    public function index(): string
    {
        return view('authentication/login');
    }

    public function connecter(): RedirectResponse
    {
        $adresse    = strtolower(trim($this->champ('email_univ')));
        $motDePasse = $this->champ('mot_de_passe');

        $utilisateur = (new UtilisateurModel())->where('email_univ', $adresse)->first();

        if (! is_array($utilisateur) || ! password_verify($motDePasse, $utilisateur['mot_de_passe'])) {
            return $this->refuser(lang('Connexion.identifiantsIncorrects'));
        }

        return $this->ouvrirSession($utilisateur);
    }

    public function deconnecter(): RedirectResponse
    {
        session()->remove([CleSession::ID_USER, CleSession::ID_CODE, CleSession::UTILISATEUR]);
        session()->regenerate(true);

        return redirect()->to(Page::CONNEXION)->with(Notif::SUCCES, lang('Connexion.deconnecte'));
    }

    /**
     * Le mot de passe est déjà vérifié : on peut donc préciser pourquoi le compte est refusé.
     *
     * @param array<string, mixed> $utilisateur
     */
    private function ouvrirSession(array $utilisateur): RedirectResponse
    {
        if ($utilisateur['est_bloque']) {
            return $this->refuser(lang('Connexion.compteBloque'));
        }

        if (! $utilisateur['est_verifie']) {
            return $this->refuser(lang('Connexion.adresseNonVerifiee'));
        }

        session()->regenerate(true); // évite la fixation de session
        session()->set(CleSession::ID_USER, (int) $utilisateur['id_user']);

        return redirect()->to(Page::ACCUEIL);
    }

    private function refuser(string $message): RedirectResponse
    {
        return redirect()->to(Page::CONNEXION)->with(Notif::ERREUR, $message);
    }
}
