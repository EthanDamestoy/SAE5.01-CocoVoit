<?php

use App\Models\PreferenceModel;
use App\Models\UtilisateurModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;
use CodeIgniter\Test\TestResponse;

/**
 * @internal
 */
final class ConnexionTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    private const ADRESSE = 'test.connexion@etu.univ-lehavre.fr';

    protected $namespace = 'App';

    private int $idUser;

    protected function setUp(): void
    {
        parent::setUp();

        $this->idUser = (int) (new UtilisateurModel())->insert([
            'nom'          => 'Connexion',
            'prenom'       => 'Test',
            'sexe'         => 'N',
            'email_univ'   => self::ADRESSE,
            'mot_de_passe' => password_hash('Motdepasse1', PASSWORD_DEFAULT),
            'id_pref'      => (int) (new PreferenceModel())->insert(['pmr' => false]),
        ]);
        $this->modifier(['est_verifie' => true]);
    }

    public function testAccueilEtTrajetsInaccessiblesSansCompte(): void
    {
        foreach (['/', 'trajets'] as $chemin) {
            $this->withSession([])->get($chemin)->assertRedirectTo('connexion');
        }
    }

    public function testConnexionAcceptationPuisDeconnexion(): void
    {
        $this->connecter()->assertRedirectTo('/');
        $this->assertSame($this->idUser, session('id_user'));

        // Bloqué tant que les CGU ne sont pas acceptées, même en rechargeant
        foreach (['/', '/', 'trajets'] as $chemin) {
            $this->withSession()->get($chemin)->assertRedirectTo('acceptation');
        }
        $this->assertSame('Test', session('utilisateur')['prenom']);
        $this->assertSame('Connexion', session('utilisateur')['nom']);

        $this->poster('acceptation', ['cgu' => '1'])->assertRedirectTo('acceptation');
        $this->withSession()->get('/')->assertRedirectTo('acceptation');

        $this->poster('acceptation', ['cgu' => '1', 'confidentialite' => '1'])->assertRedirectTo('/');
        $this->withSession()->get('/')->assertSee('Voir les trajets');
        $this->withSession()->get('trajets')->assertStatus(200);

        $this->poster('deconnexion')->assertRedirectTo('connexion');
        $this->assertNull(session('id_user'));
        $this->assertNull(session('utilisateur'));
        $this->withSession()->get('/')->assertRedirectTo('connexion');

        // L'acceptation est gardée à la connexion suivante
        $this->connecter();
        $this->withSession()->get('/')->assertSee('Voir les trajets');
    }

    public function testMauvaisIdentifiantsDonnentLeMemeMessage(): void
    {
        $message = 'Adresse ou mot de passe incorrect.';

        $this->connecter('Mauvais')->assertSessionHas('message', $message);
        $this->connecter('Mauvais', 'inconnu@etu.univ-lehavre.fr')->assertSessionHas('message', $message);
        $this->assertNull(session('id_user'));
    }

    public function testCompteBloqueOuNonVerifieRefuse(): void
    {
        $this->modifier(['est_bloque' => true]);
        $this->connecter()->assertSessionHas('message', 'Ton compte est bloqué.');
        $this->assertNull(session('id_user'));

        $this->modifier(['est_bloque' => false, 'est_verifie' => false]);
        $this->connecter()->assertRedirectTo('connexion');
        $this->assertNull(session('id_user'));
    }

    public function testBlocagePendantLaSession(): void
    {
        $this->connecter();
        $this->modifier(['est_bloque' => true]);

        $this->withSession()->get('/')->assertRedirectTo('connexion');
        $this->assertNull(session('id_user'));
        $this->assertNull(session('utilisateur'));
    }

    private function connecter(string $motDePasse = 'Motdepasse1', string $adresse = self::ADRESSE): TestResponse
    {
        return $this->poster('connexion', ['email_univ' => $adresse, 'mot_de_passe' => $motDePasse]);
    }

    /**
     * @param array<string, string> $champs
     */
    private function poster(string $chemin, array $champs = []): TestResponse
    {
        return $this->withSession()->post($chemin, $champs + [csrf_token() => csrf_hash()]);
    }

    /**
     * @param array<string, bool> $valeurs
     */
    private function modifier(array $valeurs): void
    {
        (new UtilisateurModel())->builder()->where('id_user', $this->idUser)->update($valeurs);
    }
}
