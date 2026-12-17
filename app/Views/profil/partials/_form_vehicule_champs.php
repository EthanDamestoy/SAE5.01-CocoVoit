<?php
use App\Models\VehiculeModel;

$vehicule ??= [];
$prefix   ??= 'vehicule';
$couleurs   = VehiculeModel::COULEURS;
$moteurs    = VehiculeModel::MOTEURS;

$couleur      = old('couleur', $vehicule['couleur'] ?? 'Blanc');
$autreCouleur = ! isset($couleurs[$couleur]);
$moteur       = old('moteur', $vehicule['moteur'] ?? VehiculeModel::MOTEUR_DEFAUT);
$p            = esc($prefix, 'attr');
?>
<div class="row g-3">
    <div class="col-sm-6">
        <label class="form-label" for="<?= $p ?>-marque">Marque</label>
        <input class="form-control" type="text" id="<?= $p ?>-marque" name="marque" maxlength="<?= VehiculeModel::NOM_MAX ?>" required value="<?= esc(old('marque', $vehicule['marque'] ?? '')) ?>">
    </div>
    <div class="col-sm-6">
        <label class="form-label" for="<?= $p ?>-modele">Modèle</label>
        <input class="form-control" type="text" id="<?= $p ?>-modele" name="modele" maxlength="<?= VehiculeModel::NOM_MAX ?>" required value="<?= esc(old('modele', $vehicule['modele'] ?? '')) ?>">
    </div>

    <fieldset class="col-12 js-choix-couleur" data-autre="<?= VehiculeModel::COULEUR_AUTRE ?>">
        <legend class="form-label fs-6">Couleur</legend>
        <div class="d-flex flex-wrap gap-2">
            <?php foreach ($couleurs as $nom => $code): ?>
                <input type="radio" class="btn-check" name="couleur" id="<?= $p ?>-couleur-<?= $nom ?>" value="<?= $nom ?>" autocomplete="off" <?= $couleur === $nom ? 'checked' : '' ?>>
                <label class="btn btn-sm btn-outline-secondary rounded-pill d-inline-flex align-items-center gap-2" for="<?= $p ?>-couleur-<?= $nom ?>">
                    <span class="rounded-circle border d-inline-block" style="width: .9rem; height: .9rem; background: <?= $code ?>"></span><?= $nom ?>
                </label>
            <?php endforeach ?>
            <input type="radio" class="btn-check" name="couleur" id="<?= $p ?>-couleur-autre" value="<?= VehiculeModel::COULEUR_AUTRE ?>" autocomplete="off" <?= $autreCouleur ? 'checked' : '' ?>>
            <label class="btn btn-sm btn-outline-secondary rounded-pill" for="<?= $p ?>-couleur-autre">Autre</label>
        </div>
        <input class="form-control mt-2 couleur-autre<?= $autreCouleur ? '' : ' d-none' ?>" type="text" name="couleur_autre" maxlength="<?= VehiculeModel::COULEUR_MAX ?>" placeholder="Précisez la couleur" aria-label="Autre couleur"
               value="<?= $autreCouleur ? esc($couleur) : '' ?>">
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
