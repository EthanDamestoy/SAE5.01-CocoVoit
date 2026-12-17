<?php
helper('form');
$vehicule ??= null;
$action = $vehicule ? 'profil/vehicules/modifier/' . (int) $vehicule['id_vehicule'] : 'profil/vehicules/ajouter';
?>
<?= $this->extend('layouts/base_layout') ?>

<?= $this->section('content') ?>
<div class="d-lg-none">
    <?= view('profil/partials/_menu', ['actif' => 'vehicules']) ?>
</div>

<?= view('profil/partials/_entete', [
    'titre' => $vehicule ? 'Modifier le véhicule' : 'Ajouter un véhicule',
    'description' => 'Renseignez les informations du véhicule que vous utilisez pour vos trajets.',
]) ?>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header bg-white">
                <h2 class="h6 mb-0">Informations du véhicule</h2>
            </div>
            <div class="card-body">
                <?= form_open($action) ?>
                    <?= view('profil/partials/_form_vehicule_champs', ['vehicule' => $vehicule ?? [], 'prefix' => 'vehicule-form']) ?>
                    <div class="mt-4">
                        <button class="btn btn-primary" type="submit">Enregistrer</button>
                        <a class="btn btn-outline-secondary" href="<?= site_url('profil/vehicules') ?>">Annuler</a>
                    </div>
                <?= form_close() ?>
            </div>
        </div>
    </div>
    <aside class="col-lg-4">
        <div class="card h-100">
            <div class="card-header bg-white">
                <h2 class="h6 mb-0">Informations demandées</h2>
            </div>
            <ul class="list-group list-group-flush">
                <li class="list-group-item"><i class="bi bi-car-front me-2 text-body-secondary" aria-hidden="true"></i>Marque et modèle</li>
                <li class="list-group-item"><i class="bi bi-palette me-2 text-body-secondary" aria-hidden="true"></i>Couleur du véhicule</li>
                <li class="list-group-item"><i class="bi bi-people me-2 text-body-secondary" aria-hidden="true"></i>Nombre de places passagers</li>
            </ul>
        </div>
    </aside>
</div>
<?= $this->endSection() ?>
