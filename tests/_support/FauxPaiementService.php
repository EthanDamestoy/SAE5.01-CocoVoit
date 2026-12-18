<?php

namespace Tests\Support;

use App\Services\PaiementService;
use Config\Stripe;
use RuntimeException;

/**
 * Stripe simulé pour les tests : enregistre les appels au lieu de les envoyer.
 */
final class FauxPaiementService extends PaiementService
{
    public const URL_PAIEMENT = 'https://checkout.stripe.com/c/pay/cs_test_1';
    public const URL_CARTE    = 'https://checkout.stripe.com/c/setup/cs_test_carte';

    /** @var list<array{id_trajet: int, places: int}> */
    public array $sessions = [];

    /** @var array{id_trajet: int, id_passager: int, places: int, montant: float, payment_intent: string}|null réponse de sessionPayee() */
    public ?array $paiement = null;

    /** @var list<string> */
    public array $rembourses = [];

    /** @var list<array{client: string, carte: string, montant: float}> débits de cartes enregistrées */
    public array $debits = [];

    public bool $carteRefusee = false;

    /** @var list<string> clients pour lesquels une saisie de carte a été ouverte */
    public array $sessionsCarte = [];

    /** @var array{id: string, marque: string, fin: string, expiration: string}|null réponse de carteDeSession() */
    public ?array $carte = null;

    /** @var list<string> */
    public array $cartesSupprimees = [];

    public function __construct()
    {
        parent::__construct(new Stripe());
    }

    public function creerSession(array $trajet, int $places, int $idPassager): string
    {
        $this->sessions[] = ['id_trajet' => (int) $trajet['id_trajet'], 'places' => $places];

        return self::URL_PAIEMENT;
    }

    public function sessionPayee(string $idSession): ?array
    {
        return $this->paiement;
    }

    public function payerAvecCarte(array $trajet, int $places, int $idPassager, string $idClient, string $idCarte): array
    {
        if ($this->carteRefusee) {
            throw new RuntimeException('Stripe (402) : Your card was declined.');
        }

        $montant        = (float) $trajet['prix_par_place'] * $places;
        $this->debits[] = ['client' => $idClient, 'carte' => $idCarte, 'montant' => $montant];

        return [
            'id_trajet'      => (int) $trajet['id_trajet'],
            'id_passager'    => $idPassager,
            'places'         => $places,
            'montant'        => $montant,
            'payment_intent' => 'pi_carte_1',
        ];
    }

    public function rembourser(string $paymentIntent): void
    {
        $this->rembourses[] = $paymentIntent;
    }

    public function creerClient(int $idUser, string $email): string
    {
        return 'cus_test_' . $idUser;
    }

    public function creerSessionCarte(string $idClient): string
    {
        $this->sessionsCarte[] = $idClient;

        return self::URL_CARTE;
    }

    public function carteDeSession(string $idSession, string $idClient): ?array
    {
        return $this->carte;
    }

    public function supprimerCarte(string $idCarte): void
    {
        $this->cartesSupprimees[] = $idCarte;
    }
}
