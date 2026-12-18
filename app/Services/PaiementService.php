<?php

namespace App\Services;

use App\Constantes\Page;
use Config\Services;
use Config\Stripe;
use RuntimeException;

/**
 * Appels à l'API Stripe.
 *
 *
 * @phpstan-type Paiement array{id_trajet: int, id_passager: int, places: int, montant: float, payment_intent: string}
 * @phpstan-type Carte array{id: string, marque: string, fin: string, expiration: string}
 */
class PaiementService
{
    private const API = 'https://api.stripe.com/v1/';

    public function __construct(private readonly Stripe $config) {}

    /**
     * Ouvre une session de paiement pour $places places du trajet ; renvoie l'adresse de la page de paiement.
     *
     * @param array<string, mixed> $trajet ligne de TrajetModel::pourReservation()
     */
    public function creerSession(array $trajet, int $places, int $idPassager): string
    {
        $session = $this->appeler('POST', 'checkout/sessions', [
            'mode'                => 'payment',
            'client_reference_id' => $idPassager,
            'line_items'          => [[
                'quantity'   => $places,
                'price_data' => [
                    'currency'     => $this->config->devise,
                    'unit_amount'  => $this->centimes($trajet['prix_par_place']),
                    'product_data' => ['name' => $this->libelle($trajet)],
                ],
            ]],
            'metadata' => $this->metadonnees($trajet, $places, $idPassager),
            // Stripe remplace lui-même {CHECKOUT_SESSION_ID} : à ne pas encoder.
            'success_url' => site_url(Page::PAIEMENT_REUSSI) . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url'  => site_url(Page::PAIEMENT_ANNULE),
        ]);

        return (string) $session['url'];
    }

    /**
     * Ce qui a été payé dans la session ; null si elle n'est pas (encore) payée.
     *
     * @return Paiement|null
     */
    public function sessionPayee(string $idSession): ?array
    {
        $session = $this->appeler('GET', 'checkout/sessions/' . rawurlencode($idSession));

        if (($session['payment_status'] ?? null) !== 'paid') {
            return null;
        }

        return $this->paiement($session['metadata'], $session['amount_total'], (string) $session['payment_intent']);
    }

    /**
     * Débite directement la carte enregistrée du passager.
     *
     * @param array<string, mixed> $trajet ligne de TrajetModel::pourReservation()
     *
     * @return Paiement
     *
     * @throws RuntimeException si la carte est refusée ou demande une authentification
     */
    public function payerAvecCarte(array $trajet, int $places, int $idPassager, string $idClient, string $idCarte): array
    {
        $metadonnees = $this->metadonnees($trajet, $places, $idPassager);
        $intention   = $this->appeler('POST', 'payment_intents', [
            'amount'         => $this->centimes($trajet['prix_par_place']) * $places,
            'currency'       => $this->config->devise,
            'customer'       => $idClient,
            'payment_method' => $idCarte,
            'description'    => $this->libelle($trajet),
            'metadata'       => $metadonnees,
            'confirm'        => 'true',
            'off_session'    => 'true',
        ]);

        if ($intention['status'] !== 'succeeded') {
            throw new RuntimeException('Stripe : paiement ' . $intention['id'] . ' au statut ' . $intention['status']);
        }

        return $this->paiement($metadonnees, $intention['amount'], (string) $intention['id']);
    }

    /** Rembourse entièrement le paiement. */
    public function rembourser(string $paymentIntent): void
    {
        $this->appeler('POST', 'refunds', ['payment_intent' => $paymentIntent]);
    }

    /** Crée le client Stripe auquel les cartes de l'utilisateur sont rattachées ; renvoie son id. */
    public function creerClient(int $idUser, string $email): string
    {
        return (string) $this->appeler('POST', 'customers', [
            'email'    => $email,
            'metadata' => ['id_user' => $idUser],
        ])['id'];
    }

    /** Ouvre la page Stripe où l'utilisateur saisit sa carte ; renvoie son adresse. */
    public function creerSessionCarte(string $idClient): string
    {
        return (string) $this->appeler('POST', 'checkout/sessions', [
            'mode'                         => 'setup',
            'customer'                     => $idClient,
            'allowed_payment_method_types' => ['card'],
            'success_url'                  => site_url(Page::CARTE) . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url'                   => site_url(Page::COMPTE),
        ])['url'];
    }

    /**
     * Carte saisie dans la session du client ; null si la saisie n'est pas terminée ou concerne un autre client.
     *
     * @return Carte|null
     */
    public function carteDeSession(string $idSession, string $idClient): ?array
    {
        $session = $this->appeler('GET', 'checkout/sessions/' . rawurlencode($idSession), [
            'expand' => ['setup_intent.payment_method'],
        ]);
        $carte = $session['setup_intent']['payment_method'] ?? null;

        if ($session['status'] !== 'complete' || $session['customer'] !== $idClient || ! is_array($carte)) {
            return null;
        }

        return [
            'id'         => (string) $carte['id'],
            'marque'     => (string) $carte['card']['brand'],
            'fin'        => (string) $carte['card']['last4'],
            'expiration' => sprintf('%02d/%d', $carte['card']['exp_month'], $carte['card']['exp_year']),
        ];
    }

    /** Retire la carte du client Stripe : elle ne peut plus être débitée. */
    public function supprimerCarte(string $idCarte): void
    {
        $this->appeler('POST', 'payment_methods/' . rawurlencode($idCarte) . '/detach');
    }

    private function centimes(mixed $euros): int
    {
        return (int) round((float) $euros * 100);
    }

    /** @param array<string, mixed> $trajet */
    private function libelle(array $trajet): string
    {
        return lang('Reservations.libelle', ['depart' => $trajet['lieu_depart'], 'arrivee' => $trajet['lieu_arrivee']]);
    }

    /**
     * Ce que Stripe garde avec le paiement, pour retrouver la réservation à créer.
     *
     * @param array<string, mixed> $trajet
     *
     * @return array{id_trajet: int, id_passager: int, places: int}
     */
    private function metadonnees(array $trajet, int $places, int $idPassager): array
    {
        return ['id_trajet' => (int) $trajet['id_trajet'], 'id_passager' => $idPassager, 'places' => $places];
    }

    /**
     * @param array<string, mixed> $metadonnees
     *
     * @return Paiement
     */
    private function paiement(array $metadonnees, int $centimes, string $paymentIntent): array
    {
        return [
            'id_trajet'      => (int) $metadonnees['id_trajet'],
            'id_passager'    => (int) $metadonnees['id_passager'],
            'places'         => (int) $metadonnees['places'],
            'montant'        => round($centimes / 100, 2),
            'payment_intent' => $paymentIntent,
        ];
    }

    /**
     * @param array<string, mixed> $parametres corps de la requête (POST) ou paramètres d'adresse (GET)
     *
     * @return array<string, mixed> réponse JSON de Stripe
     */
    private function appeler(string $methode, string $chemin, array $parametres = []): array
    {
        $options = ['auth' => [$this->config->cleSecrete, ''], 'http_errors' => false];
        if ($parametres !== []) {
            $options[$methode === 'GET' ? 'query' : 'form_params'] = $parametres;
        }

        $reponse = Services::curlrequest()->request($methode, self::API . $chemin, $options);
        $corps   = json_decode($reponse->getBody() ?? '', true);

        if ($reponse->getStatusCode() !== 200 || ! is_array($corps)) {
            throw new RuntimeException('Stripe (' . $reponse->getStatusCode() . ') : ' . ($corps['error']['message'] ?? 'réponse invalide'));
        }

        return $corps;
    }
}
