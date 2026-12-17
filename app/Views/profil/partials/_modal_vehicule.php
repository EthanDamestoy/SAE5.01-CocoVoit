<?php
// Modal d'ajout (sans $vehicule) ou de modification d'un véhicule
$vehicule ??= null;
$id       = $vehicule ? 'vehicule-modifier-' . (int) $vehicule['id_vehicule'] : 'vehicule-ajouter';
$action   = $vehicule ? 'profil/vehicules/modifier/' . (int) $vehicule['id_vehicule'] : 'profil/vehicules/ajouter';
?>
<div class="modal fade" id="<?= $id ?>" tabindex="-1" aria-labelledby="titre-<?= $id ?>" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <?= form_open($action) ?>
                <div class="modal-header">
                    <h2 class="modal-title h5" id="titre-<?= $id ?>"><?= $vehicule ? 'Modifier le véhicule' : 'Ajouter un véhicule' ?></h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>
                <div class="modal-body">
                    <?= view('profil/partials/_form_vehicule_champs', ['vehicule' => $vehicule ?? [], 'prefix' => $id]) ?>
                </div>
                <div class="modal-footer flex-nowrap">
                    <button type="button" class="btn btn-outline-primary w-50" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary w-50">Enregistrer</button>
                </div>
            <?= form_close() ?>
        </div>
    </div>
</div>
