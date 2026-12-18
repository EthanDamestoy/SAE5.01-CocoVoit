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
    public const CARTE            = 'profil/carte';
    public const TRAJETS          = 'trajets';
    public const TRAJET_NOUVEAU   = 'trajets/nouveau';
    public const PAIEMENT_REUSSI  = 'paiement/succes';
    public const PAIEMENT_ANNULE  = 'paiement/annule';

    /** À compléter avec l'id du trajet. */
    public const DISCUSSION = 'messages/trajet/';
}
