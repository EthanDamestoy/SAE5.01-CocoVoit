<?php

namespace App\Constantes;

/**
 * Adresses des pages vers lesquelles on redirige : redirect()->to(Page::CONNEXION)
 */
final class Page
{
    /** Page d'arrivée après la connexion. */
    public const ACCUEIL          = 'trajets';
    public const CONNEXION        = 'connexion';
    public const OUBLIE           = 'oublie';
    public const INSCRIPTION      = 'inscription';
    public const INSCRIPTION_CODE = 'inscription/code';
    public const PROFIL           = 'profil';
    public const COMPTE           = 'profil#compte';
    public const TRAJETS          = 'trajets';
    public const TRAJET_NOUVEAU   = 'trajets/nouveau';

    /** À compléter avec l'id du trajet. */
    public const DISCUSSION = 'messages/trajet/';
}
