<?php

namespace App\Models;

use App\Constantes\StatutReservation;
use App\Constantes\StatutTrajet;
use CodeIgniter\Database\BaseBuilder;
use CodeIgniter\Database\BaseConnection;
use CodeIgniter\I18n\Time;
use CodeIgniter\Model;

class TrajetModel extends Model
{
    public const LIEU_MAX = 150;

    /** Nombre de dates au plus pour un trajet régulier. */
    public const DATES_MAX = 60;

    /** Prix conseillé par kilomètre (à vol d'oiseau), arrondi à 0,50 €. */
    public const PRIX_CONSEILLE_KM = 0.08;

    /** Réservations qui occupent des places du trajet. */
    private const STATUTS_OCCUPANT = [StatutReservation::EN_ATTENTE, StatutReservation::ACCEPTEE];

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

    /**
     * Trajets que l'utilisateur conduit ou a réservés (sa dernière réservation, quel que soit son état),
     * du plus ancien au plus récent.
     *
     * @return list<array<string, mixed>>
     */
    public function duUtilisateur(int $idUser): array
    {
        return $this->formater($this->trajetsDetailles()
            ->select('r.id_reservation AS id_ma_reservation, r.statut_reservation AS ma_reservation, r.nb_places_reservees AS mes_places')
            ->join(
                'reservation r',
                'r.id_reservation = (SELECT MAX(id_reservation) FROM reservation'
                    . ' WHERE id_trajet = t.id_trajet AND id_passager = ' . $idUser . ')',
                'left',
                false
            )
            ->groupStart()
                ->where('t.id_conducteur', $idUser)
                ->orWhere('r.id_reservation IS NOT NULL', null, false)
            ->groupEnd()
            ->orderBy('t.date_heure_depart_estime')
            ->get()
            ->getResultArray());
    }

    /**
     * Trajet à réserver, avec ses places restantes ; null s'il n'existe pas.
     *
     * @return array<string, mixed>|null
     */
    public function pourReservation(int $idTrajet): ?array
    {
        $ligne = $this->trajetsDetailles()->where('t.id_trajet', $idTrajet)->get()->getRowArray();

        return $ligne === null ? null : $this->formater([$ligne])[0];
    }

    /**
     * Le trajet a-t-il encore lieu pour l'utilisateur : à venir, et conduit par lui ou réservé sans refus ni annulation.
     *
     * @param array<string, mixed> $trajet ligne de duUtilisateur()
     */
    public static function estAVenir(array $trajet): bool
    {
        return $trajet['statut_trajet'] === StatutTrajet::A_VENIR
            && $trajet['date_heure_depart_estime'] > Time::now()->toDateTimeString()
            && ($trajet['ma_reservation'] === null || in_array($trajet['ma_reservation'], self::STATUTS_OCCUPANT, true));
    }

    /**
     * Trajet avec son conducteur, son véhicule, ses préférences et ses places restantes.
     *
     * @return BaseBuilder<BaseConnection<mixed, mixed>>
     */
    private function trajetsDetailles(): BaseBuilder
    {
        return $this->db->table('trajet t')
            ->select('t.id_trajet, t.lieu_depart, t.lieu_arrivee, t.date_heure_depart_estime, t.date_heure_arrivee_estime')
            ->select('t.prix_par_place, t.nb_places_proposees, t.statut_trajet, t.id_conducteur')
            ->select('u.prenom, u.nom, u.photo, v.marque, v.modele, v.couleur')
            ->select('p.' . implode(', p.', PreferenceModel::COLONNES))
            ->select('t.nb_places_proposees - ' . $this->placesPrises() . ' AS places_restantes', false)
            ->join('utilisateur u', 'u.id_user = t.id_conducteur')
            ->join('vehicule v', 'v.id_vehicule = t.id_vehicule')
            ->join('preference p', 'p.id_pref = t.id_pref');
    }

    /** Sous-requête SQL : places réservées sur le trajet t. */
    private function placesPrises(): string
    {
        $statuts = implode(', ', array_map($this->db->escape(...), self::STATUTS_OCCUPANT));

        return '(SELECT COALESCE(SUM(nb_places_reservees), 0) FROM reservation'
            . ' WHERE id_trajet = t.id_trajet AND statut_reservation IN (' . $statuts . '))';
    }

    /**
     * Regroupe les préférences dans 'preferences' (PostgreSQL renvoie les booléens en 't' / 'f').
     *
     * @param list<array<string, mixed>> $lignes
     *
     * @return list<array<string, mixed>>
     */
    private function formater(array $lignes): array
    {
        return array_map(static function (array $ligne): array {
            $ligne['preferences'] = [];

            foreach (PreferenceModel::COLONNES as $champ) {
                $ligne['preferences'][$champ] = in_array($ligne[$champ], [true, 't', '1', 1], true);
                unset($ligne[$champ]);
            }
            $ligne['places_restantes'] = (int) $ligne['places_restantes'];
            $ligne['ma_reservation'] ??= null;

            return $ligne;
        }, $lignes);
    }
}
