<?php

namespace App\Models;

use CodeIgniter\Database\BaseBuilder;
use CodeIgniter\Database\BaseConnection;
use CodeIgniter\Model;

class UtilisateurModel extends Model
{
    public const DUREE_REINIT = 15 * MINUTE;

    protected $table      = 'utilisateur';
    protected $primaryKey = 'id_user';
    protected $returnType = 'array';

    protected $allowedFields = [
        'nom',
        'prenom',
        'email_univ',
        'email_facultatif',
        'sexe',
        'mot_de_passe',
        'photo',
        'id_pref',
        'token_reinit',
        'expiration_token',
        'date_acceptation_cgu',
    ];

    /** @var array<string, string> */
    protected array $casts = [
        'id_user'           => 'int',
        'id_pref'           => 'int',
        'est_verifie'       => 'boolean',
        'est_pilote_campus' => 'boolean',
        'est_admin'         => 'boolean',
        'est_bloque'        => 'boolean',
    ];

    /**
     * Prénom et initiale du nom ; un compte supprimé n'a plus de nom.
     *
     * @param array<string, mixed> $personne
     */
    public static function nomCourt(array $personne): string
    {
        $prenom = (string) ($personne['prenom'] ?? '');
        $nom    = (string) ($personne['nom'] ?? '');

        return $nom === '' ? $prenom : $prenom . ' ' . mb_substr($nom, 0, 1) . '.';
    }

    /**
     * Crée un lien de réinitialisation : seul le hash du token est enregistré.
     */
    public function creerTokenReinit(int $idUser): string
    {
        $token = bin2hex(random_bytes(32));

        $this->update($idUser, [
            'token_reinit'     => hash('sha256', $token),
            'expiration_token' => date('Y-m-d H:i:s', time() + self::DUREE_REINIT),
        ]);

        return $token;
    }

    public function tokenReinitValide(string $token): bool
    {
        return $this->avecToken($token)->countAllResults() === 1;
    }

    /**
     * Change le mot de passe et consomme le token.
     */
    public function reinitialiser(string $token, string $motDePasse): bool
    {
        $this->avecToken($token)->update([
            'mot_de_passe'     => password_hash($motDePasse, PASSWORD_DEFAULT),
            'token_reinit'     => null,
            'expiration_token' => null,
        ]);

        return $this->db->affectedRows() === 1;
    }

    /**
     * @return BaseBuilder<BaseConnection<mixed, mixed>>
     */
    private function avecToken(string $token): BaseBuilder
    {
        return $this->builder()
            ->where('token_reinit', hash('sha256', $token))
            ->where('expiration_token >', date('Y-m-d H:i:s'));
    }
}
