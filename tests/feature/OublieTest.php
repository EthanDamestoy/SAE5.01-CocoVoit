<?php

use App\Models\PreferenceModel;
use App\Models\UtilisateurModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;
use CodeIgniter\Test\TestResponse;
use Config\Services;

/**
 * @internal
 */
final class OublieTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    private const ADRESSE = 'test.oublie@etu.univ-lehavre.fr';

    protected $namespace = 'App';

    private int $idUser;

    protected function setUp(): void
    {
        parent::setUp();

        Services::resetSingle('throttler');
        Services::resetSingle('email');

        $this->idUser = (int) (new UtilisateurModel())->insert([
            'nom'          => 'Oublie',
            'prenom'       => 'Test',
            'sexe'         => 'N',
            'email_univ'   => self::ADRESSE,
            'mot_de_passe' => password_hash('Motdepasse1', PASSWORD_DEFAULT),
            'id_pref'      => (int) (new PreferenceModel())->insert(['pmr' => false]),
        ]);
        $this->modifier(['est_verifie' => true]);
    }

    public function testReinitialisationEtLienAUsageUnique(): void
    {
        $chemin = $this->demanderLien();

        $this->withSession()->get($chemin)->assertSee('Nouveau mot de passe');
        $this->changer($chemin, 'Nouveaumdp1')->assertRedirectTo('connexion');
        $this->assertTrue($this->motDePasseEst('Nouveaumdp1'));

        $this->withSession()->get($chemin)->assertRedirectTo('oublie');
        $this->changer($chemin, 'Encoreunmdp1')->assertRedirectTo('oublie');
        $this->assertTrue($this->motDePasseEst('Nouveaumdp1'));
    }

    public function testMotDePasseInvalideNeConsommePasLeLien(): void
    {
        $chemin = $this->demanderLien();

        $this->changer($chemin, 'faible')->assertSee('au moins 8 caractères', 'p[role=alert]');
        $this->changer($chemin, 'Nouveaumdp1', 'Autremdp1')->assertSee('différents', 'p[role=alert]');
        $this->assertTrue($this->motDePasseEst('Motdepasse1'));

        $this->changer($chemin, 'Nouveaumdp1')->assertRedirectTo('connexion');
    }

    public function testLienExpireOuInconnuRefuse(): void
    {
        $chemin = $this->demanderLien();
        $this->modifier(['expiration_token' => date('Y-m-d H:i:s', time() - 1)]);

        foreach ([$chemin, 'oublie/' . str_repeat('a', 64)] as $lien) {
            $this->withSession()->get($lien)->assertRedirectTo('oublie');
            $this->changer($lien, 'Nouveaumdp1')->assertRedirectTo('oublie');
        }

        $this->assertTrue($this->motDePasseEst('Motdepasse1'));
    }

    public function testReponseIdentiqueSansCompteVerifie(): void
    {
        $this->modifier(['est_verifie' => false]);
        $message = 'Si un compte existe avec cette adresse, un lien de réinitialisation vient d\'être envoyé.';

        foreach ([self::ADRESSE, 'inconnu@etu.univ-lehavre.fr'] as $adresse) {
            $this->poster('oublie', ['email_univ' => $adresse])->assertSessionHas('message', $message);
        }

        $this->assertEmpty(service('email')->archive);
    }

    public function testDemandesLimitees(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->poster('oublie', ['email_univ' => self::ADRESSE]);
        }

        $this->poster('oublie', ['email_univ' => self::ADRESSE])
            ->assertSessionHas('message', 'Trop de demandes, réessaie plus tard.');
    }

    private function demanderLien(): string
    {
        $this->poster('oublie', ['email_univ' => self::ADRESSE])->assertRedirectTo('oublie');
        $this->assertSame(1, preg_match('~/(oublie/[0-9a-f]{64})\s~', service('email')->archive['body'] ?? '', $m));

        return $m[1];
    }

    private function changer(string $chemin, string $motDePasse, ?string $confirmation = null): TestResponse
    {
        return $this->poster($chemin, ['mot_de_passe' => $motDePasse, 'confirmation' => $confirmation ?? $motDePasse]);
    }

    /**
     * @param array<string, string> $champs
     */
    private function poster(string $chemin, array $champs): TestResponse
    {
        return $this->withSession()->post($chemin, $champs + [csrf_token() => csrf_hash()]);
    }

    /**
     * @param array<string, bool|string> $champs
     */
    private function modifier(array $champs): void
    {
        (new UtilisateurModel())->builder()->where('id_user', $this->idUser)->update($champs);
    }

    private function motDePasseEst(string $motDePasse): bool
    {
        $utilisateur = (new UtilisateurModel())->find($this->idUser);
        $this->assertIsArray($utilisateur);

        return password_verify($motDePasse, $utilisateur['mot_de_passe']);
    }
}
