<?php
$vehicule ??= [];
$prefix ??= 'vehicule';
?>
<div class="row g-3">
    <div class="col-sm-6">
        <label class="form-label" for="<?= esc($prefix, 'attr') ?>-marque">Marque</label>
        <input class="form-control" type="text" id="<?= esc($prefix, 'attr') ?>-marque" name="marque" maxlength="50" required value="<?= esc(old('marque', $vehicule['marque'] ?? '')) ?>">
    </div>
    <div class="col-sm-6">
        <label class="form-label" for="<?= esc($prefix, 'attr') ?>-modele">Modèle</label>
        <input class="form-control" type="text" id="<?= esc($prefix, 'attr') ?>-modele" name="modele" maxlength="50" required value="<?= esc(old('modele', $vehicule['modele'] ?? '')) ?>">
    </div>
    <div class="col-sm-6">
        <label class="form-label" for="<?= esc($prefix, 'attr') ?>-couleur">Couleur</label>
        <input class="form-control" type="text" id="<?= esc($prefix, 'attr') ?>-couleur" name="couleur" maxlength="30" required value="<?= esc(old('couleur', $vehicule['couleur'] ?? '')) ?>">
    </div>
    <div class="col-sm-6">
        <label class="form-label" for="<?= esc($prefix, 'attr') ?>-nb_places">Places passagers</label>
        <input class="form-control" type="number" id="<?= esc($prefix, 'attr') ?>-nb_places" name="nb_places" min="1" max="8" required value="<?= esc(old('nb_places', $vehicule['nb_places'] ?? 4)) ?>">
    </div>
</div>
