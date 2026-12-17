<?php

namespace App\Constantes;

/**
 * Notifications affichées par layouts/partials/_notifications :
 * redirect()->to(Page::PROFIL)->with(Notif::SUCCES, lang('Profil.photoModifiee'))
 */
final class Notif
{
    public const SUCCES = 'success';
    public const INFO   = 'info';
    public const ERREUR = 'error';

    /** Liste d'erreurs de validation. */
    public const ERREURS = 'errors';

    /** Id de la modal à rouvrir après une erreur de formulaire. */
    public const MODAL = 'modal';

    /** Type de notification => couleur Bootstrap */
    public const COULEURS = [
        self::SUCCES => 'success',
        self::INFO   => 'primary',
        self::ERREUR => 'danger',
    ];
}
