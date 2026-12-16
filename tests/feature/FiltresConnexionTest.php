<?php

use App\Models\UtilisateurModel;
use CodeIgniter\Config\Factories;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;
use CodeIgniter\Test\TestResponse;

/**
 * @internal
 */
final class FiltresConnexionTest extends CIUnitTestCase
{
    use FeatureTestTrait;

    public function testVisiteurRenvoyeVersLaConnexion(): void
    {
        $this->ouvrir('connecte')->assertRedirectTo('connexion');
        $this->ouvrir('admin')->assertRedirectTo('connexion');
        $this->ouvrir('invite')->assertSee('page ouverte');
    }

    public function testUtilisateurConnecte(): void
    {
        $this->ouvrir('connecte', [])->assertSee('page ouverte');
        $this->ouvrir('admin', [])->assertStatus(403);
        $this->ouvrir('invite', [])->assertRedirectTo('/');
    }

    public function testAdministrateur(): void
    {
        $this->ouvrir('admin', ['est_admin' => true])->assertSee('page ouverte');
    }

    public function testCguNonAccepteesBloquent(): void
    {
        $compte = ['est_admin' => true, 'date_acceptation_cgu' => null];

        $this->ouvrir('connecte', $compte)->assertRedirectTo('acceptation');
        $this->ouvrir('admin', $compte)->assertRedirectTo('acceptation');
        $this->ouvrir('connecte:sans-cgu', $compte)->assertSee('page ouverte');
    }

    public function testCompteInaccessibleDeconnecte(): void
    {
        foreach ([['est_bloque' => true], ['est_verifie' => false], null] as $compte) {
            foreach (['connecte', 'admin'] as $filtre) {
                $this->ouvrir($filtre, $compte, true)->assertRedirectTo('connexion');
                $this->assertNull(session('id_user'));
            }
        }
    }

    /**
     * @param array<string, bool|null>|null $compte null : aucun compte en base
     */
    private function ouvrir(string $filtre, ?array $compte = null, ?bool $enSession = null): TestResponse
    {
        $utilisateurs = $this->createStub(UtilisateurModel::class);
        $utilisateurs->method('find')->willReturn($compte === null ? null : $compte + [
            'prenom'     => 'Test',
            'nom'        => 'Utilisateur',
            'photo'      => '',
            'id_user'     => 1,
            'est_bloque'  => false,
            'est_verifie' => true,
            'est_admin'   => false,

            'date_acceptation_cgu' => '2026-12-15 10:00:00',
        ]);
        Factories::injectMock('models', UtilisateurModel::class, $utilisateurs);

        $routes = service('routes');
        $chemin = 'page-' . str_replace(':', '-', $filtre);
        $routes->get($chemin, static fn(): string => 'page ouverte', ['filter' => $filtre]);

        return $this->withSession(($enSession ?? $compte !== null) ? ['id_user' => 1] : [])->get($chemin);
    }
}
