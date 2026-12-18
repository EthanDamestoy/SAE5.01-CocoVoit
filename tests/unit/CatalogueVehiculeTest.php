<?php

use App\Validation\CatalogueVehicule;
use CodeIgniter\Test\CIUnitTestCase;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * @internal
 */
final class CatalogueVehiculeTest extends CIUnitTestCase
{
    #[DataProvider('vehicules')]
    public function testMarqueEtModele(mixed $marque, mixed $modele, bool $valide): void
    {
        $validation = service('validation', null, false);
        $validation->setRules(['marque' => 'required|marque_connue', 'modele' => 'required|modele_connu[marque]']);

        $this->assertSame($valide, $validation->run(['marque' => $marque, 'modele' => $modele]));
    }

    /**
     * @return iterable<string, array{mixed, mixed, bool}>
     */
    public static function vehicules(): iterable
    {
        yield 'connu' => ['Renault', 'Clio', true];
        yield 'casse et accents' => ['citroen', 'c3', true];
        yield 'modèle en chiffres' => ['Peugeot', '206', true];
        yield 'modèle Autre' => ['Peugeot', 'Autre', true];
        yield 'marque inventée' => ['pipi', 'caca', false];
        yield 'marque inventée, modèle Autre' => ['pipi', 'Autre', false];
        yield 'modèle inventé' => ['Renault', 'caca', false];
        yield "modèle d'une autre marque" => ['Renault', '206', false];
        yield 'ponctuation seule' => ['Renault', '!!!', false];
        yield 'tableau' => [['Renault'], ['Clio'], false];
    }

    public function testNomOfficiel(): void
    {
        $this->assertSame('Citroën', CatalogueVehicule::marque(' citroen '));
        $this->assertSame('Mégane', CatalogueVehicule::modele('RENAULT', 'megane'));
    }
}
