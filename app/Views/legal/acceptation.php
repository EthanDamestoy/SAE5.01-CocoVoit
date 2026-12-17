<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Conditions à accepter - CocoVoit</title>
</head>
<body>
    <h1>Avant de continuer</h1>
    <p>Pour utiliser CocoVoit, tu dois accepter ces deux documents.</p>

    <?php if (session('message') !== null): ?>
        <p role="status"><?= esc(session('message')) ?></p>
    <?php endif ?>

    <form method="post" action="<?= site_url('acceptation') ?>">
        <?= csrf_field() ?>
        <p><label><input type="checkbox" name="cgu" value="1" required> J'accepte les</label> <a href="<?= site_url('cgu') ?>" target="_blank">conditions générales d'utilisation</a></p>
        <p><label><input type="checkbox" name="confidentialite" value="1" required> J'accepte la</label> <a href="<?= site_url('confidentialite') ?>" target="_blank">politique de confidentialité</a></p>
        <button>Continuer</button>
    </form>

    <form method="post" action="<?= site_url('deconnexion') ?>">
        <?= csrf_field() ?>
        <button>Se déconnecter</button>
    </form>
</body>
</html>
