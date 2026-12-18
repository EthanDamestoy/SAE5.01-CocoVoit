<?php

// Vérifie les conventions de code du projet : composer conventions (lancé par la CI).
// Affiche chaque écart avec son fichier et sa ligne, et échoue s'il y en a.

$racine = dirname(__DIR__) . '/';

// Vues générées par CodeIgniter, hors conventions.
$ignores = ['app/Views/errors/'];

// [dossiers, extension, motif interdit, explication]
$regles = [
    [['app/Views'], 'php', '/<script\b(?![^>]*\bsrc=)/i',
        'Pas de JavaScript dans les vues : le mettre dans public/js et le charger avec <script src="…">.'],
    [['app/Views'], 'php', '/<[a-z][^>]*\son[a-z]+\s*=/i',
        'Pas de onclick, onchange, onsubmit… : relier le comportement en JS par une classe js-… ou un attribut data-….'],
    [['app/Views'], 'php', '/javascript:/i',
        'Pas de lien javascript: : utiliser un bouton relié en JS.'],
    [['app/Views'], 'php', '/<style\b/i',
        'Pas de CSS dans les vues : le mettre dans public/css.'],
    [['app/Views'], 'php', '/\sstyle="(?![^"]*<\?=)[^"]*"/i',
        "Un attribut style ne sert qu'à une valeur venue de PHP (couleur, taille) ; sinon une classe Bootstrap ou public/css."],
    [['app/Controllers', 'app/Filters'], 'php', '/redirect\(\)->to\(\s*[\'"]/',
        'Rediriger vers une constante : redirect()->to(Page::PROFIL).'],
    [['app/Controllers', 'app/Filters'], 'php', '/->with\(\s*[\'"]/',
        "Clé de notification en constante : ->with(Notif::SUCCES, lang('…'))."],
    [['app/Controllers', 'app/Filters', 'app/Services', 'app/Views'], 'php', '/session\(\s*[\'"]/',
        'Clé de session en constante : session(CleSession::ID_USER).'],
    [['app/Controllers', 'app/Filters', 'app/Services', 'app/Models', 'app/Views'], 'php', '/\$_(GET|POST|REQUEST|SESSION|COOKIE|FILES)\b/',
        'Passer par $this->request, session() ou old() plutôt que les superglobales.'],
    [['public/js'], 'js', '/\bconsole\.log\(/',
        'Retirer les console.log de débogage.'],
];

$fichiers = static function (string $dossier, string $extension) use ($racine, $ignores): array {
    $liste    = [];
    $parcours = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($racine . $dossier, FilesystemIterator::SKIP_DOTS));

    foreach ($parcours as $fichier) {
        $chemin = substr($fichier->getPathname(), strlen($racine));
        $ignore = array_filter($ignores, static fn (string $prefixe): bool => str_starts_with($chemin, $prefixe));

        if ($fichier->getExtension() === $extension && $ignore === []) {
            $liste[] = $chemin;
        }
    }
    sort($liste);

    return $liste;
};

$total = 0;

foreach ($regles as [$dossiers, $extension, $interdit, $explication]) {
    $fautes = [];

    foreach ($dossiers as $dossier) {
        foreach ($fichiers($dossier, $extension) as $chemin) {
            foreach (file($racine . $chemin) ?: [] as $numero => $ligne) {
                if (preg_match($interdit, $ligne) === 1) {
                    $fautes[] = sprintf('  %s:%d  %s', $chemin, $numero + 1, trim($ligne));
                }
            }
        }
    }

    if ($fautes !== []) {
        echo "✗ {$explication}\n" . implode("\n", $fautes) . "\n\n";
        $total += count($fautes);
    }
}

if ($total > 0) {
    echo "{$total} écart(s) aux conventions.\n";

    exit(1);
}

echo "Conventions respectées.\n";
