<?php

declare(strict_types=1);

namespace App\Services;

use CodeIgniter\Database\BaseConnection;

final class ProfilService
{
    /** @var BaseConnection<mixed, mixed> */
    private readonly BaseConnection $db;

    /**
     * @param BaseConnection<mixed, mixed>|null $db
     */
    public function __construct(?BaseConnection $db = null)
    {
        $this->db = $db ?? db_connect();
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

        $vehicules = $this->db->table('vehicule')
            ->where('id_user', $idUser)
            ->orderBy('id_vehicule', 'ASC')
            ->get()
            ->getResultArray();

        return [
            'utilisateur' => $utilisateur,
            'preferences' => [
                'prise_elec'      => (bool) $utilisateur['prise_elec'],
                'pmr'             => (bool) $utilisateur['pmr'],
                'fumeur'          => (bool) $utilisateur['fumeur'],
                'animaux'         => (bool) $utilisateur['animaux'],
                'trajet_regulier' => (bool) $utilisateur['trajet_regulier'],
                'place_arr'       => (bool) $utilisateur['place_arr'],
                'femme_only'      => (bool) $utilisateur['femme_only'],
                'velo'            => (bool) $utilisateur['velo'],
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
            'photo'            => $this->nullableText($data['photo'] ?? null),
            'est_anonyme'      => isset($data['est_anonyme']) ? 1 : 0,
        ];

        $preferences = [
            'prise_elec'      => isset($data['prise_elec']) ? 1 : 0,
            'pmr'             => isset($data['pmr']) ? 1 : 0,
            'fumeur'          => isset($data['fumeur']) ? 1 : 0,
            'animaux'         => isset($data['animaux']) ? 1 : 0,
            'trajet_regulier' => isset($data['trajet_regulier']) ? 1 : 0,
            'place_arr'       => isset($data['place_arr']) ? 1 : 0,
            'femme_only'      => isset($data['femme_only']) ? 1 : 0,
            'velo'            => isset($data['velo']) ? 1 : 0,
        ];

        $row = $this->db->table('utilisateur')
            ->select('id_pref')
            ->where('id_user', $idUser)
            ->get()
            ->getRowArray();

        if (! $row) {
            return false;
        }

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

    private function nullableText(mixed $value): ?string
    {
        $text = trim((string) $value);

        return $text === '' ? null : $text;
    }
}
