<?php

namespace App\Models;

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
        'id_pref'
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [];
    protected array $castHandlers = [];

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

    public function ajouter(array $data)
    {
        return $this->insert($data);
    }
}