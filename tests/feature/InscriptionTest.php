<?php

use App\Constantes\Notif;
use App\Models\CodeVerificationModel;
use App\Models\UtilisateurModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;
use CodeIgniter\Test\TestResponse;
use Config\Services;

/**
 * @internal
 */
final class InscriptionTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    private const ADRESSE = 'test.inscription@etu.univ-lehavre.fr';

    protected $namespace = 'App';

    protected function setUp(): void
    {
        parent::setUp();

        // Le compteur d'envois ne doit pas se cumuler d'un test à l'autre
        Services::resetSingle('throttler');
    }

    public function testInscriptionPuisVerification(): void
    {
        $this->inscrire()->assertRedirectTo('inscription/code');

        $utilisateur = $this->utilisateur();
        $this->assertFalse($utilisateur['est_verifie']);
        $this->assertTrue(password_verify('Motdepasse1', $utilisateur['mot_de_passe']));
        $this->assertNotNull($utilisateur['date_acceptation_cgu']);

        $this->poster('inscription/code', ['code' => $this->codeRecu()])->assertSee('Adresse vérifiée');
        $this->assertTrue($this->utilisateur()['est_verifie']);
    }

    public function testAdressesHorsUniversiteRefusees(): void
    {
        foreach (['a@gmail.com', 'a@univ-lehavre.fr', 'a@etu.univ-lehavre.fr.pirate.com', 'a@xetu.univ-lehavre.fr', 'a@etuXuniv-lehavre.fr'] as $adresse) {
            $this->inscrire(['email_univ' => $adresse])
                ->assertSee('Inscription réservée aux adresses @etu.univ-lehavre.fr', 'div[role=alert]');
            $this->assertNull((new UtilisateurModel())->where('email_univ', $adresse)->first());
        }
    }

    public function testConditionsNonAccepteesRefusees(): void
    {
        foreach (['cgu', 'confidentialite'] as $champ) {
            $this->inscrire([$champ => ''])->assertSee('Tu dois accepter', 'div[role=alert]');
        }

        $this->assertNull((new UtilisateurModel())->where('email_univ', self::ADRESSE)->first());
    }

    public function testAdresseDUneAutrePersonneRefusee(): void
    {
        $this->inscrire(['nom' => 'Dupont'])
            ->assertSee('L\'adresse ne correspond pas au prénom et au nom saisis.', 'div[role=alert]');
        $this->assertNull((new UtilisateurModel())->where('email_univ', self::ADRESSE)->first());
    }

    public function testAdresseEnMajusculesAcceptee(): void
    {
        $this->inscrire(['email_univ' => strtoupper(self::ADRESSE)])->assertRedirectTo('inscription/code');
        $this->assertFalse($this->utilisateur()['est_verifie']);
    }

    public function testSexeNonPreciseRefuse(): void
    {
        $this->inscrire(['sexe' => 'N'])->assertSee('Le sexe est invalide.');
        $this->assertNull((new UtilisateurModel())->where('email_univ', self::ADRESSE)->first());
    }

    public function testCodeBloqueApresTropDEssais(): void
    {
        $this->inscrire();
        $code = $this->codeRecu();
        $faux = $code === '111111' ? '222222' : '111111';

        for ($i = 0; $i < CodeVerificationModel::ESSAIS_MAX; $i++) {
            $this->poster('inscription/code', ['code' => $faux])->assertRedirectTo('inscription/code');
        }

        $this->poster('inscription/code', ['code' => $code])->assertRedirectTo('inscription/code');
        $this->assertFalse($this->utilisateur()['est_verifie']);
    }

    public function testCodeExpireRefuse(): void
    {
        $this->inscrire();
        (new CodeVerificationModel())->update((int) session('id_code'), ['date_expiration' => date('Y-m-d H:i:s', time() - 1)]);

        $this->poster('inscription/code', ['code' => $this->codeRecu()])->assertRedirectTo('inscription/code');
        $this->assertFalse($this->utilisateur()['est_verifie']);
    }

    public function testRenvoiRemplaceLeCodeEtEstLimite(): void
    {
        $this->inscrire();
        $ancien = (int) session('id_code');

        $this->poster('inscription/renvoyer')->assertRedirectTo('inscription/code');
        $this->assertNotSame($ancien, (int) session('id_code'));
        $this->assertNull((new CodeVerificationModel())->find($ancien));

        for ($i = 0; $i < 3; $i++) {
            $this->poster('inscription/renvoyer');
        }

        $dernier = (int) session('id_code');
        $this->poster('inscription/renvoyer')->assertSessionHas(Notif::ERREUR, lang('Inscription.tropDeCodes'));
        $this->assertSame($dernier, (int) session('id_code'));
    }

    public function testCompteVerifieNonEcrase(): void
    {
        $this->inscrire();
        $this->poster('inscription/code', ['code' => $this->codeRecu()]);

        $this->inscrire(['mot_de_passe' => 'Autremotdepasse1', 'confirmation' => 'Autremotdepasse1'])
            ->assertSee('Un compte existe déjà avec cette adresse.');
        $this->assertTrue(password_verify('Motdepasse1', $this->utilisateur()['mot_de_passe']));
    }

    /**
     * @param array<string, string> $champs
     */
    private function inscrire(array $champs = []): TestResponse
    {
        return $this->poster('inscription', $champs + [
            'nom'          => 'Inscription',
            'prenom'       => 'Test',
            'sexe'         => 'F',
            'email_univ'   => self::ADRESSE,
            'mot_de_passe' => 'Motdepasse1',
            'confirmation' => 'Motdepasse1',
            'cgu'             => '1',
            'confidentialite' => '1',
        ]);
    }

    /**
     * @param array<string, string> $champs
     */
    private function poster(string $chemin, array $champs = []): TestResponse
    {
        return $this->withSession()->post($chemin, $champs + [csrf_token() => csrf_hash()]);
    }

    /**
     * @return array<string, mixed>
     */
    private function utilisateur(): array
    {
        $utilisateur = (new UtilisateurModel())->where('email_univ', self::ADRESSE)->first();
        $this->assertIsArray($utilisateur);

        return $utilisateur;
    }

    private function codeRecu(): string
    {
        $this->assertSame(1, preg_match('/CocoVoit : (\d{6})/', service('email')->archive['body'] ?? '', $m));

        return $m[1];
    }
}
