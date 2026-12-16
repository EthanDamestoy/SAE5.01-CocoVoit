<?php

namespace App\Models;

use CodeIgniter\Model;

class UtilisateurModel extends Model
{
    protected $table      = 'utilisateur';
    protected $primaryKey = 'id_user';
    protected $returnType = 'array';

    /**
     * est_admin, est_bloque, est_verifie, est_pilote_campus et date_acceptation_cgu sont volontairement absents :
     * un formulaire ne doit pas pouvoir les modifier. Pour les changer côté serveur :
     * $model->builder()->where('id_user', $id)->update(['est_verifie' => true]);
     */
    protected $allowedFields = [
        'nom',
        'prenom',
        'email_univ',
        'email_facultatif',
        'sexe',
        'mot_de_passe',
        'photo',
        'est_anonyme',
        'id_pref',
    ];

    /** @var array<string, string> */
    protected array $casts = [
        'id_user'           => 'int',
        'id_pref'           => 'int',
        'est_anonyme'       => 'boolean',
        'est_verifie'       => 'boolean',
        'est_pilote_campus' => 'boolean',
        'est_admin'         => 'boolean',
        'est_bloque'        => 'boolean',
    ];
}
