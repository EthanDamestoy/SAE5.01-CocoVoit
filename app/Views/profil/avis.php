<?php
$avisRecus   = is_array($avisRecus ?? null) ? $avisRecus : [];
$avisDonnes  = is_array($avisDonnes ?? null) ? $avisDonnes : [];
$ongletActif = ($ongletActif ?? 'recus') === 'donnes' ? 'donnes' : 'recus';
$note        = $stats['note_moyenne'] ?? null;

$onglets = [
    'recus'  => ['libelle' => 'Reçus', 'avis' => $avisRecus, 'sens' => 'recu'],
    'donnes' => ['libelle' => 'Donnés', 'avis' => $avisDonnes, 'sens' => 'donne'],
];
?>
<?= $this->extend('layouts/base_layout') ?>

<?= $this->section('titre') ?>Mes avis<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="px-3 px-lg-5 py-4">
    <a class="ci-lien-retour" href="<?= esc(site_url('profil'), 'attr') ?>"><i class="bi bi-arrow-left" aria-hidden="true"></i>Mon profil</a>

    <div class="d-flex flex-wrap align-items-end gap-3 mt-3 mb-4">
        <h1 class="h3 mb-0 me-auto">Mes avis</h1>
        <?php if ($note !== null): ?>
            <p class="d-flex align-items-center gap-2 mb-0">
                <span class="ci-stat-valeur"><?= esc(number_format((float) $note, 1, ',', ' ')) ?></span>
                <?= view('profil/partials/_etoiles', ['note' => $note], ['saveData' => false]) ?>
                <span class="ci-stat-libelle">note moyenne</span>
            </p>
        <?php endif ?>
    </div>

    <ul class="nav ci-onglets mb-3" role="tablist">
        <?php foreach ($onglets as $cle => $onglet): ?>
            <li class="nav-item flex-fill flex-lg-grow-0" role="presentation">
                <button type="button" class="nav-link<?= $cle === $ongletActif ? ' active' : '' ?>" id="onglet-<?= esc($cle, 'attr') ?>"
                        data-bs-toggle="tab" data-bs-target="#panneau-<?= esc($cle, 'attr') ?>" role="tab"
                        aria-controls="panneau-<?= esc($cle, 'attr') ?>" aria-selected="<?= $cle === $ongletActif ? 'true' : 'false' ?>">
                    <?= esc($onglet['libelle']) ?>
                    <span class="badge rounded-pill <?= $cle === $ongletActif ? 'bg-white text-primary' : 'bg-body-secondary text-body' ?>"><?= count($onglet['avis']) ?></span>
                </button>
            </li>
        <?php endforeach ?>
    </ul>

    <div class="tab-content">
        <?php foreach ($onglets as $cle => $onglet): ?>
            <section class="tab-pane fade<?= $cle === $ongletActif ? ' show active' : '' ?>" id="panneau-<?= esc($cle, 'attr') ?>"
                     role="tabpanel" aria-labelledby="onglet-<?= esc($cle, 'attr') ?>" tabindex="0">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-baseline gap-2 mb-2">
                            <h2 class="ci-carte-titre">Avis <?= esc(mb_strtolower($onglet['libelle'])) ?></h2>
                            <span class="text-body-secondary small"><?= count($onglet['avis']) ?> avis</span>
                        </div>
                        <?= view('profil/partials/_liste_avis', ['avis' => $onglet['avis'], 'sens' => $onglet['sens'], 'afficherDate' => true, 'limite' => null, 'idListe' => 'avis-' . $cle, 'messageVide' => null], ['saveData' => false]) ?>
                    </div>
                </div>
            </section>
        <?php endforeach ?>
    </div>
</div>
<?= $this->endSection() ?>
