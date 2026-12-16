<?php

namespace App\Controllers;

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
            return $this->refuser('Adresse ou mot de passe incorrect.');
        }

        return $this->ouvrirSession($utilisateur);
    }

    public function deconnecter(): RedirectResponse
    {
        session()->remove(['id_user', 'id_code', 'utilisateur']);
        session()->regenerate(true);

        return redirect()->to('connexion')->with('message', 'Tu es déconnecté.');
    }

    /**
     * Le mot de passe est déjà vérifié : on peut donc préciser pourquoi le compte est refusé.
     *
     * @param array<string, mixed> $utilisateur
     */
    private function ouvrirSession(array $utilisateur): RedirectResponse
    {
        if ($utilisateur['est_bloque']) {
            return $this->refuser('Ton compte est bloqué.');
        }

        if (! $utilisateur['est_verifie']) {
            return $this->refuser('Ton adresse n\'est pas vérifiée : refais l\'inscription pour recevoir un code.');
        }

        session()->regenerate(true); // évite la fixation de session
        session()->set('id_user', (int) $utilisateur['id_user']);

        return redirect()->to('/');
    }

    private function refuser(string $message): RedirectResponse
    {
        return redirect()->to('connexion')->with('message', $message);
    }
}
