<?php

declare(strict_types=1);

use PhpCsFixer\Config;
use PhpCsFixer\Finder;

return (new Config())
    ->setRiskyAllowed(false)
    ->setRules([
        '@auto' => true,
    ])
    ->setFinder(
        (new Finder())
            ->in([
                __DIR__ . '/app',
                __DIR__ . '/tests',
            ])
            // Vues d'erreur fournies par le framework
            ->notPath('Views/errors')
    );
