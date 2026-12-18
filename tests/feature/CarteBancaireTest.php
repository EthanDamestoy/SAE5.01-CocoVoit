<?php

use App\Models\PreferenceModel;
use App\Models\UtilisateurModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;
use CodeIgniter\Test\TestResponse;
use Config\Services;
use Tests\Support\FauxPaiementService;

/**
 * Carte bancaire du compte, saisie sur la page Stripe (simulée).
 *
 * @internal
 */
final class CarteBancaireTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    private const VISA = ['id' => 'pm_test_1', 'marque' => 'visa', 'fin' => '4242', 'expiration' => '12/2034'];

    protected $namespace = 'App';

    private int $idUser;
    private FauxPaiementService $stripe;

    protected function setUp(): void
    {
        parent::setUp();

        $utilisateurs = new UtilisateurModel();
        $this->idUser = (int) $utilisateurs->insert([
            'nom'          => 'Test',
            'prenom'       => 'Paul',
            'sexe'         => 'M',
            'email_univ'   => 'paul.carte@etu.univ-lehavre.fr',
            'mot_de_passe' => password_hash('MotDePasse1!', PASSWORD_DEFAULT),
            'id_pref'      => (int) (new PreferenceModel())->insert(['pmr' => false]),
        ]);
        $utilisateurs->builder()->where('id_user', $this->idUser)->update(['est_verifie' => true]);

        $this->stripe = new FauxPaiementService();
        Services::injectMock('paiementService', $this->stripe);
    }

    protected function tearDown(): void
    {
        Services::reset();

        parent::tearDown();
    }

    public function testAjouterMeneALaSaisieStripeEtCreeLeClient(): void
    {
        $this->poster('profil/carte')->assertRedirectTo(FauxPaiementService::URL_CARTE);
        $this->poster('profil/carte');

        // Le client Stripe n'est créé qu'une fois.
        $this->assertSame(['cus_test_' . $this->idUser, 'cus_test_' . $this->idUser], $this->stripe->sessionsCarte);
        $this->seeInDatabase('utilisateur', ['id_user' => $this->idUser, 'stripe_client_id' => 'cus_test_' . $this->idUser, 'stripe_carte_id' => null]);
    }

    public function testRetourDeStripeEnregistreLaCarte(): void
    {
        $this->poster('profil/carte');
        $this->stripe->carte = self::VISA;

        $this->retour()->assertSessionHas('success', lang('Profil.carteEnregistree'));

        $this->seeInDatabase('utilisateur', [
            'id_user'          => $this->idUser,
            'stripe_carte_id'  => 'pm_test_1',
            'carte_marque'     => 'visa',
            'carte_fin'        => '4242',
            'carte_expiration' => '12/2034',
        ]);
        $page = $this->withSession(['id_user' => $this->idUser])->get('profil');
        $page->assertSee('Visa •••• 4242');
        $page->assertSee('Expire fin 12/2034');
    }

    public function testRemplacerRetireLAncienneCarte(): void
    {
        $this->poster('profil/carte');
        $this->stripe->carte = self::VISA;
        $this->retour();

        $this->stripe->carte = ['id' => 'pm_test_2'] + self::VISA;
        $this->retour();

        $this->assertSame(['pm_test_1'], $this->stripe->cartesSupprimees);
        $this->seeInDatabase('utilisateur', ['id_user' => $this->idUser, 'stripe_carte_id' => 'pm_test_2']);
    }

    public function testSaisieNonTermineeOuSansClient(): void
    {
        $this->retour()->assertSessionHas('error', lang('Profil.carteNonEnregistree'));

        $this->poster('profil/carte');
        $this->retour()->assertSessionHas('error', lang('Profil.carteNonEnregistree'));

        $this->seeInDatabase('utilisateur', ['id_user' => $this->idUser, 'stripe_carte_id' => null]);
    }

    public function testSupprimerLaCarte(): void
    {
        $this->poster('profil/carte');
        $this->stripe->carte = self::VISA;
        $this->retour();

        $this->poster('profil/carte/supprimer')->assertSessionHas('success', lang('Profil.carteSupprimee'));

        $this->assertSame(['pm_test_1'], $this->stripe->cartesSupprimees);
        $this->seeInDatabase('utilisateur', ['id_user' => $this->idUser, 'stripe_carte_id' => null, 'carte_fin' => null]);
        $this->withSession(['id_user' => $this->idUser])->get('profil')->assertSee('Aucune carte enregistrée');
    }

    public function testSupprimerLeCompteRetireLaCarte(): void
    {
        $this->poster('profil/carte');
        $this->stripe->carte = self::VISA;
        $this->retour();

        $this->poster('profil/supprimer', ['mot_de_passe' => 'MotDePasse1!'])->assertRedirectTo('connexion');

        $this->assertSame(['pm_test_1'], $this->stripe->cartesSupprimees);
        $this->seeInDatabase('utilisateur', ['id_user' => $this->idUser, 'stripe_client_id' => null, 'stripe_carte_id' => null]);
    }

    /**
     * @param array<string, string> $donnees
     */
    private function poster(string $chemin, array $donnees = []): TestResponse
    {
        return $this->withSession(['id_user' => $this->idUser])->post($chemin, $donnees + [csrf_token() => csrf_hash()]);
    }

    private function retour(): TestResponse
    {
        return $this->withSession(['id_user' => $this->idUser])->get('profil/carte', ['session_id' => 'cs_test_carte']);
    }
}
