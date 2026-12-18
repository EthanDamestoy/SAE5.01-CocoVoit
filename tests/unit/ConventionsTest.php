<?php

use CodeIgniter\Test\CIUnitTestCase;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * Conventions de code du projet, vérifiées par la CI : `composer conventions`.
 *
 * @internal
 */
final class ConventionsTest extends CIUnitTestCase
{
    /** Vues générées par CodeIgniter, hors conventions. */
    private const IGNORES = ['app/Views/errors/'];

    /**
     * @param list<string> $dossiers
     */
    #[DataProvider('regles')]
    public function testConvention(array $dossiers, string $extension, string $interdit, string $explication): void
    {
        $fautes = [];

        foreach ($dossiers as $dossier) {
            foreach ($this->fichiers($dossier, $extension) as $fichier) {
                foreach (file($fichier) ?: [] as $numero => $ligne) {
                    if (preg_match($interdit, $ligne) === 1) {
                        $fautes[] = sprintf('%s:%d  %s', $fichier, $numero + 1, trim($ligne));
                    }
                }
            }
        }

        $this->assertSame([], $fautes, $explication);
    }

    /**
     * @return iterable<string, array{list<string>, string, string, string}>
     */
    public static function regles(): iterable
    {
        yield 'pas de script en ligne dans les vues' => [
            ['app/Views'], 'php', '/<script\b(?![^>]*\bsrc=)/i',
            'Pas de JavaScript dans les vues : mettre le code dans public/js et le charger avec <script src="…">.',
        ];
        yield "pas d'attribut on…= dans les vues" => [
            ['app/Views'], 'php', '/<[a-z][^>]*\son[a-z]+\s*=/i',
            'Pas de onclick, onchange, onsubmit… : relier le comportement en JS par une classe js-… ou un attribut data-….',
        ];
        yield 'pas de javascript: dans les vues' => [
            ['app/Views'], 'php', '/javascript:/i',
            'Pas de lien javascript: : utiliser un bouton relié en JS.',
        ];
        yield 'pas de balise style dans les vues' => [
            ['app/Views'], 'php', '/<style\b/i',
            'Pas de CSS dans les vues : le mettre dans public/css.',
        ];
        yield 'style en ligne seulement pour une valeur calculée' => [
            ['app/Views'], 'php', '/\sstyle="(?![^"]*<\?=)[^"]*"/i',
            "Un attribut style ne sert qu'à une valeur venue de PHP (couleur, taille) ; sinon utiliser une classe Bootstrap ou public/css.",
        ];
        yield 'redirection vers une constante Page' => [
            ['app/Controllers', 'app/Filters'], 'php', '/redirect\(\)->to\(\s*[\'"]/',
            "Rediriger vers une constante : redirect()->to(Page::PROFIL), pas une adresse écrite en dur.",
        ];
        yield 'notification avec une constante Notif' => [
            ['app/Controllers', 'app/Filters'], 'php', '/->with\(\s*[\'"]/',
            "Clé de notification en constante : ->with(Notif::SUCCES, lang('…')), pas ->with('success', …).",
        ];
        yield 'clé de session avec une constante CleSession' => [
            ['app/Controllers', 'app/Filters', 'app/Services', 'app/Views'], 'php', '/session\(\s*[\'"]/',
            'Clé de session en constante : session(CleSession::ID_USER).',
        ];
        yield 'pas de superglobale' => [
            ['app/Controllers', 'app/Filters', 'app/Services', 'app/Models', 'app/Views'], 'php', '/\$_(GET|POST|REQUEST|SESSION|COOKIE|FILES)\b/',
            'Passer par $this->request, session() ou old() plutôt que les superglobales.',
        ];
        yield 'pas de console.log dans le JS' => [
            ['public/js'], 'js', '/\bconsole\.log\(/',
            'Retirer les console.log de débogage.',
        ];
    }

    /**
     * @return list<string>
     */
    private function fichiers(string $dossier, string $extension): array
    {
        $fichiers = [];
        $parcours = new RecursiveIteratorIterator(new RecursiveDirectoryIterator(ROOTPATH . $dossier, FilesystemIterator::SKIP_DOTS));

        foreach ($parcours as $fichier) {
            $chemin = substr($fichier->getPathname(), strlen(ROOTPATH));

            $ignore = array_filter(self::IGNORES, static fn(string $prefixe): bool => str_starts_with($chemin, $prefixe));

            if ($fichier->getExtension() === $extension && $ignore === []) {
                $fichiers[] = $chemin;
            }
        }
        sort($fichiers);

        return $fichiers;
    }
}
