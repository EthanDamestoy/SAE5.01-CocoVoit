<?php

namespace App\Controllers;

use App\Models\UtilisateurModel;
use CodeIgniter\HTTP\RedirectResponse;

/**
 * Réinitialisation d'un mot de passe oublié par un lien envoyé par mail.
 */
class Oublie extends BaseController
{
    private const ENVOIS_PAR_HEURE = 5;

    public function index(): string
    {
        return view('authentication/oublie');
    }

    /**
     * La réponse est la même que le compte existe ou non, pour ne pas révéler les inscrits.
     */
    public function envoyer(): RedirectResponse
    {
        $adresse = strtolower(trim($this->champ('email_univ')));

        if (! service('throttler')->check('reinit_' . md5($adresse), self::ENVOIS_PAR_HEURE, HOUR)) {
            return redirect()->to('oublie')->with('message', 'Trop de demandes, réessaie plus tard.');
        }

        $utilisateur = (new UtilisateurModel())->where(['email_univ' => $adresse, 'est_verifie' => true])->first();

        if (is_array($utilisateur)) {
            $this->envoyerLien($utilisateur);
        }

        return redirect()->to('oublie')
            ->with('message', 'Si un compte existe avec cette adresse, un lien de réinitialisation vient d\'être envoyé.');
    }

    public function nouveau(string $token): RedirectResponse|string
    {
        if (! (new UtilisateurModel())->tokenReinitValide($token)) {
            return $this->lienInvalide();
        }

        return $this->formulaire($token);
    }

    public function reinitialiser(string $token): RedirectResponse|string
    {
        $donnees = [
            'mot_de_passe' => $this->champ('mot_de_passe'),
            'confirmation' => $this->champ('confirmation'),
        ];

        if (! $this->validateData($donnees, array_intersect_key(Inscription::REGLES, $donnees), Inscription::MESSAGES)) {
            return $this->formulaire($token, $this->validator?->getErrors() ?? []);
        }

        if (! (new UtilisateurModel())->reinitialiser($token, $donnees['mot_de_passe'])) {
            return $this->lienInvalide();
        }

        return redirect()->to('connexion')->with('message', 'Ton mot de passe est modifié, tu peux te connecter.');
    }

    /**
     * @param array<int|string, string> $erreurs
     */
    private function formulaire(string $token, array $erreurs = []): string
    {
        return view('authentication/nouveau_mdp', ['token' => $token, 'erreurs' => $erreurs]);
    }

    private function lienInvalide(): RedirectResponse
    {
        return redirect()->to('oublie')->with('message', 'Lien invalide ou expiré, refais une demande.');
    }

    /**
     * @param array<string, mixed> $utilisateur
     */
    private function envoyerLien(array $utilisateur): void
    {
        $token = (new UtilisateurModel())->creerTokenReinit((int) $utilisateur['id_user']);

        $email = service('email');
        $email->setTo($utilisateur['email_univ']);
        $email->setSubject('Réinitialise ton mot de passe CocoVoit');
        $email->setMessage(
            "Pour choisir un nouveau mot de passe CocoVoit, ouvre ce lien :\n\n"
            . site_url('oublie/' . $token) . "\n\n"
            . 'Il est valable ' . intdiv(UtilisateurModel::DUREE_REINIT, MINUTE) . " minutes.\n"
            . "Si tu n'as rien demandé, ignore ce message.\n",
        );

        if (! $email->send(false)) {
            log_message('error', 'Envoi du lien de réinitialisation impossible : ' . $email->printDebugger([]));
        }
    }
}
