<?php

namespace App\Models;

use App\Constantes\StatutReservation;
use CodeIgniter\Database\BaseBuilder;
use CodeIgniter\Database\BaseConnection;
use CodeIgniter\Model;

/**
 * Messages des discussions : une discussion de groupe par trajet.
 */
class MessageModel extends Model
{
    public const LONGUEUR_MAX = 1000;

    /** Réservations qui donnent accès à la discussion du trajet. */
    private const STATUTS_ADMIS = [StatutReservation::EN_ATTENTE, StatutReservation::ACCEPTEE];

    protected $table         = 'message';
    protected $primaryKey    = 'id_message';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'contenu',
        'date_envoi',
        'id_expediteur',
        'id_trajet',
    ];

    /** @var array<string, string> */
    protected array $casts = [
        'id_message'    => 'int',
        'id_expediteur' => 'int',
        'id_trajet'     => 'int',
        'est_censure'   => 'boolean',
        'est_anonyme'   => 'boolean',
    ];

    /**
     * Discussions de l'utilisateur, la plus récemment active en premier.
     *
     * @return list<array<string, mixed>>
     */
    public function discussions(int $idUser): array
    {
        return $this->trajetsAccessibles($idUser)
            ->select('m.contenu AS dernier_contenu, m.date_envoi AS dernier_envoi, m.est_censure AS dernier_censure')
            ->join('message m', 'm.id_message = (SELECT MAX(id_message) FROM message WHERE id_trajet = t.id_trajet)', 'left', false)
            ->orderBy('m.date_envoi DESC NULLS LAST, t.date_heure_depart_estime DESC', '', false)
            ->get()
            ->getResultArray();
    }

    /**
     * Trajet de la discussion ; null s'il n'existe pas ou si l'utilisateur n'y participe pas.
     *
     * @return array<string, mixed>|null
     */
    public function discussion(int $idTrajet, int $idUser): ?array
    {
        return $this->trajetsAccessibles($idUser)
            ->where('t.id_trajet', $idTrajet)
            ->get()
            ->getRowArray();
    }

    /**
     * Messages du trajet dans l'ordre d'envoi, à partir du message suivant $apres.
     *
     * @return list<array<string, mixed>>
     */
    public function duTrajet(int $idTrajet, int $apres = 0): array
    {
        return $this->select('message.*, u.nom, u.prenom, u.photo, u.est_anonyme')
            ->join('utilisateur u', 'u.id_user = message.id_expediteur')
            ->where('message.id_trajet', $idTrajet)
            ->where('message.id_message >', $apres)
            ->orderBy('message.id_message')
            ->findAll();
    }

    /**
     * Trajets que l'utilisateur conduit ou pour lesquels il a une réservation active.
     *
     * @return BaseBuilder<BaseConnection<mixed, mixed>>
     */
    private function trajetsAccessibles(int $idUser): BaseBuilder
    {
        return $this->db->table('trajet t')
            ->select('t.id_trajet, t.lieu_depart, t.lieu_arrivee, t.date_heure_depart_estime, t.id_conducteur')
            ->groupStart()
                ->where('t.id_conducteur', $idUser)
                ->orWhereIn('t.id_trajet', static fn(BaseBuilder $reservations) => $reservations
                    ->select('id_trajet')
                    ->from('reservation')
                    ->where('id_passager', $idUser)
                    ->whereIn('statut_reservation', self::STATUTS_ADMIS))
            ->groupEnd();
    }
}
