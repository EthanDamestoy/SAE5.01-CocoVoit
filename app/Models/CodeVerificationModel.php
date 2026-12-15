<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Codes envoyés par mail pour vérifier l'adresse universitaire d'un utilisateur.
 */
class CodeVerificationModel extends Model
{
    /** Durée de validité d'un code, en secondes. */
    public const DUREE = 15 * MINUTE;

    public const ESSAIS_MAX = 5;

    protected $table         = 'code_verification';
    protected $primaryKey    = 'id_code';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'code_hash',
        'nb_essais',
        'date_expiration',
        'date_utilisation', 
        'id_user',
    ];

    /** @var array<string, string> */
    protected array $casts = [
        'id_code'   => 'int',
        'nb_essais' => 'int',
        'id_user'   => 'int',
    ];

    /**
     * Crée un code à 6 chiffres et supprime les précédents de l'utilisateur.
     *
     * @return array{id: int, code: string} le code en clair n'est disponible qu'ici
     */
    public function creer(int $idUser): array
    {
        $code = (string) random_int(100000, 999999);

        $this->where('id_user', $idUser)->delete();
        $id = $this->insert([
            'code_hash'       => password_hash($code, PASSWORD_DEFAULT),
            'date_expiration' => date('Y-m-d H:i:s', time() + self::DUREE),
            'id_user'         => $idUser,
        ]);

        return ['id' => (int) $id, 'code' => $code];
    }

    /**
     * Vérifie un code et le consomme s'il est bon.
     *
     * @return int|null l'id de l'utilisateur, ou null si le code est faux, expiré, déjà utilisé ou bloqué
     */
    public function verifier(int $idCode, string $code): ?int
    {
        $this->builder()
            ->set('nb_essais', 'nb_essais + 1', false)
            ->where('id_code', $idCode)
            ->where('nb_essais <', self::ESSAIS_MAX)
            ->where('date_utilisation', null)
            ->where('date_expiration >', date('Y-m-d H:i:s'))
            ->update();

        if ($this->db->affectedRows() !== 1) {
            return null;
        }

        $ligne = $this->find($idCode);

        if ($ligne === null || ! password_verify($code, $ligne['code_hash'])) {
            return null;
        }

        $this->update($idCode, ['date_utilisation' => date('Y-m-d H:i:s')]);

        return (int) $ligne['id_user'];
    }
}
