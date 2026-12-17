<?php

namespace App\Models;

use CodeIgniter\Entity\Cast\CastInterface;
use CodeIgniter\Model;

class TrajetModel extends Model
{
    protected $table            = 'trajet';
    protected $primaryKey       = 'id_trajet';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'lieu_depart',
        'lieu_arrivee',
        'lat_depart',
        'long_depart',
        'lat_arrivee',
        'long_arrivee',
        'date_heure_depart_estime',
        'date_heure_arrivee_estime',
        'prix_par_place',
        'nb_places_proposees',
        'statut_trajet',
        'id_conducteur',
        'id_vehicule',
        'id_pref',
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [
        'lat_depart'                  => 'float',
        'long_depart'                 => 'float',
        'lat_arrivee'                 => 'float',
        'long_arrivee'                => 'float',
        'date_heure_depart_estime'    => 'datetime',
        'date_heure_arrivee_estime'   => 'datetime',
        'prix_par_place'              => 'float',
        'nb_places_proposees'         => 'integer',
    ];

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

    /** @param array<string, mixed> $data */
    public function ajouter(array $data): int|string|bool
    {
        return $this->insert($data);
    }
}
