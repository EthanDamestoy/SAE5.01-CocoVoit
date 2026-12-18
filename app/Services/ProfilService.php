<?php

declare(strict_types=1);

namespace App\Services;

use App\Constantes\StatutReservation;
use App\Constantes\StatutTrajet;
use App\Models\VehiculeModel;
use CodeIgniter\Database\BaseBuilder;
use CodeIgniter\Database\BaseConnection;

final class ProfilService
{
    /** @var BaseConnection<mixed, mixed> */
    private readonly BaseConnection $db;

    private readonly VehiculeModel $vehiculeModel;

    /**
     * @param BaseConnection<mixed, mixed>|null $db
     */
    public function __construct(?BaseConnection $db = null)
    {
        $this->db = $db ?? db_connect();
        $this->vehiculeModel = new VehiculeModel($this->db);
    }

    /**
     * @return array{
     *     utilisateur: array<string, mixed>,
     *     preferences: array{
     *         prise_elec: bool,
     *         pmr: bool,
     *         fumeur: bool,
     *         animaux: bool,
     *         trajet_regulier: bool,
     *         place_arr: bool,
     *         femme_only: bool,
     *         velo: bool,
     *         bagage: bool
     *     },
     *     vehicules: array<int, array<string, mixed>>
     * }|null
     */
    public function findById(int $idUser): ?array
    {
        $utilisateur = $this->db->table('utilisateur')
            ->select('utilisateur.*, preference.*')
            ->join('preference', 'preference.id_pref = utilisateur.id_pref')
            ->where('utilisateur.id_user', $idUser)
            ->get()
            ->getRowArray();

        if (! $utilisateur) {
            return null;
        }

        $vehicules = $this->findVehicules($idUser);

        return [
            'utilisateur' => $utilisateur,
            'preferences' => [
                'prise_elec'      => $this->toBool($utilisateur['prise_elec']),
                'pmr'             => $this->toBool($utilisateur['pmr']),
                'fumeur'          => $this->toBool($utilisateur['fumeur']),
                'animaux'         => $this->toBool($utilisateur['animaux']),
                'trajet_regulier' => $this->toBool($utilisateur['trajet_regulier']),
                'place_arr'       => $this->toBool($utilisateur['place_arr']),
                'femme_only'      => $utilisateur['sexe'] === 'F' && $this->toBool($utilisateur['femme_only']),
                'velo'            => $this->toBool($utilisateur['velo']),
                'bagage'          => $this->toBool($utilisateur['bagage']),
            ],
            'vehicules'   => $vehicules,
        ];
    }

    /**
     * Photo en data URI, ou null pour la retirer.
     */
    public function setPhoto(int $idUser, ?string $photo): bool
    {
        return $this->db->table('utilisateur')
            ->where('id_user', $idUser)
            ->update(['photo' => $photo]);
    }

    /**
     * @param array<string, mixed> $data
     */
    public function updatePreferences(int $idUser, array $data): bool
    {
        $row = $this->db->table('utilisateur')
            ->select('id_pref, sexe')
            ->where('id_user', $idUser)
            ->get()
            ->getRowArray();

        if (! $row) {
            return false;
        }

        return $this->db->table('preference')
            ->where('id_pref', (int) $row['id_pref'])
            ->update([
                'prise_elec'      => isset($data['prise_elec']),
                'pmr'             => isset($data['pmr']),
                'fumeur'          => isset($data['fumeur']),
                'animaux'         => isset($data['animaux']),
                'trajet_regulier' => isset($data['trajet_regulier']),
                'place_arr'       => isset($data['place_arr']),
                'velo'            => isset($data['velo']),
                'bagage'          => isset($data['bagage']),
                'femme_only'      => $row['sexe'] === 'F' && isset($data['femme_only']),
            ]);
    }

    public function setEmailFacultatif(int $idUser, string $email): bool
    {
        return $this->db->table('utilisateur')
            ->where('id_user', $idUser)
            ->update(['email_facultatif' => $this->nullableText($email)]);
    }

    /**
     * Change le mot de passe si l'actuel est correct.
     */
    public function changerMotDePasse(int $idUser, string $actuel, string $nouveau): bool
    {
        $row = $this->db->table('utilisateur')
            ->select('mot_de_passe')
            ->where('id_user', $idUser)
            ->get()
            ->getRowArray();

        if (! $row || ! password_verify($actuel, $row['mot_de_passe'])) {
            return false;
        }

        return $this->db->table('utilisateur')
            ->where('id_user', $idUser)
            ->update(['mot_de_passe' => password_hash($nouveau, PASSWORD_DEFAULT)]);
    }

    /**
     * Supprime le compte si le mot de passe est correct.
     *
     * Les trajets, messages et avis concernent aussi d'autres utilisateurs : la ligne est donc gardée,
     * vidée de ses données personnelles, sous le nom « Compte supprimé ». L'adresse redevient libre.
     */
    public function supprimerCompte(int $idUser, string $motDePasse): bool
    {
        $utilisateur = $this->db->table('utilisateur')
            ->select('mot_de_passe, id_pref')
            ->where('id_user', $idUser)
            ->get()
            ->getRowArray();

        if (! $utilisateur || ! password_verify($motDePasse, $utilisateur['mot_de_passe'])) {
            return false;
        }

        $this->db->transStart();

        $this->annulerTrajetsFuturs($idUser);

        $this->db->table('vehicule')
            ->where('id_user', $idUser)
            ->whereNotIn('id_vehicule', static fn(BaseBuilder $trajets) => $trajets->select('id_vehicule')->from('trajet'))
            ->delete();

        $this->db->table('code_verification')->where('id_user', $idUser)->delete();
        $this->updatePreferences($idUser, []);

        $this->db->table('utilisateur')->where('id_user', $idUser)->update([
            'nom'              => '',
            'prenom'           => 'Compte supprimé',
            'email_univ'       => 'supprime-' . $idUser,
            'email_facultatif' => null,
            'sexe'             => 'N', // valeur neutre, jamais proposée à l'inscription
            'mot_de_passe'     => '',
            'photo'            => null,
            'est_verifie'      => false, // refusé par ConnecteFilter et à la connexion
            'est_admin'        => false,
            'token_reinit'     => null,
            'expiration_token' => null,
            'stripe_client_id' => null,
            'stripe_carte_id'  => null,
            'carte_marque'     => null,
            'carte_fin'        => null,
            'carte_expiration' => null,
        ]);

        $this->db->transComplete();

        return $this->db->transStatus();
    }

    /**
     * Annule les trajets à venir qu'il conduit, avec leurs réservations, et ses propres réservations à venir.
     */
    private function annulerTrajetsFuturs(int $idUser): void
    {
        $futurs = static fn(BaseBuilder $trajets) => $trajets
            ->select('id_trajet')
            ->from('trajet')
            ->where('date_heure_depart_estime >', date('Y-m-d H:i:s'))
            ->where('statut_trajet !=', StatutTrajet::TERMINE);

        $this->db->table('reservation')
            ->whereIn('statut_reservation', [StatutReservation::EN_ATTENTE, StatutReservation::ACCEPTEE])
            ->groupStart()
                ->where('id_passager', $idUser)
                ->orWhereIn('id_trajet', static fn(BaseBuilder $trajets) => $trajets->select('id_trajet')->from('trajet')->where('id_conducteur', $idUser))
            ->groupEnd()
            ->whereIn('id_trajet', $futurs)
            ->update(['statut_reservation' => StatutReservation::ANNULEE]);

        $this->db->table('trajet')
            ->where('id_conducteur', $idUser)
            ->whereIn('id_trajet', $futurs)
            ->update(['statut_trajet' => StatutTrajet::ANNULE]);
    }

    /**
     * Avis reçus, du plus récent au plus ancien, avec le nom de l'auteur.
     *
     * @return list<array<string, mixed>>
     */
    public function findAvisRecus(int $idUser): array
    {
        return $this->db->table('avis')
            ->select('avis.note, avis.commentaire, avis.date_avis, utilisateur.prenom, utilisateur.nom')
            ->join('utilisateur', 'utilisateur.id_user = avis.id_auteur')
            ->where('avis.id_destinataire', $idUser)
            ->orderBy('avis.date_avis', 'DESC')
            ->get()
            ->getResultArray();
    }

    /**
     * @return array{note_moyenne: float|null, trajets_conducteur: int, trajets_passager: int}
     */
    public function statistiques(int $idUser): array
    {
        $note = $this->db->table('avis')
            ->selectAvg('note', 'moyenne')
            ->where('id_destinataire', $idUser)
            ->get()
            ->getRowArray();

        return [
            'note_moyenne'       => isset($note['moyenne']) ? round((float) $note['moyenne'], 1) : null,
            'trajets_conducteur' => $this->db->table('trajet')
                ->where('id_conducteur', $idUser)
                ->where('statut_trajet', StatutTrajet::TERMINE)
                ->countAllResults(),
            'trajets_passager'   => $this->db->table('reservation')
                ->join('trajet', 'trajet.id_trajet = reservation.id_trajet')
                ->where('reservation.id_passager', $idUser)
                ->where('reservation.statut_reservation', StatutReservation::ACCEPTEE)
                ->where('trajet.statut_trajet', StatutTrajet::TERMINE)
                ->countAllResults(),
        ];
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function findVehicules(int $idUser): array
    {
        return $this->vehiculeModel
            ->where('id_user', $idUser)
            ->orderBy('id_vehicule', 'ASC')
            ->findAll();
    }

    /**
     * @param array<string, mixed> $data
     */
    public function ajouterVehicule(int $idUser, array $data): bool
    {
        return $this->vehiculeModel->insert($this->donneesVehicule($data) + ['id_user' => $idUser]) !== false;
    }

    /**
     * @param array<string, mixed> $data
     */
    public function modifierVehicule(int $idVehicule, int $idUser, array $data): bool
    {
        return $this->vehiculeModel
            ->where('id_vehicule', $idVehicule)
            ->where('id_user', $idUser)
            ->set($this->donneesVehicule($data))
            ->update();
    }

    /**
     * @param array<string, mixed> $data
     *
     * @return array{marque: string, modele: string, couleur: string, nb_places: int, moteur: string}
     */
    private function donneesVehicule(array $data): array
    {
        return [
            'marque'    => trim((string) ($data['marque'] ?? '')),
            'modele'    => trim((string) ($data['modele'] ?? '')),
            'couleur'   => trim((string) ($data['couleur'] ?? '')),
            'nb_places' => (int) ($data['nb_places'] ?? 0),
            'moteur'    => (string) ($data['moteur'] ?? VehiculeModel::MOTEUR_DEFAUT),
        ];
    }

    public function vehiculeAppartientA(int $idVehicule, int $idUser): bool
    {
        return $this->vehiculeModel
            ->where('id_vehicule', $idVehicule)
            ->where('id_user', $idUser)
            ->countAllResults() > 0;
    }

    public function vehiculeUtiliseDansTrajet(int $idVehicule): bool
    {
        return $this->db->table('trajet')
            ->where('id_vehicule', $idVehicule)
            ->countAllResults() > 0;
    }

    public function supprimerVehicule(int $idVehicule, int $idUser): bool
    {
        $this->vehiculeModel
            ->where('id_vehicule', $idVehicule)
            ->where('id_user', $idUser)
            ->delete();

        return $this->db->affectedRows() > 0;
    }

    private function toBool(mixed $valeur): bool
    {
        return $valeur === true || $valeur === 't' || $valeur === '1' || $valeur === 1;
    }

    private function nullableText(mixed $value): ?string
    {
        $text = trim((string) $value);

        return $text === '' ? null : $text;
    }
}
