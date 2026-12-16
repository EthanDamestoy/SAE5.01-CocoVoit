<?php
$vehicules = is_array($vehicules ?? null) ? $vehicules : [];
helper('form');
?>
<?= $this->extend('layouts/base_layout') ?>

<?= $this->section('titre') ?>Mes véhicules<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="px-3 px-lg-5 py-4">
    <a class="ci-lien-retour" href="<?= esc(site_url('profil'), 'attr') ?>"><i class="bi bi-arrow-left" aria-hidden="true"></i>Mon profil</a>

    <div class="d-flex flex-wrap align-items-center gap-3 mt-3 mb-4">
        <h1 class="h3 mb-0 me-auto">Mes véhicules</h1>
        <a class="btn btn-primary d-inline-flex align-items-center gap-2" href="<?= esc(site_url('profil/vehicules/ajouter'), 'attr') ?>">
            <i class="bi bi-plus-lg" aria-hidden="true"></i>Ajouter un véhicule
        </a>
    </div>

    <?php if ($vehicules === []): ?>
        <div class="card">
            <div class="card-body text-center py-5">
                <span class="ci-vehicule-icone mx-auto mb-3" aria-hidden="true"><?= view('profil/partials/_icone', ['nom' => 'voiture'], ['saveData' => false]) ?></span>
                <p class="fw-bold mb-1">Aucun véhicule enregistré</p>
                <p class="text-body-secondary small mb-0">Ajoute ton véhicule pour pouvoir proposer des trajets.</p>
            </div>
        </div>
    <?php else: ?>
        <ul class="row g-3 list-unstyled mb-0">
            <?php foreach ($vehicules as $v): ?>
                <?php
                $v           = (array) $v;
                $id          = (string) ($v['id'] ?? '');
                $description = trim(($v['marque'] ?? '') . ' ' . ($v['modele'] ?? ''));
                ?>
                <li class="col-lg-6 col-xxl-4">
                    <article class="card h-100">
                        <div class="card-body d-flex flex-column gap-3">
                            <?= view('profil/partials/_vehicule', ['vehicule' => $v, 'libelle' => 'Véhicule', 'urlModifier' => null, 'libelleModifier' => null], ['saveData' => false]) ?>
                            <div class="d-flex gap-2 mt-auto">
                                <a class="btn btn-outline-primary btn-sm flex-fill" href="<?= esc(site_url('profil/vehicules/modifier/' . $id), 'attr') ?>">
                                    Modifier<span class="visually-hidden"> <?= esc($description) ?></span>
                                </a>
                                <button type="button" class="btn btn-outline-danger btn-sm flex-fill"
                                        data-bs-toggle="modal" data-bs-target="#modale-suppression-vehicule"
                                        data-ci-action="<?= esc(site_url('profil/vehicules/supprimer/' . $id), 'attr') ?>"
                                        data-ci-nom="<?= esc($description, 'attr') ?>">
                                    Supprimer<span class="visually-hidden"> <?= esc($description) ?></span>
                                </button>
                            </div>
                        </div>
                    </article>
                </li>
            <?php endforeach ?>
        </ul>
    <?php endif ?>
</div>

<div class="modal fade" id="modale-suppression-vehicule" tabindex="-1" aria-labelledby="titre-suppression-vehicule" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content text-center">
            <?= form_open('profil/vehicules/supprimer', ['data-ci-form-suppression' => '']) ?>
                <div class="modal-body pb-0">
                    <span class="ci-modale-icone mx-auto mb-3" aria-hidden="true"><i class="bi bi-trash"></i></span>
                    <h2 class="modal-title fs-5" id="titre-suppression-vehicule">Supprimer ce véhicule ?</h2>
                    <p class="text-body-secondary small mt-2 mb-0" data-ci-nom-cible>Il ne sera plus proposé pour tes prochains trajets.</p>
                </div>
                <div class="modal-footer flex-nowrap gap-2 pt-4">
                    <button type="button" class="btn btn-outline-primary w-50" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-danger w-50">Supprimer</button>
                </div>
            <?= form_close() ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
