<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Vérification - CocoVoit</title>
</head>
<body>
    <h1>Vérifie ton adresse</h1>

    <?php if (session('message') !== null): ?>
        <p role="status"><?= esc(session('message')) ?></p>
    <?php endif ?>

    <form method="post" action="<?= site_url('inscription/code') ?>">
        <?= csrf_field() ?>
        <p><label>Code à 6 chiffres <input name="code" inputmode="numeric" maxlength="6" required autofocus autocomplete="one-time-code"></label></p>
        <button>Valider</button>
    </form>

    <form method="post" action="<?= site_url('inscription/renvoyer') ?>">
        <?= csrf_field() ?>
        <button>Renvoyer un code</button>
    </form>
</body>
</html>
