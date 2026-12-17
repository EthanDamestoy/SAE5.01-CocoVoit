<?php

namespace App\Constantes;

/**
 * Clés des valeurs gardées en session.
 */
final class CleSession
{
    /** Id de l'utilisateur connecté. */
    public const ID_USER = 'id_user';

    /** Prénom, nom et photo de l'utilisateur connecté, pour le layout. */
    public const UTILISATEUR = 'utilisateur';

    /** Id du code de vérification en attente pendant l'inscription. */
    public const ID_CODE = 'id_code';
}
