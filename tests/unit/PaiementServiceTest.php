<?php

use App\Services\PaiementService;
use CodeIgniter\HTTP\Response;
use CodeIgniter\HTTP\URI;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\Mock\MockCURLRequest;
use Config\App;
use Config\Services;
use Config\Stripe;

/**
 * Appels à l'API Stripe, avec une réponse HTTP simulée.
 *
 * @internal
 */
final class PaiementServiceTest extends CIUnitTestCase
{
    private MockCURLRequest $curl;
    private PaiementService $paiements;

    protected function setUp(): void
    {
        parent::setUp();

        $this->curl = new MockCURLRequest(config(App::class), new URI('https://api.stripe.com/'), new Response(config(App::class)));
        Services::injectMock('curlrequest', $this->curl);

        $config             = new Stripe();
        $config->cleSecrete = 'sk_test_cle';
        $this->paiements    = new PaiementService($config);
    }

    protected function tearDown(): void
    {
        Services::reset();

        parent::tearDown();
    }

    public function testCreerSession(): void
    {
        $this->curl->setOutput('{"id":"cs_test_1","url":"https://checkout.stripe.com/c/pay/cs_test_1"}');

        $url = $this->paiements->creerSession(
            ['id_trajet' => 7, 'prix_par_place' => 2.5, 'lieu_depart' => 'Gare', 'lieu_arrivee' => 'IUT'],
            2,
            42
        );

        $this->assertSame('https://checkout.stripe.com/c/pay/cs_test_1', $url);
        $this->assertSame('sk_test_cle:', $this->curl->curl_options[CURLOPT_USERPWD]);

        parse_str($this->curl->curl_options[CURLOPT_POSTFIELDS], $envoye);
        $this->assertSame('250', $envoye['line_items'][0]['price_data']['unit_amount']);
        $this->assertSame('eur', $envoye['line_items'][0]['price_data']['currency']);
        $this->assertSame('2', $envoye['line_items'][0]['quantity']);
        $this->assertSame(['id_trajet' => '7', 'id_passager' => '42', 'places' => '2'], $envoye['metadata']);
        $this->assertStringEndsWith('paiement/succes?session_id={CHECKOUT_SESSION_ID}', $envoye['success_url']);
    }

    public function testSessionPayee(): void
    {
        $this->curl->setOutput((string) json_encode([
            'payment_status' => 'paid',
            'amount_total'   => 500,
            'payment_intent' => 'pi_test_1',
            'metadata'       => ['id_trajet' => '7', 'id_passager' => '42', 'places' => '2'],
        ]));

        $this->assertSame(
            ['id_trajet' => 7, 'id_passager' => 42, 'places' => 2, 'montant' => 5.0, 'payment_intent' => 'pi_test_1'],
            $this->paiements->sessionPayee('cs_test_1')
        );
    }

    public function testPayerAvecCarte(): void
    {
        $this->curl->setOutput('{"id":"pi_test_1","status":"succeeded","amount":500}');

        $paiement = $this->paiements->payerAvecCarte(
            ['id_trajet' => 7, 'prix_par_place' => 2.5, 'lieu_depart' => 'Gare', 'lieu_arrivee' => 'IUT'],
            2,
            42,
            'cus_test_1',
            'pm_test_1'
        );

        $this->assertSame(['id_trajet' => 7, 'id_passager' => 42, 'places' => 2, 'montant' => 5.0, 'payment_intent' => 'pi_test_1'], $paiement);

        parse_str($this->curl->curl_options[CURLOPT_POSTFIELDS], $envoye);
        $this->assertSame('500', $envoye['amount']);
        $this->assertSame('cus_test_1', $envoye['customer']);
        $this->assertSame('pm_test_1', $envoye['payment_method']);
        $this->assertSame('true', $envoye['off_session']);
    }

    public function testCreerSessionCarte(): void
    {
        $this->curl->setOutput('{"id":"cs_test_carte","url":"https://checkout.stripe.com/c/setup/cs_test_carte"}');

        $this->assertSame('https://checkout.stripe.com/c/setup/cs_test_carte', $this->paiements->creerSessionCarte('cus_test_1'));

        parse_str($this->curl->curl_options[CURLOPT_POSTFIELDS], $envoye);
        $this->assertSame('setup', $envoye['mode']);
        $this->assertSame('cus_test_1', $envoye['customer']);
        $this->assertSame(['card'], $envoye['allowed_payment_method_types']);
        $this->assertArrayNotHasKey('payment_method_types', $envoye);
    }

    public function testCarteDeSession(): void
    {
        $this->curl->setOutput((string) json_encode([
            'status'       => 'complete',
            'customer'     => 'cus_test_1',
            'setup_intent' => ['payment_method' => [
                'id'   => 'pm_test_1',
                'card' => ['brand' => 'visa', 'last4' => '4242', 'exp_month' => 3, 'exp_year' => 2034],
            ]],
        ]));

        $this->assertSame(
            ['id' => 'pm_test_1', 'marque' => 'visa', 'fin' => '4242', 'expiration' => '03/2034'],
            $this->paiements->carteDeSession('cs_test_1', 'cus_test_1')
        );
        $this->assertStringContainsString('expand%5B0%5D=setup_intent.payment_method', (string) $this->curl->curl_options[CURLOPT_URL]);

        // Session d'un autre client
        $this->assertNull($this->paiements->carteDeSession('cs_test_1', 'cus_autre'));
    }

    public function testSessionNonPayee(): void
    {
        $this->curl->setOutput('{"payment_status":"unpaid","metadata":{}}');

        $this->assertNull($this->paiements->sessionPayee('cs_test_1'));
    }
}
