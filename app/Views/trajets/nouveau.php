<?php
use App\Models\TrajetModel;
use App\Models\VehiculeModel;

?>
<?= $this->extend('layouts/base_layout') ?>

<?= $this->section('content') ?>
<a class="link-secondary text-decoration-none small d-inline-block mb-3" href="<?= site_url('trajets') ?>">
    <i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Mes trajets
</a>
<?= view('profil/partials/_entete', [
    'titre'       => 'Proposer un trajet',
    'description' => 'Ton trajet apparaîtra dans la recherche des autres étudiants.',
]) ?>

<?php if ($vehicules === []): ?>
    <div class="card">
        <div class="card-body text-center text-body-secondary py-5">
            <i class="bi bi-car-front fs-1" aria-hidden="true"></i>
            <p class="mt-2">Ajoute d'abord un véhicule à ton profil pour proposer un trajet.</p>
            <a class="btn btn-primary btn-sm" href="<?= site_url('profil') ?>">Ajouter un véhicule</a>
        </div>
    </div>
<?php else: ?>
    <?= form_open('trajets/nouveau') ?>
    <div class="row g-4">
        <div class="col-xl-8">
            <div class="card mb-4">
                <div class="card-header bg-white fw-semibold">Itinéraire</div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label" for="depart">Départ</label>
                        <input class="form-control" type="text" id="depart" name="depart" placeholder="Adresse, gare, ville…" minlength="3" maxlength="<?= TrajetModel::LIEU_MAX ?>" required value="<?= esc(old('depart', '')) ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="arrivee">Arrivée</label>
                        <input class="form-control" type="text" id="arrivee" name="arrivee" placeholder="IUT du Havre, Caucriauville…" minlength="3" maxlength="<?= TrajetModel::LIEU_MAX ?>" required value="<?= esc(old('arrivee', '')) ?>">
                    </div>
                    <div class="row g-3">
                        <div class="col-sm-4">
                            <label class="form-label" for="date">Date</label>
                            <input class="form-control" type="date" id="date" name="date" min="<?= date('Y-m-d') ?>" required value="<?= esc(old('date', '')) ?>">
                        </div>
                        <div class="col-6 col-sm-4">
                            <label class="form-label" for="heure_depart">Heure de départ</label>
                            <input class="form-control" type="time" id="heure_depart" name="heure_depart" required value="<?= esc(old('heure_depart', '')) ?>">
                        </div>
                        <div class="col-6 col-sm-4">
                            <label class="form-label" for="heure_arrivee">Arrivée estimée</label>
                            <input class="form-control" type="time" id="heure_arrivee" name="heure_arrivee" required value="<?= esc(old('heure_arrivee', '')) ?>">
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header bg-white fw-semibold">Véhicule et places</div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label" for="id_vehicule">Véhicule</label>
                        <select class="form-select" id="id_vehicule" name="id_vehicule" required>
                            <?php foreach ($vehicules as $vehicule): ?>
                                <option value="<?= (int) $vehicule['id_vehicule'] ?>" <?= (string) old('id_vehicule') === (string) $vehicule['id_vehicule'] ? 'selected' : '' ?>>
                                    <?= esc($vehicule['marque']) ?> <?= esc($vehicule['modele']) ?> (<?= esc($vehicule['couleur']) ?>, <?= (int) $vehicule['nb_places'] ?> places passagers)
                                </option>
                            <?php endforeach ?>
                        </select>
                    </div>
                    <div class="row g-3">
                        <div class="col-6">
                            <label class="form-label" for="places">Places proposées</label>
                            <input class="form-control" type="number" id="places" name="places" min="1" max="<?= VehiculeModel::PLACES_MAX ?>" required value="<?= esc(old('places', '3')) ?>">
                        </div>
                        <div class="col-6">
                            <label class="form-label" for="prix">Prix par place</label>
                            <div class="input-group">
                                <input class="form-control" type="number" id="prix" name="prix" min="0.5" max="999.99" step="0.5" required value="<?= esc(old('prix', '2')) ?>">
                                <span class="input-group-text">€</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="card mb-4">
                <div class="card-header bg-white fw-semibold">Préférences du trajet</div>
                <div class="card-body py-0">
                    <?= view('profil/partials/_preferences', ['preferences' => $preferences, 'sexe' => $sexe, 'edition' => true]) ?>
                </div>
            </div>
            <button class="btn btn-primary w-100" type="submit">
                <i class="bi bi-check-lg me-1" aria-hidden="true"></i>Proposer le trajet
            </button>
        </div>
    </div>
    <?= form_close() ?>
<?php endif ?>
<?= $this->endSection() ?>
