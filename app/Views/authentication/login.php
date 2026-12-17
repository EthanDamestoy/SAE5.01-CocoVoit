<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion - CocoVoit</title>
</head>
<body>
    <h1>Connexion</h1>

    <?php if (session('message') !== null): ?>
        <p role="status"><?= esc(session('message')) ?></p>
    <?php endif ?>

    <form method="post" action="<?= site_url('connexion') ?>">
        <?= csrf_field() ?>
        <p><label>Adresse universitaire <input type="email" name="email_univ" maxlength="100" required autofocus autocomplete="username"></label></p>
        <p><label>Mot de passe <input type="password" name="mot_de_passe" required autocomplete="current-password"></label></p>
        <button>Se connecter</button>
    </form>

    <p><a href="<?= site_url('inscription') ?>">Créer un compte</a></p>
</body>
</html>
