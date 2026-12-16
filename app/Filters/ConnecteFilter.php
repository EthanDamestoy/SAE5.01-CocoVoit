<?php

namespace App\Filters;

use App\Models\UtilisateurModel;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Réserve une route aux utilisateurs connectés (id_user en session) qui ont accepté les CGU.
 * « connecte:sans-cgu » n'exige pas l'acceptation : seulement pour la page d'acceptation et la déconnexion.
 */
class ConnecteFilter implements FilterInterface
{
    /**
     * @param list<string>|null $arguments
     */
    public function before(RequestInterface $request, $arguments = null): ?ResponseInterface
    {
        $idUser = session('id_user');

        if ($idUser === null) {
            return redirect()->to('connexion')->with('message', 'Connecte-toi pour accéder à cette page.');
        }

        $utilisateur = model(UtilisateurModel::class)->find((int) $idUser);

        if (! is_array($utilisateur) || ! $this->compteActif($utilisateur)) {
            session()->remove(['id_user', 'utilisateur']);

            return redirect()->to('connexion')->with('message', 'Ton compte n\'est pas accessible.');
        }

        session()->set('utilisateur', [
            'prenom' => (string) ($utilisateur['prenom'] ?? ''),
            'nom'    => (string) ($utilisateur['nom'] ?? ''),
            'photo'  => $utilisateur['photo'] ?? null,
        ]);

        if (! in_array('sans-cgu', $arguments ?? [], true) && ! $this->cguAcceptees($utilisateur)) {
            return redirect()->to('acceptation');
        }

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
    private function cguAcceptees(array $utilisateur): bool
    {
        return $utilisateur['date_acceptation_cgu'] !== null;
    }

    /**
     * @param array<string, mixed> $utilisateur
     */
    private function compteActif(array $utilisateur): bool
    {
        return $utilisateur['est_verifie'] && ! $utilisateur['est_bloque'];
    }
}
