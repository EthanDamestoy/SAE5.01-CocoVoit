<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Préférences de covoiturage, liées à un utilisateur ou à un trajet.
 */
class PreferenceModel extends Model
{
    /** Colonnes de préférence (booléens). */
    public const COLONNES = [
        'prise_elec', 'pmr', 'fumeur', 'animaux', 'trajet_regulier', 'place_arr', 'femme_only', 'velo', 'bagage',
    ];

    protected $table         = 'preference';
    protected $primaryKey    = 'id_pref';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'prise_elec',
        'pmr',
        'fumeur',
        'animaux',
        'trajet_regulier',
        'place_arr',
        'femme_only',
        'velo',
        'bagage',
    ];

    /** @var array<string, string> */
    protected array $casts = [
        'id_pref'         => 'int',
        'prise_elec'      => 'boolean',
        'pmr'             => 'boolean',
        'fumeur'          => 'boolean',
        'animaux'         => 'boolean',
        'trajet_regulier' => 'boolean',
        'place_arr'       => 'boolean',
        'femme_only'      => 'boolean',
        'velo'            => 'boolean',
        'bagage'          => 'boolean',
    ];
}
