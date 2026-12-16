<?php helper('form') ?>
<?= $this->extend('layouts/base_layout') ?>

<?= $this->section('content') ?>
<div class="d-lg-none">
    <?= view('profil/partials/_menu', ['actif' => 'vehicules']) ?>
</div>

<?= view('profil/partials/_entete', [
    'titre' => 'Mes véhicules',
    'description' => 'Gérez les véhicules utilisés pour vos trajets.',
    'actionModalTarget' => empty($vehicules) ? null : '#vehicule-ajouter',
    'actionLabel' => 'Ajouter un véhicule',
]) ?>

<?php if (empty($vehicules)): ?>
    <div class="card">
        <div class="card-body text-center py-5">
            <i class="bi bi-car-front text-primary display-5" aria-hidden="true"></i>
            <h2 class="h5 mt-3">Aucun véhicule enregistré</h2>
            <p class="text-body-secondary mb-4">Ajoutez votre voiture pour pouvoir la sélectionner lors de la publication d’un trajet.</p>
            <button class="btn btn-primary" type="button" data-bs-toggle="modal" data-bs-target="#vehicule-ajouter">
                <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Ajouter mon premier véhicule
            </button>
        </div>
    </div>
<?php else: ?>
    <div class="card">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h2 class="h6 mb-0">Véhicules enregistrés</h2>
            <span class="badge text-bg-light border"><?= count($vehicules) ?> véhicule<?= count($vehicules) > 1 ? 's' : '' ?></span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr><th>Véhicule</th><th>Couleur</th><th>Places</th><th><span class="visually-hidden">Actions</span></th></tr>
                </thead>
                <tbody>
                    <?php foreach ($vehicules as $v): ?>
                        <tr>
                            <td>
                                <span class="d-flex align-items-center gap-2 fw-semibold">
                                    <i class="bi bi-car-front text-primary" aria-hidden="true"></i>
                                    <?= esc($v['marque'] . ' ' . $v['modele']) ?>
                                </span>
                            </td>
                            <td><?= esc($v['couleur']) ?></td>
                            <td><?= (int) $v['nb_places'] ?></td>
                            <td class="text-end text-nowrap">
                                <button class="btn btn-sm btn-outline-primary" type="button" data-bs-toggle="modal" data-bs-target="#vehicule-modifier-<?= (int) $v['id_vehicule'] ?>" aria-label="Modifier <?= esc($v['marque'] . ' ' . $v['modele'], 'attr') ?>">Modifier</button>
                                <?= form_open('profil/vehicules/supprimer/' . (int) $v['id_vehicule'], ['class' => 'd-inline', 'onsubmit' => "return confirm('Supprimer ce véhicule ?')"]) ?>
                                    <button class="btn btn-sm btn-outline-danger" type="submit">Supprimer</button>
                                <?= form_close() ?>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php foreach ($vehicules as $v): ?>
        <?php $idVehicule = (int) $v['id_vehicule'] ?>
        <div class="modal fade" id="vehicule-modifier-<?= $idVehicule ?>" tabindex="-1" aria-labelledby="titre-vehicule-modifier-<?= $idVehicule ?>" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <?= form_open('profil/vehicules/modifier/' . $idVehicule) ?>
                        <div class="modal-header">
                            <h2 class="modal-title h5" id="titre-vehicule-modifier-<?= $idVehicule ?>">Modifier le véhicule</h2>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                        </div>
                        <div class="modal-body">
                            <?= view('profil/partials/_form_vehicule_champs', ['vehicule' => $v, 'prefix' => 'vehicule-' . $idVehicule]) ?>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                            <button type="submit" class="btn btn-primary">Enregistrer</button>
                        </div>
                    <?= form_close() ?>
                </div>
            </div>
        </div>
    <?php endforeach ?>
<?php endif ?>

<div class="modal fade" id="vehicule-ajouter" tabindex="-1" aria-labelledby="titre-vehicule-ajouter" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <?= form_open('profil/vehicules/ajouter') ?>
                <div class="modal-header">
                    <h2 class="modal-title h5" id="titre-vehicule-ajouter">Ajouter un véhicule</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>
                <div class="modal-body">
                    <?= view('profil/partials/_form_vehicule_champs', ['vehicule' => [], 'prefix' => 'vehicule-ajout']) ?>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                </div>
            <?= form_close() ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
