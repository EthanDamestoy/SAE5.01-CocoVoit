<?php
/**
 * @var array<string, string>     $donnees
 * @var array<int|string, string> $erreurs
 */
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription - CocoVoit</title>
</head>
<body>
    <h1>Inscription</h1>
    <p>Inscription réservée aux adresses @etu.univ-lehavre.fr</p>

    <?php foreach ($erreurs as $erreur): ?>
        <p role="alert"><?= esc($erreur) ?></p>
    <?php endforeach ?>

    <form method="post" action="<?= site_url('inscription') ?>">
        <?= csrf_field() ?>
        <p><label>Nom <input name="nom" maxlength="50" required autofocus value="<?= esc($donnees['nom'] ?? '', 'attr') ?>"></label></p>
        <p><label>Prénom <input name="prenom" maxlength="50" required value="<?= esc($donnees['prenom'] ?? '', 'attr') ?>"></label></p>
        <p><label>Adresse universitaire <input type="email" name="email_univ" maxlength="100" required placeholder="prenom.nom@etu.univ-lehavre.fr" value="<?= esc($donnees['email_univ'] ?? '', 'attr') ?>"></label></p>
        <p>
            <label>Sexe
                <select name="sexe" required>
                    <option value="">Choisir</option>
                    <option value="F" <?= ($donnees['sexe'] ?? '') === 'F' ? 'selected' : '' ?>>Femme</option>
                    <option value="M" <?= ($donnees['sexe'] ?? '') === 'M' ? 'selected' : '' ?>>Homme</option>
                    <option value="N" <?= ($donnees['sexe'] ?? '') === 'N' ? 'selected' : '' ?>>Non précisé</option>
                </select>
            </label>
        </p>
        <p><label>Mot de passe <input type="password" name="mot_de_passe" minlength="10" required autocomplete="new-password" aria-describedby="aide-mdp"></label>
            <small id="aide-mdp">10 caractères minimum, avec une minuscule, une majuscule et un chiffre.</small></p>
        <p><label>Confirmation <input type="password" name="confirmation" minlength="10" required autocomplete="new-password"></label></p>
        <button>Recevoir mon code</button>
    </form>
    <script>
        // Préremplit le mail universitaire depuis prénom et nom, sans écraser une saisie manuelle
        const { nom, prenom, email_univ: mail } = document.querySelector('form').elements;
        let auto = mail.value === '';

        const normaliser = (texte) => texte.trim().toLowerCase()
            .replaceAll('œ', 'oe').replaceAll('æ', 'ae')
            .normalize('NFD').replace(/\p{M}/gu, '')
            .replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');

        const remplir = () => {
            if (! auto) {
                return;
            }

            const [p, n] = [normaliser(prenom.value), normaliser(nom.value)];
            mail.value = p !== '' && n !== '' ? `${p}.${n}@etu.univ-lehavre.fr` : '';
        };

        nom.addEventListener('input', remplir);
        prenom.addEventListener('input', remplir);
        mail.addEventListener('input', () => { auto = mail.value === ''; });
    </script>
</body>
</html>
