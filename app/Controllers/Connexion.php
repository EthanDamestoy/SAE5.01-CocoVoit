<?php

namespace App\Controllers;

use App\Models\UtilisateurModel;
use CodeIgniter\HTTP\RedirectResponse;

class Connexion extends BaseController
{
    private const ESSAIS = 5;

    private const PERIODE = 15 * MINUTE;

    /** Hash d'une valeur aléatoire oubliée : ne correspond à aucun compte. */
    private const HASH_FACTICE = '$2y$12$hKwABpiJu7YOdv9dpTIXNOq2JWIo0kt26TC5/kXkNyUjUKWDF7aky';

    public function index(): string
    {
        return view('authentication/login');
    }

    public function connecter(): RedirectResponse
    {
        $adresse    = strtolower(trim($this->champ('email_univ')));
        $motDePasse = $this->champ('mot_de_passe');
        $compteur   = 'connexion_' . md5($adresse . '|' . $this->request->getIPAddress());

        if (! service('throttler')->check($compteur, self::ESSAIS, self::PERIODE)) {
            return $this->refuser('Trop de tentatives, réessaie dans quelques minutes.');
        }

        $utilisateur = (new UtilisateurModel())->where('email_univ', $adresse)->first();

        // Sans compte, on compare à un hash factice : le temps de réponse ne révèle pas si l'adresse existe
        $valide = password_verify($motDePasse, $utilisateur['mot_de_passe'] ?? self::HASH_FACTICE);

        if (! is_array($utilisateur) || ! $valide) {
            return $this->refuser('Adresse ou mot de passe incorrect.');
        }

        return $this->ouvrirSession($utilisateur, $compteur);
    }

    public function deconnecter(): RedirectResponse
    {
        session()->remove(['id_user', 'id_code']);
        session()->regenerate(true);

        return redirect()->to('connexion')->with('message', 'Tu es déconnecté.');
    }

    /**
     * Le mot de passe est déjà vérifié : on peut donc préciser pourquoi le compte est refusé.
     *
     * @param array<string, mixed> $utilisateur
     */
    private function ouvrirSession(array $utilisateur, string $compteur): RedirectResponse
    {
        if ($utilisateur['est_bloque']) {
            return $this->refuser('Ton compte est bloqué.');
        }

        if (! $utilisateur['est_verifie']) {
            return $this->refuser('Ton adresse n\'est pas vérifiée : refais l\'inscription pour recevoir un code.');
        }

        service('throttler')->remove($compteur);
        session()->regenerate(true); // évite la fixation de session
        session()->set('id_user', (int) $utilisateur['id_user']);

        return redirect()->to('/');
    }

    private function refuser(string $message): RedirectResponse
    {
        return redirect()->to('connexion')->with('message', $message);
    }

    private function champ(string $nom): string
    {
        $valeur = $this->request->getPost($nom);

        return is_string($valeur) ? $valeur : '';
    }
}
