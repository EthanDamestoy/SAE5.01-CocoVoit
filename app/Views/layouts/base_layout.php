<?php
helper('url');

$liens = ($liens ?? []) + [
    'accueil'   => site_url('/'),
    'proposer'  => site_url('trajets/proposer'),
    'recherche' => site_url('recherche'),
    'messages'  => site_url('messages'),
    'trajets'   => site_url('mes-trajets'),
    'profil'    => site_url('profil'),
    'compte'    => site_url('profil/compte'),
    'connexion' => site_url('connexion'),
];

$session             = session();
$utilisateurConnecte = $utilisateurConnecte ?? $session->get('utilisateur');
$nbMessagesNonLus    = (int) ($nbMessagesNonLus ?? 0);

if (! isset($pageActive)) {
    $chemin     = trim(uri_string(), '/');
    $pageActive = match (true) {
        str_starts_with($chemin, 'profil/compte'), str_starts_with($chemin, 'profil/mot-de-passe') => 'compte',
        str_starts_with($chemin, 'profil')                                                         => 'profil',
        str_starts_with($chemin, 'messages')                                                       => 'messages',
        str_starts_with($chemin, 'mes-trajets')                                                    => 'trajets',
        str_starts_with($chemin, 'recherche')                                                      => 'recherche',
        default                                                                                    => null,
    };
}

$navigation = [
    'recherche' => ['libelle' => 'Recherche', 'icone' => 'bi-search'],
    'messages'  => ['libelle' => 'Messages', 'icone' => 'bi-chat'],
    'trajets'   => ['libelle' => 'Mes trajets', 'icone' => 'bi-list'],
];

$flashs = [];
foreach (['success' => 'success', 'message' => 'success', 'error' => 'danger', 'erreur' => 'danger', 'warning' => 'warning', 'info' => 'info'] as $cle => $type) {
    $contenu = $session->getFlashdata($cle);
    if (is_string($contenu) && $contenu !== '') {
        $flashs[] = ['type' => $type, 'texte' => $contenu];
    }
}
$erreursFlash = $session->getFlashdata('errors');
$erreursFlash = is_array($erreursFlash) ? $erreursFlash : [];

$initialesConnecte = '';
$nomConnecte       = '';
if (is_array($utilisateurConnecte)) {
    $prenomConnecte    = trim((string) ($utilisateurConnecte['prenom'] ?? ''));
    $nomFamille        = trim((string) ($utilisateurConnecte['nom'] ?? ''));
    $nomConnecte       = trim($prenomConnecte . ' ' . $nomFamille);
    $initialesConnecte = mb_strtoupper(mb_substr($prenomConnecte, 0, 1) . mb_substr($nomFamille, 0, 1));
}
$profilActif = in_array($pageActive, ['profil', 'compte'], true);

ob_start();
$sectionTitre = (string) $this->renderSection('titre');
$sectionTitre = trim(ob_get_clean() . $sectionTitre);
$titrePage    = $sectionTitre !== '' ? $sectionTitre . ' · Covoit IUT' : esc($titre ?? $title ?? 'Covoit IUT');
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $titrePage ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet"
          integrity="sha384-XGjxtQfXaH2tnPFa9x+ruJTuLE3Aa6LhHSWRr1XeTyhezb4abCG4ccI5AkVDxqC+" crossorigin="anonymous">

    <link href="<?= esc(base_url('css/covoit.css'), 'attr') ?>" rel="stylesheet">
    <link href="<?= esc(base_url('css/profil.css'), 'attr') ?>" rel="stylesheet">

    <?= $this->renderSection('styles') ?>
</head>
<body>
<a class="visually-hidden-focusable position-absolute top-0 start-0 m-2 btn btn-primary" href="#contenu">Aller au contenu</a>

<div class="ci-app">
    <aside class="ci-sidebar d-none d-lg-flex flex-column" aria-label="Navigation principale">
        <a class="ci-logo mb-4" href="<?= esc($liens['accueil'], 'attr') ?>">
            <span class="ci-logo-icone" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" focusable="false">
                    <path d="M7.08 15a2.08 2.08 0 1 1-4.16 0 2.08 2.08 0 0 1 4.16 0ZM17.08 5a2.08 2.08 0 1 1-4.16 0 2.08 2.08 0 0 1 4.16 0Z"/>
                    <path d="M7.08 15h5.42a2.92 2.92 0 0 0 0-5.83h-5a2.92 2.92 0 0 1 0-5.84h5.42"/>
                </svg>
            </span>
            Covoit IUT
        </a>

        <a class="btn btn-primary btn-lg w-100 d-flex align-items-center justify-content-center gap-2 mb-4" href="<?= esc($liens['proposer'], 'attr') ?>">
            <i class="bi bi-plus-lg" aria-hidden="true"></i> Proposer un trajet
        </a>

        <nav>
            <ul class="nav flex-column gap-1">
                <?php foreach ($navigation as $cle => $item): ?>
                    <li class="nav-item">
                        <a class="ci-nav-lien<?= $pageActive === $cle ? ' active' : '' ?>" href="<?= esc($liens[$cle], 'attr') ?>"
                            <?= $pageActive === $cle ? 'aria-current="page"' : '' ?>>
                            <i class="bi <?= esc($item['icone'], 'attr') ?>" aria-hidden="true"></i>
                            <span><?= esc($item['libelle']) ?></span>
                            <?php if ($cle === 'messages' && $nbMessagesNonLus > 0): ?>
                                <span class="ci-pastille"><?= esc((string) $nbMessagesNonLus) ?><span class="visually-hidden"> non lus</span></span>
                            <?php endif ?>
                        </a>
                    </li>
                <?php endforeach ?>
            </ul>
        </nav>

        <div class="mt-auto">
            <?php if (is_array($utilisateurConnecte)): ?>
                <div class="dropup">
                    <button type="button" class="ci-utilisateur<?= $profilActif ? ' active' : '' ?>"
                            data-bs-toggle="dropdown" aria-expanded="false">
                        <span class="ci-utilisateur-avatar" aria-hidden="true">
                            <?php if (! empty($utilisateurConnecte['photo'])): ?>
                                <img src="<?= esc($utilisateurConnecte['photo'], 'attr') ?>" alt="">
                            <?php else: ?>
                                <?= esc($initialesConnecte) ?>
                            <?php endif ?>
                        </span>
                        <span class="d-flex flex-column lh-sm overflow-hidden flex-grow-1">
                            <span class="fw-bold small text-truncate"><?= esc($nomConnecte) ?></span>
                            <span class="text-body-secondary ci-texte-xs">Mon compte</span>
                        </span>
                        <i class="bi bi-chevron-right small" aria-hidden="true"></i>
                    </button>
                    <ul class="dropdown-menu w-100">
                        <li><a class="dropdown-item<?= $pageActive === 'profil' ? ' active' : '' ?>" href="<?= esc($liens['profil'], 'attr') ?>"><i class="bi bi-person" aria-hidden="true"></i> Mon profil</a></li>
                        <li><a class="dropdown-item<?= $pageActive === 'compte' ? ' active' : '' ?>" href="<?= esc($liens['compte'], 'attr') ?>"><i class="bi bi-person-vcard" aria-hidden="true"></i> Mon compte</a></li>
                    </ul>
                </div>
            <?php else: ?>
                <a class="btn btn-outline-primary w-100" href="<?= esc($liens['connexion'], 'attr') ?>">Se connecter</a>
            <?php endif ?>
        </div>
    </aside>

    <main class="ci-main" id="contenu" tabindex="-1">
        <?php if ($flashs !== [] || $erreursFlash !== []): ?>
            <div class="ci-flash">
                <?php foreach ($flashs as $flash): ?>
                    <div class="alert alert-<?= esc($flash['type'], 'attr') ?> alert-dismissible fade show" role="<?= $flash['type'] === 'danger' ? 'alert' : 'status' ?>">
                        <?= esc($flash['texte']) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer le message"></button>
                    </div>
                <?php endforeach ?>
                <?php if ($erreursFlash !== []): ?>
                    <div class="alert alert-danger" role="alert">
                        <p class="mb-1">Le formulaire contient des erreurs :</p>
                        <ul class="mb-0">
                            <?php foreach ($erreursFlash as $erreur): ?>
                                <li><?= esc((string) $erreur) ?></li>
                            <?php endforeach ?>
                        </ul>
                    </div>
                <?php endif ?>
            </div>
        <?php endif ?>

        <?= $this->renderSection('content') ?>
    </main>
</div>

<nav class="ci-tabbar d-lg-none" aria-label="Navigation principale">
    <a class="ci-tab<?= $pageActive === 'recherche' ? ' active' : '' ?>" href="<?= esc($liens['recherche'], 'attr') ?>" <?= $pageActive === 'recherche' ? 'aria-current="page"' : '' ?>>
        <i class="bi bi-search" aria-hidden="true"></i>Recherche
    </a>
    <a class="ci-tab position-relative<?= $pageActive === 'messages' ? ' active' : '' ?>" href="<?= esc($liens['messages'], 'attr') ?>" <?= $pageActive === 'messages' ? 'aria-current="page"' : '' ?>>
        <i class="bi bi-chat" aria-hidden="true"></i>Messages
        <?php if ($nbMessagesNonLus > 0): ?>
            <span class="position-absolute top-0 start-50 badge rounded-pill bg-primary ms-2"><?= esc((string) $nbMessagesNonLus) ?><span class="visually-hidden"> non lus</span></span>
        <?php endif ?>
    </a>
    <a class="ci-tab-proposer" href="<?= esc($liens['proposer'], 'attr') ?>" aria-label="Proposer un trajet">
        <i class="bi bi-plus-lg" aria-hidden="true"></i>
    </a>
    <a class="ci-tab<?= $pageActive === 'trajets' ? ' active' : '' ?>" href="<?= esc($liens['trajets'], 'attr') ?>" <?= $pageActive === 'trajets' ? 'aria-current="page"' : '' ?>>
        <i class="bi bi-list" aria-hidden="true"></i>Mes trajets
    </a>
    <a class="ci-tab<?= $profilActif ? ' active' : '' ?>" href="<?= esc($liens['profil'], 'attr') ?>" <?= $profilActif ? 'aria-current="page"' : '' ?>>
        <i class="bi bi-person" aria-hidden="true"></i>Profil
    </a>
</nav>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
<script src="<?= esc(base_url('js/profil.js'), 'attr') ?>"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
