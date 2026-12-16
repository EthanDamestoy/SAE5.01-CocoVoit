<?php

use App\Controllers\Inscription;
use CodeIgniter\Test\CIUnitTestCase;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * @internal
 */
final class EmailUniversitaireTest extends CIUnitTestCase
{
    #[DataProvider('adresses')]
    public function testAdresse(string $prenom, string $nom, string $adresse, bool $acceptee): void
    {
        $regles = (new ReflectionClassConstant(Inscription::class, 'REGLES'))->getValue();

        $validation = service('validation', null, false);
        $validation->setRules(['email_univ' => $regles['email_univ']]);

        $this->assertSame($acceptee, $validation->run(['prenom' => $prenom, 'nom' => $nom, 'email_univ' => $adresse]));
    }

    /**
     * @return array<string, array{string, string, string, bool}>
     */
    public static function adresses(): array
    {
        $domaine = '@etu.univ-lehavre.fr';

        return [
            'simple'                    => ['Samuel', 'Ampeau', 'samuel.ampeau' . $domaine, true],
            'homonyme'                  => ['Samuel', 'Ampeau', 'samuel.ampeau2' . $domaine, true],
            'accents'                   => ['Hélène', 'Lefèvre', 'helene.lefevre' . $domaine, true],
            'ligature'                  => ['Zoé', 'Lecœur', 'zoe.lecoeur' . $domaine, true],
            'prénom composé'            => ['Jean-Paul', 'Martin', 'jean-paul.martin' . $domaine, true],
            'apostrophe'                => ['Jeanne', 'D\'Arc', 'jeanne.d-arc' . $domaine, true],
            'un seul des deux noms'     => ['Emma', 'Martin Durand', 'emma.durand' . $domaine, true],
            'autre nom'                 => ['Samuel', 'Dupont', 'samuel.ampeau' . $domaine, false],
            'autre prénom'              => ['Lucas', 'Ampeau', 'samuel.ampeau' . $domaine, false],
            'nom et prénom inversés'    => ['Ampeau', 'Samuel', 'samuel.ampeau' . $domaine, false],
            'particule seule'           => ['Emma', 'De Villiers', 'emma.de' . $domaine, false],
            'sans point'                => ['Samuel', 'Ampeau', 'samuelampeau' . $domaine, false],
            'domaine du personnel'      => ['Samuel', 'Ampeau', 'samuel.ampeau@univ-lehavre.fr', false],
            'domaine extérieur'         => ['Samuel', 'Ampeau', 'samuel.ampeau@gmail.com', false],
            'domaine suffixé'           => ['Samuel', 'Ampeau', 'samuel.ampeau' . $domaine . '.pirate.com', false],
        ];
    }
}
