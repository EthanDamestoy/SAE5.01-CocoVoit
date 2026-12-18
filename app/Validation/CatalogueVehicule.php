<?php

namespace App\Validation;

/**
 * Règles de validation de la marque et du modèle, d'après public/data/vehicules.json
 * (données VehiclesDB : marque => modèles, du plus courant au plus rare).
 */
class CatalogueVehicule
{
    /** Modèle accepté pour toutes les marques, quand le sien n'est pas dans le catalogue. */
    public const MODELE_AUTRE = 'Autre';

    /** @var array<array-key, list<string>>|null */
    private static ?array $catalogue = null;

    public function marque_connue(mixed $marque): bool
    {
        return self::marque($marque) !== null;
    }

    /**
     * Usage : modele_connu[marque]
     *
     * Si la marque est inconnue, seule l'erreur sur la marque est affichée.
     *
     * @param array<string, mixed> $donnees
     */
    public function modele_connu(mixed $modele, string $champMarque, array $donnees): bool
    {
        $marque = $donnees[$champMarque] ?? null;

        return self::marque($marque) === null || self::modele($marque, $modele) !== null;
    }

    /** Nom officiel de la marque (« citroen » donne « Citroën »), ou null si elle est inconnue. */
    public static function marque(mixed $saisie): ?string
    {
        return self::trouver($saisie, array_map(strval(...), array_keys(self::catalogue())));
    }

    /** Nom officiel du modèle pour cette marque, ou null s'il est inconnu. */
    public static function modele(mixed $marque, mixed $saisie): ?string
    {
        $marque = self::marque($marque);

        return $marque === null ? null : self::trouver($saisie, [...self::catalogue()[$marque], self::MODELE_AUTRE]);
    }

    /**
     * Cherche le nom exact, puis sans tenir compte des majuscules, accents, espaces et tirets.
     *
     * @param list<string> $noms
     */
    private static function trouver(mixed $saisie, array $noms): ?string
    {
        if (! is_string($saisie)) {
            return null;
        }

        if (in_array(trim($saisie), $noms, true)) {
            return trim($saisie);
        }

        $cherche = self::simplifier($saisie);

        foreach ($noms as $nom) {
            if ($cherche !== '' && self::simplifier($nom) === $cherche) {
                return $nom;
            }
        }

        return null;
    }

    private static function simplifier(string $texte): string
    {
        $ascii = transliterator_transliterate('Any-Latin; Latin-ASCII; Lower()', $texte);

        return (string) preg_replace('/[^a-z0-9]/', '', (string) $ascii);
    }

    /** @return array<array-key, list<string>> */
    private static function catalogue(): array
    {
        return self::$catalogue ??= json_decode(
            (string) file_get_contents(FCPATH . 'data/vehicules.json'),
            true,
            flags: JSON_THROW_ON_ERROR,
        );
    }
}
