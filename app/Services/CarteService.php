<?php

namespace App\Services;

use CodeIgniter\Database\BaseBuilder;
use CodeIgniter\Database\BaseConnection;
use Config\Database;
use RuntimeException;

/**
 * Carte bancaire enregistrée par l'utilisateur pour payer ses réservations sans la ressaisir.
 *
 * @phpstan-type CarteEnregistree array{client: string, id: string, marque: string, fin: string, expiration: string}
 */
class CarteService
{
    private const COLONNES_CARTE = ['stripe_carte_id', 'carte_marque', 'carte_fin', 'carte_expiration'];

    public function __construct(private readonly PaiementService $paiements) {}

    /**
     * Carte enregistrée de l'utilisateur ; null s'il n'en a pas.
     *
     * @return CarteEnregistree|null
     */
    public function carte(int $idUser): ?array
    {
        $ligne = $this->utilisateur($idUser);

        if ($ligne === null || $ligne['stripe_carte_id'] === null) {
            return null;
        }

        return [
            'client'     => $ligne['stripe_client_id'],
            'id'         => $ligne['stripe_carte_id'],
            'marque'     => $ligne['carte_marque'],
            'fin'        => $ligne['carte_fin'],
            'expiration' => $ligne['carte_expiration'],
        ];
    }

    /** Adresse de la page Stripe où saisir la carte ; crée le client Stripe au premier ajout. */
    public function urlAjout(int $idUser): string
    {
        return $this->paiements->creerSessionCarte($this->client($idUser));
    }

    /** Enregistre la carte saisie dans la session Stripe ; false si la saisie n'a pas abouti. */
    public function enregistrer(int $idUser, string $idSession): bool
    {
        $client = $this->utilisateur($idUser)['stripe_client_id'] ?? null;
        $carte  = $client === null ? null : $this->paiements->carteDeSession($idSession, $client);

        if ($carte === null) {
            return false;
        }

        $ancienne = $this->carte($idUser);
        if ($ancienne !== null && $ancienne['id'] !== $carte['id']) {
            $this->paiements->supprimerCarte($ancienne['id']);
        }

        $this->table()->where('id_user', $idUser)->update([
            'stripe_carte_id'  => $carte['id'],
            'carte_marque'     => $carte['marque'],
            'carte_fin'        => $carte['fin'],
            'carte_expiration' => $carte['expiration'],
        ]);

        return true;
    }

    /** Retire la carte chez Stripe puis l'oublie. */
    public function supprimer(int $idUser): void
    {
        $carte = $this->carte($idUser);

        if ($carte !== null) {
            $this->paiements->supprimerCarte($carte['id']);
        }

        $this->table()->where('id_user', $idUser)->update(array_fill_keys(self::COLONNES_CARTE, null));
    }

    private function client(int $idUser): string
    {
        $ligne = $this->utilisateur($idUser) ?? throw new RuntimeException('Utilisateur ' . $idUser . ' introuvable');

        if ($ligne['stripe_client_id'] === null) {
            $ligne['stripe_client_id'] = $this->paiements->creerClient($idUser, $ligne['email_univ']);
            $this->table()->where('id_user', $idUser)->update(['stripe_client_id' => $ligne['stripe_client_id']]);
        }

        return $ligne['stripe_client_id'];
    }

    /** @return array<string, mixed>|null */
    private function utilisateur(int $idUser): ?array
    {
        return $this->table()
            ->select('email_univ, stripe_client_id, ' . implode(', ', self::COLONNES_CARTE))
            ->where('id_user', $idUser)
            ->get()
            ->getRowArray();
    }

    /** @return BaseBuilder<BaseConnection<mixed, mixed>> */
    private function table(): BaseBuilder
    {
        return Database::connect()->table('utilisateur');
    }
}
