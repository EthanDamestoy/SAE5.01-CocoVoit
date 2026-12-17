<?php

namespace App\Models;

use CodeIgniter\Model;

class VehiculeModel extends Model
{
    public const NOM_MAX     = 50;
    public const COULEUR_MAX = 30;
    public const PLACES_MAX  = 8;

    /** Choix du formulaire qui laisse saisir une autre couleur. */
    public const COULEUR_AUTRE = 'Autre';

    public const MOTEUR_DEFAUT = 'thermique';

    /** Couleurs proposées dans le formulaire : nom => code CSS */
    public const COULEURS = [
        'Blanc' => '#ffffff',
        'Noir'  => '#212529',
        'Gris'  => '#adb5bd',
        'Bleu'  => '#0d6efd',
        'Rouge' => '#dc3545',
        'Vert'  => '#198754',
    ];

    /** Types de moteur : valeur en base => [libellé, icône] */
    public const MOTEURS = [
        'electrique' => ['Électrique', 'bi-lightning-charge'],
        'thermique'  => ['Thermique', 'bi-fuel-pump'],
        'hybride'    => ['Hybride', 'bi-recycle'],
    ];

    protected $table            = 'vehicule';
    protected $primaryKey       = 'id_vehicule';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['marque', 'modele', 'couleur', 'nb_places', 'moteur', 'id_user'];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [];

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = [];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];
}
