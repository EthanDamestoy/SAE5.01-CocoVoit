<?php
use App\Models\TrajetModel;
use App\Models\VehiculeModel;
use App\Services\TrajetsService;

$etapes   = [1 => 'Trajet', 2 => 'Places et prix', 3 => 'Préférences'];
$regulier = old('regulier') === '1';
$idChoisi = (string) old('id_vehicule', (string) ($vehicules[0]['id_vehicule'] ?? ''));
?>
<?= $this->extend('layouts/base_layout') ?>

<?= $this->section('content') ?>
<div class="d-flex align-items-center gap-3 mb-4">
    <a class="btn-close" href="<?= site_url('trajets') ?>" aria-label="Fermer"></a>
    <h1 class="h3 mb-0">Proposer un trajet</h1>
    <?php if ($vehicules !== []): ?>
        <span class="ms-auto text-body-secondary d-lg-none"><span class="js-etape-numero">1</span>/<?= count($etapes) ?></span>
    <?php endif ?>
</div>

<?php if ($vehicules === []): ?>
    <div class="card">
        <div class="card-body text-center text-body-secondary py-5">
            <i class="bi bi-car-front fs-1" aria-hidden="true"></i>
            <p class="mt-2">Ajoute d'abord un véhicule à ton profil pour proposer un trajet.</p>
            <a class="btn btn-primary btn-sm" href="<?= site_url('profil') ?>">Ajouter un véhicule</a>
        </div>
    </div>
<?php else: ?>
    <?= form_open('trajets/nouveau', [
        'class'          => 'js-assistant',
        'data-prix-km'   => TrajetModel::PRIX_CONSEILLE_KM,
        'data-dates-max' => TrajetModel::DATES_MAX,
        'data-geocodage' => TrajetsService::GEOCODAGE_LINK,
    ]) ?>
    <div class="row g-4">
        <div class="col-lg-4 d-none d-lg-block">
            <ol class="list-group">
                <?php foreach ($etapes as $numero => $titre): ?>
                    <li class="list-group-item d-flex align-items-start gap-3 py-3 js-etape-lien" data-etape="<?= $numero ?>">
                        <span class="badge rounded-pill text-bg-secondary mt-1"><?= $numero ?></span>
                        <div class="flex-grow-1">
                            <div class="fw-semibold"><?= $titre ?></div>
                            <div class="small text-body-secondary js-resume"></div>
                        </div>
                        <button class="btn btn-link btn-sm p-0 js-aller" type="button" data-etape="<?= $numero ?>" hidden>Modifier</button>
                    </li>
                <?php endforeach ?>
            </ol>
        </div>

        <div class="col-lg-8">
            <section class="card js-etape" data-etape="1">
                <div class="card-header bg-white fw-semibold">Où et quand ?</div>
                <div class="card-body">
                    <div class="row g-2 align-items-end mb-3">
                        <div class="col-md">
                            <label class="form-label" for="depart">Départ</label>
                            <input class="form-control js-lieu" type="text" id="depart" name="depart" placeholder="Adresse, gare, ville…" minlength="3" maxlength="<?= TrajetModel::LIEU_MAX ?>" required value="<?= esc(old('depart', '')) ?>">
                        </div>
                        <div class="col-md-auto text-center">
                            <button class="btn btn-outline-secondary js-inverser" type="button" title="Inverser départ et arrivée">
                                <i class="bi bi-arrow-down-up" aria-hidden="true"></i><span class="visually-hidden">Inverser départ et arrivée</span>
                            </button>
                        </div>
                        <div class="col-md">
                            <label class="form-label" for="arrivee">Arrivée</label>
                            <input class="form-control js-lieu" type="text" id="arrivee" name="arrivee" placeholder="IUT du Havre, Caucriauville…" minlength="3" maxlength="<?= TrajetModel::LIEU_MAX ?>" required value="<?= esc(old('arrivee', '')) ?>">
                        </div>
                    </div>

                    <div class="mb-3">
                        <span class="form-label d-block">Fréquence</span>
                        <div class="btn-group w-100" role="group" aria-label="Fréquence">
                            <input class="btn-check js-frequence" type="radio" name="regulier" id="regulier-non" value="0" <?= $regulier ? '' : 'checked' ?>>
                            <label class="btn btn-outline-primary" for="regulier-non">Une seule fois</label>
                            <input class="btn-check js-frequence" type="radio" name="regulier" id="regulier-oui" value="1" <?= $regulier ? 'checked' : '' ?>>
                            <label class="btn btn-outline-primary" for="regulier-oui">Régulier</label>
                        </div>
                    </div>

                    <div class="mb-3 js-si-unique">
                        <label class="form-label" for="date">Date</label>
                        <input class="form-control" type="date" id="date" name="date" min="<?= date('Y-m-d') ?>" required value="<?= esc(old('date', '')) ?>">
                    </div>

                    <div class="mb-3 js-si-regulier">
                        <span class="form-label d-block">Dates</span>
                        <div class="d-flex align-items-center gap-1 mb-2">
                            <button class="btn btn-sm btn-light js-semaine-precedente" type="button" aria-label="Semaine précédente"><i class="bi bi-chevron-left" aria-hidden="true"></i></button>
                            <div class="d-flex flex-grow-1 gap-1 overflow-hidden js-semaine"></div>
                            <button class="btn btn-sm btn-light js-semaine-suivante" type="button" aria-label="Semaine suivante"><i class="bi bi-chevron-right" aria-hidden="true"></i></button>
                        </div>
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                            <span class="small text-body-secondary js-dates-resume">Aucune date choisie.</span>
                            <button class="btn btn-sm btn-outline-primary" type="button" data-bs-toggle="modal" data-bs-target="#calendrier">
                                <i class="bi bi-calendar3 me-1" aria-hidden="true"></i>Voir tout le calendrier
                            </button>
                        </div>
                        <div class="invalid-feedback js-dates-erreur">Choisis au moins une date.</div>
                        <div class="js-dates-champs">
                            <?php foreach ($dates as $date): ?>
                                <input type="hidden" name="dates[]" value="<?= esc($date, 'attr') ?>">
                            <?php endforeach ?>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-6">
                            <label class="form-label" for="heure_depart">Heure de départ</label>
                            <input class="form-control" type="time" id="heure_depart" name="heure_depart" required value="<?= esc(old('heure_depart', '')) ?>">
                        </div>
                        <div class="col-6">
                            <label class="form-label" for="heure_arrivee">Arrivée estimée</label>
                            <input class="form-control" type="time" id="heure_arrivee" name="heure_arrivee" required value="<?= esc(old('heure_arrivee', '')) ?>">
                        </div>
                    </div>
                </div>
            </section>

            <section class="card js-etape" data-etape="2">
                <div class="card-header bg-white fw-semibold">Places et prix</div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label" for="id_vehicule">Véhicule</label>
                        <select class="form-select js-vehicule-trajet" id="id_vehicule" name="id_vehicule" required>
                            <?php foreach ($vehicules as $vehicule): ?>
                                <option value="<?= (int) $vehicule['id_vehicule'] ?>" data-places="<?= (int) $vehicule['nb_places'] ?>" <?= $idChoisi === (string) $vehicule['id_vehicule'] ? 'selected' : '' ?>>
                                    <?= esc($vehicule['marque']) ?> <?= esc($vehicule['modele']) ?> (<?= esc($vehicule['couleur']) ?>)
                                </option>
                            <?php endforeach ?>
                        </select>
                    </div>
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <label class="form-label" for="places">Places proposées</label>
                            <div class="input-group js-compteur">
                                <button class="btn btn-outline-secondary js-moins" type="button" aria-label="Une place de moins"><i class="bi bi-dash-lg" aria-hidden="true"></i></button>
                                <input class="form-control text-center" type="number" id="places" name="places" min="1" max="<?= VehiculeModel::PLACES_MAX ?>" required value="<?= esc(old('places', '3')) ?>">
                                <button class="btn btn-outline-secondary js-plus" type="button" aria-label="Une place de plus"><i class="bi bi-plus-lg" aria-hidden="true"></i></button>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="d-flex justify-content-between align-items-center">
                                <label class="form-label" for="prix">Prix par place</label>
                                <button class="btn badge text-bg-success mb-2 js-prix-conseille" type="button" title="Appliquer le prix conseillé" hidden>
                                    Conseillé : <span class="js-prix-conseille-valeur"></span> €
                                </button>
                            </div>
                            <div class="input-group">
                                <input class="form-control" type="number" id="prix" name="prix" min="0.5" max="999.99" step="0.5" required value="<?= esc(old('prix', '2')) ?>">
                                <span class="input-group-text">€</span>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="card js-etape" data-etape="3">
                <div class="card-header bg-white fw-semibold">Préférences</div>
                <div class="card-body pb-0">
                    <p class="small text-body-secondary mb-0">Reprises de ton profil, modifiables pour ce trajet.</p>
                    <?= view('profil/partials/_preferences', [
                        'preferences' => $preferences,
                        'sexe'        => $sexe,
                        'edition'     => true,
                        'masquees'    => ['trajet_regulier'],
                    ]) ?>
                </div>
            </section>

            <div class="d-flex gap-2 mt-4 py-2 bg-light sticky-bottom">
                <button class="btn btn-outline-secondary flex-fill js-precedent" type="button">Retour</button>
                <button class="btn btn-primary flex-fill js-suivant" type="button">Suivant</button>
                <button class="btn btn-primary flex-fill js-publier" type="submit">
                    <i class="bi bi-check-lg me-1" aria-hidden="true"></i><span class="js-publier-libelle">Publier le trajet</span>
                </button>
            </div>
        </div>
    </div>
    <?= form_close() ?>

    <div class="modal fade" id="calendrier" tabindex="-1" aria-labelledby="calendrier-titre" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-fullscreen-sm-down">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title h5" id="calendrier-titre">Choisis tes dates</h2>
                    <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>
                <div class="modal-body">
                    <div class="d-flex justify-content-between mb-2">
                        <button class="btn btn-sm btn-light js-mois-precedent" type="button" aria-label="Mois précédent"><i class="bi bi-chevron-left" aria-hidden="true"></i></button>
                        <button class="btn btn-sm btn-light js-mois-suivant" type="button" aria-label="Mois suivant"><i class="bi bi-chevron-right" aria-hidden="true"></i></button>
                    </div>
                    <div class="row g-4">
                        <div class="col-md-6 js-mois"></div>
                        <div class="col-md-6 d-none d-md-block js-mois"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-outline-secondary flex-fill" type="button" data-bs-dismiss="modal">Annuler</button>
                    <button class="btn btn-primary flex-fill js-calendrier-valider" type="button">Valider <span class="js-calendrier-nombre">0</span> dates</button>
                </div>
            </div>
        </div>
    </div>
<?php endif ?>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('js/trajet-nouveau.js') ?>"></script>
<?= $this->endSection() ?>
