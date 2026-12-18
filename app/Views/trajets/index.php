<?= $this->extend('layouts/base_layout') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
    <?= view('profil/partials/_entete', [
        'titre'       => 'Mes trajets',
        'description' => 'Les trajets que tu conduis et ceux que tu as réservés.',
    ]) ?>
    <a class="btn btn-primary" href="<?= site_url('trajets/nouveau') ?>">
        <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Proposer un trajet
    </a>
</div>

<section class="mb-5" aria-labelledby="titre-a-venir">
    <h2 class="h5 mb-3" id="titre-a-venir">À venir <span class="badge text-bg-light border"><?= count($aVenir) ?></span></h2>

    <?php if ($aVenir === []): ?>
        <div class="card">
            <div class="card-body text-center text-body-secondary py-5">
                <i class="bi bi-car-front fs-1" aria-hidden="true"></i>
                <p class="mb-0 mt-2">Aucun trajet prévu.</p>
            </div>
        </div>
    <?php else: ?>
        <div class="row row-cols-1 row-cols-xl-2 g-3">
            <?php foreach ($aVenir as $trajet): ?>
                <div class="col"><?= view('trajets/partials/_carte', ['trajet' => $trajet, 'idUser' => $idUser]) ?></div>
            <?php endforeach ?>
        </div>
    <?php endif ?>
</section>

<?php if ($passes !== []): ?>
    <section aria-labelledby="titre-passes">
        <h2 class="h5 mb-3" id="titre-passes">Passés et annulés <span class="badge text-bg-light border"><?= count($passes) ?></span></h2>
        <div class="row row-cols-1 row-cols-xl-2 g-3 opacity-75">
            <?php foreach ($passes as $trajet): ?>
                <div class="col"><?= view('trajets/partials/_carte', ['trajet' => $trajet, 'idUser' => $idUser]) ?></div>
            <?php endforeach ?>
        </div>
    </section>
<?php endif ?>
<?= $this->endSection() ?>
