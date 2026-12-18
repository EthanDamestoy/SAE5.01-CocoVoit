<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Accueil - CocoVoit</title>
</head>
<body>
    <h1>CocoVoit</h1>
    <p><a href="<?= site_url('trajets') ?>">Voir les trajets</a></p>

    <form method="post" action="<?= site_url('deconnexion') ?>" data-confirmation="<?= esc(lang('Connexion.deconnexionConfirmation'), 'attr') ?>">
        <?= csrf_field() ?>
        <button>Se déconnecter</button>
    </form>

    <script src="<?= base_url('js/covoit.js') ?>"></script>
</body>
</html>
