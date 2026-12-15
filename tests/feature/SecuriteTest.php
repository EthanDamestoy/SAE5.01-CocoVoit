<?php

use CodeIgniter\Security\Exceptions\SecurityException;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;

/**
 * @internal
 */
final class SecuriteTest extends CIUnitTestCase
{
    use FeatureTestTrait;

    public function testFormulaireSansJetonRefuse(): void
    {
        $this->expectException(SecurityException::class);
        $this->withSession()->post('inscription', ['nom' => 'Test']);
    }

    public function testFormulaireAvecJetonAccepte(): void
    {
        $this->withSession()->post('inscription', ['nom' => 'Test', csrf_token() => csrf_hash()])
            ->assertSee('Le prénom est obligatoire.');
    }

    public function testEnTetesDeSecurite(): void
    {
        $this->withSession()->get('inscription')->assertHeader('X-Frame-Options', 'SAMEORIGIN');
    }
}
