<?php
use App\Constantes\CleSession;
use App\Constantes\Notif;

$pageRecherche = url_is('recherche*');
$pageTrajets = url_is('trajets*');
$pageMessages = url_is('messages*');
$pageProfil  = url_is('profil*');

$utilisateur = (array) session(CleSession::UTILISATEUR);

$nomAffiche = trim(($utilisateur['prenom'] ?? '') . ' ' . ($utilisateur['nom'] ?? '')) ?: 'Mon profil';
?>
<!doctype html>
<html lang="fr">
<head>
    <?= view('layouts/partials/_head') ?>
    <title><?= esc($titre ?? 'Cocovoit') ?></title>
    <?= $this->renderSection('head') ?>
</head>
<body class="bg-light" data-modal-ouverte="<?= esc((string) session()->getFlashdata(Notif::MODAL), 'attr') ?>">
<div class="container-fluid">
    <div class="row min-vh-100">
        <aside class="col-lg-3 col-xl-2 d-none d-lg-flex flex-column bg-white border-end p-3 position-sticky top-0 vh-100" aria-label="Navigation principale">
            <a class="navbar-brand fw-bold text-primary d-flex align-items-center gap-2 border-bottom pb-3 mb-3" href="<?= site_url('/') ?>">
                <img src="<?= base_url('img/favicon.svg') ?>" alt="Logo de Cocovoit"> Cocovoit
            </a>
            <a class="btn btn-primary d-flex align-items-center justify-content-center gap-2 mb-3" href="<?= site_url('trajets/nouveau') ?>">
                <i class="bi bi-plus-lg" aria-hidden="true"></i>Proposer un trajet
            </a>
            <nav class="nav nav-pills flex-column gap-1" aria-label="Navigation générale">
                <a class="nav-link d-flex align-items-center gap-2<?= $pageRecherche ? ' active' : ' text-body-secondary' ?>" href="<?= site_url('recherche') ?>"<?= $pageRecherche ? ' aria-current="page"' : '' ?>>
                    <i class="bi bi-search" aria-hidden="true"></i>Recherche
                </a>
                <a class="nav-link d-flex align-items-center gap-2<?= $pageTrajets ? ' active' : ' text-body-secondary' ?>" href="<?= site_url('trajets') ?>"<?= $pageTrajets ? ' aria-current="page"' : '' ?>>
                    <i class="bi bi-list-ul" aria-hidden="true"></i>Mes trajets
                </a>
                <a class="nav-link d-flex align-items-center gap-2<?= $pageMessages ? ' active' : ' text-body-secondary' ?>" href="<?= site_url('messages') ?>"<?= $pageMessages ? ' aria-current="page"' : '' ?>>
                    <i class="bi bi-chat-dots" aria-hidden="true"></i>Messages
                </a>
            </nav>
            <div class="mt-auto pt-3 border-top">
                <a class="d-flex align-items-center gap-2 text-body text-decoration-none" href="<?= site_url('profil') ?>"<?= $pageProfil ? ' aria-current="page"' : '' ?>>
                    <?= view('profil/partials/_avatar', ['personne' => $utilisateur, 'taille' => 40]) ?>
                    <span class="overflow-hidden">
                        <span class="d-block fw-semibold text-truncate"><?= esc($nomAffiche) ?></span>
                        <small class="text-body-secondary">Mon profil</small>
                    </span>
                </a>
            </div>
        </aside>

        <main class="col-12 col-lg-9 col-xl-10 <?= empty($pleinEcran) ? 'px-3 px-lg-4 py-4' : 'p-0 d-flex flex-column' ?>">
            <nav class="navbar navbar-expand-lg navbar-dark bg-primary d-lg-none <?= empty($pleinEcran) ? 'mb-4 rounded-3' : 'rounded-0' ?> px-3" aria-label="Navigation principale">
                <a class="navbar-brand fw-bold" href="<?= site_url('/') ?>">Cocovoit</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav-mobile" aria-controls="nav-mobile" aria-expanded="false" aria-label="Menu">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="nav-mobile">
                    <ul class="navbar-nav me-auto">
                        <li class="nav-item"><a class="nav-link<?= $pageRecherche ? ' active' : '' ?>" href="<?= site_url('recherche') ?>">Recherche</a></li>
                        <li class="nav-item"><a class="nav-link<?= $pageTrajets ? ' active' : '' ?>" href="<?= site_url('trajets') ?>">Mes trajets</a></li>
                        <li class="nav-item"><a class="nav-link<?= $pageMessages ? ' active' : '' ?>" href="<?= site_url('messages') ?>">Messages</a></li>
                        <li class="nav-item"><a class="nav-link<?= $pageProfil ? ' active' : '' ?>" href="<?= site_url('profil') ?>">Mon profil</a></li>
                    </ul>
                </div>
            </nav>

            <?= $this->renderSection('content') ?>
        </main>
    </div>
</div>

<?= view('layouts/partials/_notifications', ['erreurs' => $erreurs ?? []]) ?>

<?= view('layouts/partials/_scripts') ?>
<?= $this->renderSection('scripts') ?>
</body>
</html>
