<?php

namespace App\Filters;

use App\Constantes\CleSession;
use App\Constantes\Page;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Réserve une route aux visiteurs non connectés.
 */
class InviteFilter implements FilterInterface
{
    /**
     * @param list<string>|null $arguments
     */
    public function before(RequestInterface $request, $arguments = null): ?ResponseInterface
    {
        return session(CleSession::ID_USER) === null ? null : redirect()->to(Page::ACCUEIL);
    }

    /**
     * @param list<string>|null $arguments
     */
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null): ?ResponseInterface
    {
        return null;
    }
}
