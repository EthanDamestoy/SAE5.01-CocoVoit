<?php

namespace App\Filters;

use App\Constantes\CleSession;
use App\Constantes\Notif;
use App\Constantes\Page;
use App\Models\UtilisateurModel;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Réserve une route aux utilisateurs connectés (id_user en session).
 */
class ConnecteFilter implements FilterInterface
{
    /**
     * @param list<string>|null $arguments
     */
    public function before(RequestInterface $request, $arguments = null): ?ResponseInterface
    {
        $idUser = session(CleSession::ID_USER);

        if ($idUser === null) {
            return redirect()->to(Page::CONNEXION)->with(Notif::INFO, lang('Connexion.requise'));
        }

        $utilisateur = model(UtilisateurModel::class)->find((int) $idUser);

        if (! is_array($utilisateur) || ! $this->compteActif($utilisateur)) {
            session()->remove([CleSession::ID_USER, CleSession::UTILISATEUR]);

            return redirect()->to(Page::CONNEXION)->with(Notif::ERREUR, lang('Connexion.compteInaccessible'));
        }

        session()->set(CleSession::UTILISATEUR, [
            'prenom' => (string) $utilisateur['prenom'],
            'nom'    => (string) $utilisateur['nom'],
            'photo'  => $utilisateur['photo'],
        ]);

        return $this->autoriser($utilisateur);
    }

    /**
     * @param list<string>|null $arguments
     */
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null): ?ResponseInterface
    {
        return null;
    }

    /**
     * Vérification supplémentaire sur l'utilisateur connecté ; null laisse passer.
     *
     * @param array<string, mixed> $utilisateur
     */
    protected function autoriser(array $utilisateur): ?ResponseInterface
    {
        return null;
    }

    /**
     * @param array<string, mixed> $utilisateur
     */
    private function compteActif(array $utilisateur): bool
    {
        return $utilisateur['est_verifie'] && ! $utilisateur['est_bloque'];
    }
}
