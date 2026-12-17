<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $this->renderSection('titre') ?> - Cocovoit</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= base_url('css/covoit.css') ?>" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container-fluid">
    <div class="row min-vh-100">
        <section class="auth-illustration sticky-lg-top z-0 text-white px-3 pt-3 pb-5 p-lg-4 col-lg-7 col-xl-8 d-flex flex-column justify-content-center align-items-center text-center">
            <div class="fw-bold d-flex d-lg-none align-items-center gap-2 mb-3 fs-5">
                <img src="<?= base_url('img/favicon.svg') ?>" alt="Logo Cocovoit" width="64" height="64"> Cocovoit
            </div>
            <h2 class="fs-2 fw-semibold mb-2">Partage tes trajets vers l'<span class="text-warning">IUT</span></h2>
            <p class="fs-5 fw-light mb-3 mb-lg-4">Moins de voitures, plus de rencontres.</p>
            <div class="auth-rond bg-white bg-opacity-25 rounded-circle p-2 p-lg-4 w-100 d-flex align-items-center justify-content-center">
                <img src="<?= base_url('img/ville.svg') ?>" alt="" class="img-fluid">
            </div>
        </section>

        <main class="auth-panneau bg-white position-relative col-lg-5 col-xl-4 d-flex flex-column justify-content-lg-center px-4 px-xl-5 py-4 py-lg-5 shadow-sm">
            <div class="fw-bold text-primary d-none d-lg-flex align-items-center gap-2 mb-4 fs-5">
                <img src="<?= base_url('img/favicon.svg') ?>" alt="Logo Cocovoit" width="64" height="64"> Cocovoit
            </div>

            <?= $this->renderSection('content') ?>
        </main>
    </div>
</div>

<?= view('layouts/partials/_notifications', ['erreurs' => $erreurs ?? []]) ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= base_url('js/covoit.js') ?>"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
