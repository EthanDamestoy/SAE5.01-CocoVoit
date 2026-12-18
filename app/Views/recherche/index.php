<?= $this->extend('layouts/base_layout') ?>

<?php
/**
 * Recherche d'un trajet : carte en fond, barre de recherche et résultats flottants.
 *
 * Variables attendues :
 * $pleinEcran : true, pour que le layout retire les marges autour de la carte.
 * $criteres   : ['depart' => string, 'arrivee' => string, 'date' => 'Y-m-d'|null, 'places' => int,
 *                'tri' => 'tot'|'prix'|'proche'|'court', 'preferences' => list<string> (colonnes de preference cochées)].
 * $trajets    : trajets trouvés, déjà filtrés et triés (voir recherche/partials/_resultat).
 * $sexe       : sexe de l'utilisateur ; le filtre « Femmes uniquement » n'est proposé qu'à 'F'.
 * $carte      : carte enregistrée de l'utilisateur (CarteService::carte()) ou null.
 *
 * Le formulaire envoie en GET sur « recherche » : depart, arrivee, date, places, tri, pref[].
 */
use App\Models\VehiculeModel;

$tris = [
    'tot'    => 'Le plus tôt',
    'prix'   => 'Le moins cher',
    'proche' => 'Le plus proche',
    'court'  => 'Le plus court',
];
$filtres = [
    'prise_elec'      => 'Prise électrique',
    'pmr'             => 'Accès PMR',
    'fumeur'          => 'Fumeurs acceptés',
    'animaux'         => 'Animaux acceptés',
    'trajet_regulier' => 'Trajet régulier',
    'place_arr'       => 'Place arrière',
    'femme_only'      => 'Femmes uniquement',
    'velo'            => 'Transport de vélo',
    'bagage'          => 'Bagages acceptés',
];
if ($sexe !== 'F') {
    unset($filtres['femme_only']);
}
$nbFiltres = count($criteres['preferences']);
?>

<?= $this->section('head') ?>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<h1 class="visually-hidden">Rechercher un trajet</h1>

<div class="recherche">
    <div class="recherche-carte" id="recherche-carte" role="region" aria-label="Carte des trajets trouvés"></div>

    <div class="recherche-calque">
        <form class="recherche-barre card shadow-sm" id="form-recherche" method="get" action="<?= site_url('recherche') ?>">
            <div class="card-body d-flex flex-wrap align-items-center gap-2 py-2">
                <label for="recherche-depart">Je vais de</label>
                <input class="recherche-champ" id="recherche-depart" name="depart" list="lieux-depart" placeholder="Départ" autocomplete="off"
                       value="<?= esc($criteres['depart'], 'attr') ?>" data-autocompletion>
                <datalist id="lieux-depart"></datalist>

                <label for="recherche-arrivee">à</label>
                <input class="recherche-champ" id="recherche-arrivee" name="arrivee" list="lieux-arrivee" placeholder="Arrivée" autocomplete="off"
                       value="<?= esc($criteres['arrivee'], 'attr') ?>" data-autocompletion>
                <datalist id="lieux-arrivee"></datalist>

                <label for="recherche-date">le</label>
                <input class="recherche-champ" type="date" id="recherche-date" name="date" value="<?= esc($criteres['date'] ?? '', 'attr') ?>">

                <label for="recherche-places">avec</label>
                <select class="recherche-champ" id="recherche-places" name="places">
                    <?php for ($n = 1; $n <= VehiculeModel::PLACES_MAX; $n++): ?>
                        <option value="<?= $n ?>"<?= $n === $criteres['places'] ? ' selected' : '' ?>><?= $n ?> passager<?= $n > 1 ? 's' : '' ?></option>
                    <?php endfor ?>
                </select>

                <button class="btn btn-primary ms-auto" type="submit">
                    <i class="bi bi-search me-1" aria-hidden="true"></i>Rechercher
                </button>
            </div>
        </form>

        <section class="recherche-panneau card shadow-sm" aria-labelledby="titre-resultats">
            <div class="recherche-outils card-body border-bottom">
                <h2 class="visually-hidden" id="titre-resultats">Résultats</h2>
                <div class="d-flex flex-wrap gap-2" role="radiogroup" aria-label="Trier les trajets">
                    <?php foreach ($tris as $valeur => $libelle): ?>
                        <input class="btn-check" type="radio" name="tri" value="<?= $valeur ?>" id="tri-<?= $valeur ?>" form="form-recherche"
                               data-envoi-auto<?= $criteres['tri'] === $valeur ? ' checked' : '' ?>>
                        <label class="btn btn-sm recherche-pastille" for="tri-<?= $valeur ?>"><?= $libelle ?></label>
                    <?php endforeach ?>

                    <div class="dropdown">
                        <button class="btn btn-sm recherche-pastille<?= $nbFiltres > 0 ? ' active' : '' ?>" type="button" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">
                            <i class="bi bi-sliders me-1" aria-hidden="true"></i>Filtres<?= $nbFiltres > 0 ? ' (' . $nbFiltres . ')' : '' ?>
                        </button>
                        <div class="dropdown-menu p-3 shadow">
                            <?php foreach ($filtres as $champ => $libelle): ?>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="pref[]" value="<?= $champ ?>" id="filtre-<?= $champ ?>" form="form-recherche"
                                        <?= in_array($champ, $criteres['preferences'], true) ? 'checked' : '' ?>>
                                    <label class="form-check-label text-nowrap" for="filtre-<?= $champ ?>"><?= esc($libelle) ?></label>
                                </div>
                            <?php endforeach ?>
                            <button class="btn btn-sm btn-primary w-100 mt-2" type="submit" form="form-recherche">Appliquer</button>
                        </div>
                    </div>
                </div>
                <p class="small text-body-secondary mb-0 mt-2" aria-live="polite">
                    <?= count($trajets) ?> trajet<?= count($trajets) > 1 ? 's' : '' ?> trouvé<?= count($trajets) > 1 ? 's' : '' ?>
                </p>
            </div>

            <div class="recherche-resultats card-body">
                <?php if ($trajets === []): ?>
                    <div class="text-center text-body-secondary py-5">
                        <i class="bi bi-car-front fs-1" aria-hidden="true"></i>
                        <p class="mb-1 mt-2">Aucun trajet ne correspond.</p>
                        <p class="small mb-0">Essaie un autre jour, ou un lieu plus large (la ville plutôt que la rue).</p>
                    </div>
                <?php else: ?>
                    <ul class="list-unstyled d-grid gap-3 mb-0">
                        <?php foreach ($trajets as $trajet): ?>
                            <li><?= view('recherche/partials/_resultat', ['trajet' => $trajet, 'carte' => $carte, 'places' => $criteres['places']]) ?></li>
                        <?php endforeach ?>
                    </ul>
                <?php endif ?>
            </div>
        </section>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="<?= base_url('js/recherche.js') ?>"></script>
<?= $this->endSection() ?>
