<?php

namespace App\Constantes;

/**
 * Règles communes aux formulaires de compte.
 */
final class Compte
{
    public const NOM_MAX   = 50;
    public const EMAIL_MAX = 100;

    public const DOMAINE_EMAIL = '@etu.univ-lehavre.fr';

    public const MOT_DE_PASSE_MIN = 8;

    public const MOT_DE_PASSE_MAX = 72;

    public const REGLES_MOT_DE_PASSE = 'required|min_length[' . self::MOT_DE_PASSE_MIN . ']|max_length[' . self::MOT_DE_PASSE_MAX . ']'
        . '|regex_match[/\A(?=.*\p{Ll})(?=.*\p{Lu})(?=.*\d)/su]';

    public const ENVOIS_PAR_HEURE = 5;
}
