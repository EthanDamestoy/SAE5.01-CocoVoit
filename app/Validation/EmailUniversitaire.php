<?php

namespace App\Validation;

/**
 * Règles de validation de l'adresse universitaire.
 */
class EmailUniversitaire
{
    /**
     * Vérifie que l'adresse (prenom.nom@...) correspond au prénom et au nom saisis.
     * Usage : correspond_identite[prenom,nom]
     *
     * Accents, tirets, espaces, apostrophes et chiffres d'homonymes sont ignorés ;
     * pour un nom composé, un seul de ses mots suffit.
     *
     * @param array<string, mixed> $donnees
     */
    public function correspond_identite(string $adresse, string $champs, array $donnees): bool
    {
        [$champPrenom, $champNom] = explode(',', $champs);
        $prenom                   = (string) ($donnees[$champPrenom] ?? '');
        $nom                      = (string) ($donnees[$champNom] ?? '');

        if (trim($prenom) === '' || trim($nom) === '') {
            return true; // déjà signalé par la règle required de ces champs
        }

        $parties = explode('.', explode('@', $adresse)[0], 2);

        return count($parties) === 2
            && in_array($this->lettres($parties[0]), $this->variantes($prenom), true)
            && in_array($this->lettres($parties[1]), $this->variantes($nom), true);
    }

    /**
     * Le nom complet, puis chacun de ses mots (sauf les particules : de, le, la...).
     *
     * @return list<string>
     */
    private function variantes(string $texte): array
    {
        $variantes = [$this->lettres($texte)];

        foreach (preg_split('/[\s\-\'’]+/u', $texte) ?: [] as $mot) {
            if (strlen($this->lettres($mot)) >= 3) {
                $variantes[] = $this->lettres($mot);
            }
        }

        return array_values(array_filter($variantes, static fn(string $v): bool => $v !== ''));
    }

    private function lettres(string $texte): string
    {
        $ascii = transliterator_transliterate('Any-Latin; Latin-ASCII; Lower()', $texte);

        return (string) preg_replace('/[^a-z]/', '', (string) $ascii);
    }
}
