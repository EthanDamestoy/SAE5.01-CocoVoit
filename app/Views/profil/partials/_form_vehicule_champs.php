<?php
use App\Models\VehiculeModel;
use App\Validation\CatalogueVehicule;

$vehicule ??= [];
$prefix   ??= 'vehicule';
$couleurs   = VehiculeModel::COULEURS;
$moteurs    = VehiculeModel::MOTEURS;

$couleur = old('couleur', $vehicule['couleur'] ?? 'Blanche');
$moteur  = old('moteur', $vehicule['moteur'] ?? VehiculeModel::MOTEUR_DEFAUT);
$p       = esc($prefix, 'attr');
?>
<div class="row g-3 js-vehicule" data-catalogue="<?= base_url('data/vehicules.json') ?>" data-moteurs="<?= base_url('data/moteurs.json') ?>" data-autre="<?= CatalogueVehicule::MODELE_AUTRE ?>">
    <div class="col-sm-6">
        <label class="form-label" for="<?= $p ?>-marque">Marque</label>
        <input class="form-control" type="text" id="<?= $p ?>-marque" name="marque" list="<?= $p ?>-marques" autocomplete="off" maxlength="<?= VehiculeModel::NOM_MAX ?>" required value="<?= esc(old('marque', $vehicule['marque'] ?? '')) ?>">
        <datalist id="<?= $p ?>-marques"></datalist>
    </div>
    <div class="col-sm-6">
        <label class="form-label" for="<?= $p ?>-modele">Modèle</label>
        <input class="form-control" type="text" id="<?= $p ?>-modele" name="modele" list="<?= $p ?>-modeles" autocomplete="off" aria-describedby="<?= $p ?>-modele-aide" maxlength="<?= VehiculeModel::NOM_MAX ?>" required value="<?= esc(old('modele', $vehicule['modele'] ?? '')) ?>">
        <datalist id="<?= $p ?>-modeles"></datalist>
        <div class="form-text" id="<?= $p ?>-modele-aide">Pas dans la liste ? Mettez « <?= CatalogueVehicule::MODELE_AUTRE ?> ».</div>
    </div>

    <fieldset class="col-12">
        <legend class="form-label fs-6">Couleur</legend>
        <div class="d-flex flex-wrap gap-2">
            <?php foreach ($couleurs as $nom => $code): ?>
                <input type="radio" class="btn-check" name="couleur" id="<?= $p ?>-couleur-<?= $nom ?>" value="<?= $nom ?>" autocomplete="off" required <?= $couleur === $nom ? 'checked' : '' ?>>
                <label class="btn btn-sm btn-outline-secondary rounded-pill d-inline-flex align-items-center gap-2" for="<?= $p ?>-couleur-<?= $nom ?>">
                    <span class="rounded-circle border d-inline-block" style="width: .9rem; height: .9rem; background: <?= $code ?>"></span><?= $nom ?>
                </label>
            <?php endforeach ?>
        </div>
    </fieldset>

    <fieldset class="col-12">
        <legend class="form-label fs-6">Moteur</legend>
        <div class="row g-2">
            <?php foreach ($moteurs as $valeur => [$libelle, $icone]): ?>
                <div class="col-4">
                    <input type="radio" class="btn-check" name="moteur" id="<?= $p ?>-moteur-<?= $valeur ?>" value="<?= $valeur ?>" autocomplete="off" <?= $moteur === $valeur ? 'checked' : '' ?>>
                    <label class="btn btn-outline-primary w-100 py-2" for="<?= $p ?>-moteur-<?= $valeur ?>">
                        <i class="bi <?= $icone ?> d-block" aria-hidden="true"></i><?= $libelle ?>
                    </label>
                </div>
            <?php endforeach ?>
        </div>
    </fieldset>

    <div class="col-sm-6">
        <label class="form-label" for="<?= $p ?>-nb_places">Places passagers</label>
        <input class="form-control" type="number" id="<?= $p ?>-nb_places" name="nb_places" min="1" max="<?= VehiculeModel::PLACES_MAX ?>" required value="<?= esc(old('nb_places', $vehicule['nb_places'] ?? 4)) ?>">
    </div>
</div>
