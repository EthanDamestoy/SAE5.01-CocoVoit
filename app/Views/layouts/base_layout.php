<?php
$pageAccueil = url_is('/');
$pageTrajets = url_is('trajets*');
$pageProfil  = url_is('profil*');

$ongletProfil = match (true) {
    url_is('profil/vehicules*') => 'vehicules',
    url_is('profil/avis*')      => 'avis',
    url_is('profil/compte*'),
    url_is('profil/mot-de-passe*') => 'compte',
    default                     => 'profil',
};

$utilisateur = (array) session('utilisateur');

$prenom = trim($utilisateur['prenom'] ?? '');
$nom    = trim($utilisateur['nom'] ?? '');
$photo  = $utilisateur['photo'] ?? '';

$nomAffiche = trim("$prenom $nom") ?: 'Mon profil';
$initiales  = mb_strtoupper(mb_substr($prenom, 0, 1) . mb_substr($nom, 0, 1)) ?: '?';
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($titre ?? 'Covoit IUT') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= base_url('css/covoit.css') ?>" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container-fluid">
    <div class="row min-vh-100">
        <aside class="col-lg-3 col-xl-2 d-none d-lg-flex flex-column bg-white border-end p-3 position-sticky top-0 vh-100" aria-label="Navigation principale">
            <a class="navbar-brand fw-bold text-primary d-flex align-items-center gap-2 border-bottom pb-3 mb-3" href="<?= site_url('/') ?>">
                <i class="bi bi-car-front-fill" aria-hidden="true"></i>Covoit IUT
            </a>
            <nav class="nav nav-pills flex-column gap-1" aria-label="Navigation générale">
                <a class="nav-link d-flex align-items-center gap-2<?= $pageAccueil ? ' active' : ' text-body-secondary' ?>" href="<?= site_url('/') ?>"<?= $pageAccueil ? ' aria-current="page"' : '' ?>>
                    <i class="bi bi-house" aria-hidden="true"></i>Accueil
                </a>
                <a class="nav-link d-flex align-items-center gap-2<?= $pageTrajets ? ' active' : ' text-body-secondary' ?>" href="<?= site_url('trajets') ?>"<?= $pageTrajets ? ' aria-current="page"' : '' ?>>
                    <i class="bi bi-list-ul" aria-hidden="true"></i>Mes trajets
                </a>
            </nav>
            <div class="mt-auto pt-3 border-top">
                <div class="dropup">
                    <button class="btn btn-link d-flex align-items-center gap-2 text-body text-decoration-none text-start w-100 p-0 dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <?php if ($photo): ?>
                            <img src="<?= esc($photo, 'attr') ?>" alt="" width="40" height="40" class="rounded-circle object-fit-cover border flex-shrink-0">
                        <?php else: ?>
                            <span class="rounded-circle bg-light text-primary fw-bold d-inline-flex align-items-center justify-content-center flex-shrink-0 px-2 py-2">
                                <?= esc($initiales) ?>
                            </span>
                        <?php endif ?>
                        <span class="overflow-hidden">
                            <span class="d-block fw-semibold text-truncate"><?= esc($nomAffiche) ?></span>
                            <small class="text-body-secondary">Mon compte</small>
                        </span>
                    </button>
                    <ul class="dropdown-menu w-100 shadow-sm">
                        <?php foreach ([
                            'profil'    => ['profil', 'Mon profil', 'bi-person'],
                            'vehicules' => ['profil/vehicules', 'Mes véhicules', 'bi-car-front'],
                            'avis'      => ['profil/avis', 'Mes avis', 'bi-star'],
                            'compte'    => ['profil/compte', 'Compte', 'bi-gear'],
                        ] as $cle => [$url, $libelle, $icone]): ?>
                            <?php $actifMenu = $pageProfil && $ongletProfil === $cle ?>
                            <li>
                                <a class="dropdown-item d-flex align-items-center gap-2<?= $actifMenu ? ' active' : '' ?>" href="<?= site_url($url) ?>"<?= $actifMenu ? ' aria-current="page"' : '' ?>>
                                    <i class="bi <?= esc($icone, 'attr') ?>" aria-hidden="true"></i><?= esc($libelle) ?>
                                </a>
                            </li>
                        <?php endforeach ?>
                    </ul>
                </div>
                <form action="<?= site_url('deconnexion') ?>" method="post" class="mt-2">
                    <?= csrf_field() ?>
                    <button class="btn btn-link text-body-secondary d-flex align-items-center gap-2 px-2 text-decoration-none w-100" type="submit">
                        <i class="bi bi-box-arrow-right" aria-hidden="true"></i>Déconnexion
                    </button>
                </form>
            </div>
        </aside>

        <main class="col-12 col-lg-9 col-xl-10 px-3 px-lg-4 py-4">
            <nav class="navbar navbar-expand-lg navbar-dark bg-primary d-lg-none mb-4" aria-label="Navigation principale">
                <a class="navbar-brand fw-bold" href="<?= site_url('/') ?>">Covoit IUT</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav-mobile" aria-controls="nav-mobile" aria-expanded="false" aria-label="Menu">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="nav-mobile">
                    <ul class="navbar-nav me-auto">
                        <li class="nav-item"><a class="nav-link<?= $pageAccueil ? ' active' : '' ?>" href="<?= site_url('/') ?>">Accueil</a></li>
                        <li class="nav-item"><a class="nav-link<?= $pageTrajets ? ' active' : '' ?>" href="<?= site_url('trajets') ?>">Mes trajets</a></li>
                        <li class="nav-item"><a class="nav-link<?= $pageProfil ? ' active' : '' ?>" href="<?= site_url('profil') ?>">Mon profil</a></li>
                    </ul>
                    <form action="<?= site_url('deconnexion') ?>" method="post" class="mt-2 mt-lg-0">
                        <?= csrf_field() ?>
                        <button class="btn btn-outline-light btn-sm" type="submit">Déconnexion</button>
                    </form>
                </div>
            </nav>

            <?php foreach (['success' => 'success', 'error' => 'danger'] as $cle => $type): ?>
                <?php if ($message = session()->getFlashdata($cle)): ?>
                    <div class="alert alert-<?= $type ?>"><?= esc($message) ?></div>
                <?php endif ?>
            <?php endforeach ?>
            <?php if ($erreurs = session()->getFlashdata('errors')): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php foreach ((array) $erreurs as $erreur): ?>
                            <li><?= esc($erreur) ?></li>
                        <?php endforeach ?>
                    </ul>
                </div>
            <?php endif ?>

            <?= $this->renderSection('content') ?>
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
