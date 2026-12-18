<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * Paiement des réservations par Stripe.
 * La clé se met dans .env : stripe.cleSecrete = sk_test_…
 */
class Stripe extends BaseConfig
{
    public string $cleSecrete = '';
    public string $devise     = 'eur';
}
