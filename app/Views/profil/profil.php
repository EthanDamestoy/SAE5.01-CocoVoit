<?php
helper('form');

$utilisateur = is_array($utilisateur ?? null) ? $utilisateur : [];
$preferences = is_array($preferences ?? null) ? $preferences : [];
$vehicules   = is_array($vehicules ?? null) ? $vehicules : [];
$vehicule    = is_array($vehicule ?? null) ? $vehicule : (isset($vehicules[0]) ? (array) $vehicules[0] : null);
$avisRecus   = is_array($avisRecus ?? null) ? $avisRecus : [];
$nbAvis      = (int) ($nbAvis ?? count($avisRecus));
$erreurs     = $erreurs ?? $errors ?? session('errors') ?? [];
$erreurs     = is_array($erreurs) ? $erreurs : [];
$edition     = $edition ?? $editing ?? false;
$utilisateur['mode_anonyme'] ??= $utilisateur['est_anonyme'] ?? false;

$champsPreferences = ['discussion', 'musique', 'fumeur', 'animaux', 'bagage'];
$ouvrirPreferences = ! empty($edition) || array_intersect_key($erreurs, array_flip($champsPreferences)) !== [];

$coche = static fn (string $cle, bool $defaut = false): bool => filter_var(
    old($cle, $preferences[$cle] ?? $defaut),
    FILTER_VALIDATE_BOOLEAN,
);
$bagage = (string) old('bagage', $preferences['bagage'] ?? 'moyen');

$interrupteurs = [
    'discussion' => ['libelle' => 'Aime discuter', 'bi' => 'bi-chat'],
    'musique'    => ['libelle' => 'Musique', 'bi' => 'bi-music-note-beamed'],
    'fumeur'     => ['libelle' => 'Non-fumeur', 'svg' => 'non_fumeur'],
    'animaux'    => ['libelle' => 'Animaux acceptés', 'svg' => 'animaux'],
];
?>
<?= $this->extend('layouts/base_layout') ?>

<?= $this->section('titre') ?>Mon profil<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?= view('profil/partials/_entete', ['personne' => $utilisateur, 'stats' => $stats ?? null, 'estMoi' => true, 'urlRetour' => null, 'libelleRetour' => null], ['saveData' => false]) ?>

<div class="px-3 px-lg-5 pb-5">
    <div class="my-3 my-lg-4">
        <?= view('profil/partials/_menu', ['ongletActif' => 'apropos', 'urlProfil' => null, 'urlCompte' => null], ['saveData' => false]) ?>
    </div>

    <div class="row g-3">
        <div class="col-12 ci-col-gauche d-flex flex-column gap-3">
            <section class="card" aria-labelledby="titre-preferences">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h2 class="ci-carte-titre" id="titre-preferences">Mes préférences</h2>
                        <button type="button" class="btn btn-link p-0 ci-lien-action" data-bs-toggle="modal" data-bs-target="#modale-preferences">
                            Modifier<span class="visually-hidden"> mes préférences</span>
                        </button>
                    </div>
                    <div class="d-none d-lg-block">
                        <?= view('profil/partials/_preferences', ['preferences' => $preferences, 'colonnes' => 1], ['saveData' => false]) ?>
                    </div>
                    <div class="d-lg-none">
                        <?= view('profil/partials/_preferences', ['preferences' => $preferences, 'colonnes' => 2], ['saveData' => false]) ?>
                    </div>
                </div>
            </section>

            <?php if (array_key_exists('mode_anonyme', $utilisateur)): ?>
                <section class="card" aria-labelledby="titre-anonyme">
                    <div class="card-body">
                        <?= form_open('profil/update', ['class' => 'd-flex align-items-center gap-3']) ?>
                            <input type="hidden" name="section" value="mode_anonyme">
                            <input type="hidden" name="mode_anonyme" value="0">
                            <div class="flex-grow-1">
                                <h2 class="ci-carte-titre fs-6 mb-1" id="titre-anonyme">
                                    <label for="mode-anonyme">Mode anonyme</label>
                                </h2>
                                <p class="text-body-secondary small mb-0" id="aide-anonyme"><span class="d-none d-lg-inline">Ton nom et ta photo sont masqués</span><span class="d-lg-none">Nom, prénom et photo masqués</span> pour les autres passagers</p>
                            </div>
                            <div class="form-check form-switch ci-switch">
                                <input class="form-check-input" type="checkbox" role="switch" id="mode-anonyme" name="mode_anonyme" value="1"
                                       aria-describedby="aide-anonyme" data-ci-auto-submit
                                       <?= filter_var(old('mode_anonyme', $utilisateur['mode_anonyme']), FILTER_VALIDATE_BOOLEAN) ? 'checked' : '' ?>>
                            </div>
                            <button type="submit" class="btn btn-sm btn-primary visually-hidden-focusable">Enregistrer</button>
                        <?= form_close() ?>
                    </div>
                </section>
            <?php endif ?>

            <section class="card" aria-label="Mon véhicule">
                <div class="card-body">
                    <?php if ($vehicule !== null): ?>
                        <?= view('profil/partials/_vehicule', ['vehicule' => $vehicule, 'libelle' => 'Mon véhicule', 'urlModifier' => site_url('profil/vehicules'), 'libelleModifier' => 'mon véhicule'], ['saveData' => false]) ?>
                    <?php else: ?>
                        <div class="d-flex align-items-center gap-3">
                            <span class="ci-vehicule-icone" aria-hidden="true"><?= view('profil/partials/_icone', ['nom' => 'voiture'], ['saveData' => false]) ?></span>
                            <div class="flex-grow-1">
                                <span class="d-block text-body-secondary small">Mon véhicule</span>
                                <span class="d-block fw-bold">Aucun véhicule</span>
                            </div>
                            <a class="ci-lien-action" href="<?= esc(site_url('profil/vehicules/ajouter'), 'attr') ?>">Ajouter<span class="visually-hidden"> un véhicule</span></a>
                        </div>
                    <?php endif ?>
                </div>
            </section>
        </div>

        <div class="col-12 ci-col-droite">
            <section class="card" aria-labelledby="titre-avis">
                <div class="card-body">
                    <div class="d-flex align-items-baseline gap-2 mb-2">
                        <h2 class="ci-carte-titre" id="titre-avis">Avis reçus</h2>
                        <span class="text-body-secondary small"><?= esc((string) $nbAvis) ?> avis</span>
                        <a class="ci-lien-action ms-auto" href="<?= esc(site_url('profil/avis'), 'attr') ?>">Tous mes avis</a>
                    </div>
                    <?= view('profil/partials/_liste_avis', ['avis' => $avisRecus, 'sens' => 'recu', 'afficherDate' => true, 'limite' => 3, 'idListe' => 'avis-recus', 'messageVide' => null], ['saveData' => false]) ?>
                </div>
            </section>
        </div>
    </div>
</div>

<div class="modal fade" id="modale-preferences" tabindex="-1" aria-labelledby="titre-modale-preferences" aria-hidden="true"
    <?= $ouvrirPreferences ? 'data-ci-ouvrir-auto' : '' ?>>
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <?= form_open('profil/update') ?>
                <input type="hidden" name="section" value="preferences">
                <div class="modal-header align-items-start">
                    <h2 class="modal-title" id="titre-modale-preferences">Mes préférences</h2>
                    <button type="button" class="ci-btn-fermer ms-auto" data-bs-dismiss="modal" aria-label="Fermer">
                        <i class="bi bi-x-lg" aria-hidden="true"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <?php foreach ($interrupteurs as $cle => $interrupteur): ?>
                        <?php
                        $estFumeur = $cle === 'fumeur';
                        $active    = $estFumeur ? ! $coche('fumeur', false) : $coche($cle, false);
                        ?>
                        <div class="d-flex align-items-center gap-3 py-2 border-top">
                            <?php if (isset($interrupteur['svg'])): ?>
                                <?= view('profil/partials/_icone', ['nom' => $interrupteur['svg']], ['saveData' => false]) ?>
                            <?php else: ?>
                                <i class="bi <?= esc($interrupteur['bi'], 'attr') ?> ci-icone-bi" aria-hidden="true"></i>
                            <?php endif ?>
                            <label class="fw-bold flex-grow-1 py-1" for="pref-<?= esc($cle, 'attr') ?>"><?= esc($interrupteur['libelle']) ?></label>
                            <input type="hidden" name="<?= esc($cle, 'attr') ?>" value="<?= $estFumeur ? '1' : '0' ?>">
                            <div class="form-check form-switch ci-switch">
                                <input class="form-check-input<?= isset($erreurs[$cle]) ? ' is-invalid' : '' ?>" type="checkbox" role="switch"
                                       id="pref-<?= esc($cle, 'attr') ?>" name="<?= esc($cle, 'attr') ?>" value="<?= $estFumeur ? '0' : '1' ?>"
                                       <?= $active ? 'checked' : '' ?>>
                            </div>
                        </div>
                        <?php if (isset($erreurs[$cle])): ?>
                            <div class="text-danger small mb-2"><?= esc($erreurs[$cle]) ?></div>
                        <?php endif ?>
                    <?php endforeach ?>

                    <fieldset class="border-top pt-3">
                        <legend class="fs-6 fw-bold d-flex align-items-center gap-3 mb-2">
                            <?= view('profil/partials/_icone', ['nom' => 'bagage'], ['saveData' => false]) ?>Taille de bagage acceptée
                        </legend>
                        <div class="row g-2">
                            <?php foreach (['petit' => 'Petit', 'moyen' => 'Moyen', 'grand' => 'Grand'] as $valeur => $libelle): ?>
                                <div class="col-4">
                                    <input type="radio" class="btn-check" name="bagage" id="bagage-<?= esc($valeur, 'attr') ?>"
                                           value="<?= esc($valeur, 'attr') ?>" autocomplete="off" <?= $bagage === $valeur ? 'checked' : '' ?>>
                                    <label class="ci-segment" for="bagage-<?= esc($valeur, 'attr') ?>"><?= esc($libelle) ?></label>
                                </div>
                            <?php endforeach ?>
                        </div>
                        <?php if (isset($erreurs['bagage'])): ?>
                            <div class="text-danger small mt-2"><?= esc($erreurs['bagage']) ?></div>
                        <?php endif ?>
                    </fieldset>
                </div>
                <div class="modal-footer flex-nowrap gap-2 pt-4">
                    <button type="button" class="btn btn-outline-primary btn-lg w-50" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary btn-lg w-50">Enregistrer</button>
                </div>
            <?= form_close() ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
