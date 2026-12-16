<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\VehiculeModel;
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
     *         velo: bool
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

        // PostgreSQL renvoie les booléens en 't' / 'f'
        $utilisateur['est_anonyme'] = $this->toBool($utilisateur['est_anonyme']);

        return [
            'utilisateur' => $utilisateur,
            'preferences' => [
                'prise_elec'      => $this->toBool($utilisateur['prise_elec']),
                'pmr'             => $this->toBool($utilisateur['pmr']),
                'fumeur'          => $this->toBool($utilisateur['fumeur']),
                'animaux'         => $this->toBool($utilisateur['animaux']),
                'trajet_regulier' => $this->toBool($utilisateur['trajet_regulier']),
                'place_arr'       => $this->toBool($utilisateur['place_arr']),
                // Seule une utilisatrice peut proposer un trajet « femmes uniquement »
                'femme_only'      => $utilisateur['sexe'] === 'F' && $this->toBool($utilisateur['femme_only']),
                'velo'            => $this->toBool($utilisateur['velo']),
            ],
            'vehicules'   => $vehicules,
        ];
    }

    /**
     * @param array<string, mixed> $data
     */
    public function update(int $idUser, array $data): bool
    {
        $utilisateur = [
            'nom'              => trim((string) ($data['nom'] ?? '')),
            'prenom'           => trim((string) ($data['prenom'] ?? '')),
            'email_facultatif' => $this->nullableText($data['email_facultatif'] ?? null),
            'est_anonyme'      => isset($data['est_anonyme']),
        ];

        // La photo n'est modifiée que si le contrôleur l'a fournie (nouvel upload ou retrait)
        if (array_key_exists('photo', $data)) {
            $utilisateur['photo'] = $this->nullableText($data['photo']);
        }

        $preferences = [
            'prise_elec'      => isset($data['prise_elec']),
            'pmr'             => isset($data['pmr']),
            'fumeur'          => isset($data['fumeur']),
            'animaux'         => isset($data['animaux']),
            'trajet_regulier' => isset($data['trajet_regulier']),
            'place_arr'       => isset($data['place_arr']),
            'velo'            => isset($data['velo']),
        ];

        $row = $this->db->table('utilisateur')
            ->select('id_pref, sexe')
            ->where('id_user', $idUser)
            ->get()
            ->getRowArray();

        if (! $row) {
            return false;
        }

        // Seule une utilisatrice peut proposer un trajet « femmes uniquement »
        $preferences['femme_only'] = $row['sexe'] === 'F' && isset($data['femme_only']);

        $this->db->transStart();
        $this->db->table('utilisateur')
            ->where('id_user', $idUser)
            ->update($utilisateur);
        $this->db->table('preference')
            ->where('id_pref', (int) $row['id_pref'])
            ->update($preferences);
        $this->db->transComplete();

        return $this->db->transStatus();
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
        return $this->vehiculeModel->insert([
            'marque'    => trim((string) ($data['marque'] ?? '')),
            'modele'    => trim((string) ($data['modele'] ?? '')),
            'couleur'   => trim((string) ($data['couleur'] ?? '')),
            'nb_places' => (int) ($data['nb_places'] ?? 0),
            'id_user'   => $idUser,
        ]) !== false;
    }

    /**
     * @param array<string, mixed> $data
     */
    public function modifierVehicule(int $idVehicule, int $idUser, array $data): bool
    {
        return $this->vehiculeModel
            ->where('id_vehicule', $idVehicule)
            ->where('id_user', $idUser)
            ->set([
                'marque'    => trim((string) ($data['marque'] ?? '')),
                'modele'    => trim((string) ($data['modele'] ?? '')),
                'couleur'   => trim((string) ($data['couleur'] ?? '')),
                'nb_places' => (int) ($data['nb_places'] ?? 0),
            ])
            ->update();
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
