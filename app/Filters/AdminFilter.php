<?php

namespace App\Filters;

use CodeIgniter\HTTP\ResponseInterface;

/**
 * Réserve une route aux administrateurs. Vérifie aussi la connexion : inutile d'ajouter « connecte ».
 */
class AdminFilter extends ConnecteFilter
{
    protected function autoriser(array $utilisateur): ?ResponseInterface
    {
        if ($utilisateur['est_admin']) {
            return null;
        }

        return service('response')->setStatusCode(403)->setBody('Accès réservé aux administrateurs.');
    }
}
