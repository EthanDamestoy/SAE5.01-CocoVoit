<?php
$profil        = is_array($profil ?? null) ? $profil : [];
$preferences   = is_array($preferences ?? null) ? $preferences : [];
$vehicule      = is_array($vehicule ?? null) ? $vehicule : null;
$avisRecus     = is_array($avisRecus ?? null) ? $avisRecus : [];
$nbAvis        = (int) ($nbAvis ?? count($avisRecus));
$peutSignaler  = (bool) ($peutSignaler ?? true);
$erreurs       = $erreurs ?? $errors ?? session('errors') ?? [];
$erreurs       = is_array($erreurs) ? $erreurs : [];

helper('form');

$urlSignalement = 'signalements/creer';
$anonyme        = ! empty($profil['mode_anonyme']);
$nom            = $anonyme ? 'ce profil' : trim(($profil['prenom'] ?? '') . ' ' . ($profil['nom'] ?? ''));
$ouvrirSignal   = isset($erreurs['motif']) || isset($erreurs['description']);

$motifs = [
    'comportement' => 'Comportement inapproprié ou irrespectueux',
    'securite'     => 'Conduite dangereuse',
    'absence'      => 'Absent ou très en retard au rendez-vous',
    'harcelement'  => 'Harcèlement ou messages déplacés',
    'faux_profil'  => 'Faux profil',
    'autre'        => 'Autre',
];
$motifChoisi = (string) old('motif', '');
?>
<?= $this->extend('layouts/base_layout') ?>

<?= $this->section('titre') ?><?= esc($anonyme ? 'Profil anonyme' : $nom) ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<?= view('profil/partials/_entete', ['personne' => $profil, 'stats' => $stats ?? null, 'estMoi' => false, 'urlRetour' => $urlRetour ?? null, 'libelleRetour' => $libelleRetour ?? 'Retour au trajet'], ['saveData' => false]) ?>

<div class="px-3 px-lg-5 pt-3 pt-lg-4 pb-5">
    <div class="row g-3">
        <div class="col-12 ci-col-gauche d-flex flex-column gap-3">
            <?php if ($vehicule !== null): ?>
                <section class="card" aria-label="Véhicule">
                    <div class="card-body">
                        <?= view('profil/partials/_vehicule', ['vehicule' => $vehicule, 'libelle' => 'Véhicule', 'urlModifier' => null, 'libelleModifier' => null], ['saveData' => false]) ?>
                    </div>
                </section>
            <?php endif ?>

            <section class="card" aria-labelledby="titre-preferences">
                <div class="card-body">
                    <h2 class="ci-carte-titre fs-6 fw-bold mb-3" id="titre-preferences">Ses préférences</h2>
                    <?= view('profil/partials/_preferences', ['preferences' => $preferences, 'colonnes' => 2], ['saveData' => false]) ?>
                </div>
            </section>

            <div class="d-none d-lg-block">
                <?php if ($peutSignaler): ?>
                    <button type="button" class="btn btn-outline-danger btn-lg w-100" data-bs-toggle="modal" data-bs-target="#modale-signalement">
                        Signaler <?= esc($nom) ?>
                    </button>
                <?php endif ?>
                <p class="text-body-secondary small text-center mt-2 mb-0">Possible jusqu’à 30 jours après un trajet commun.</p>
            </div>
        </div>

        <div class="col-12 ci-col-droite">
            <section class="card" aria-labelledby="titre-avis">
                <div class="card-body">
                    <div class="d-flex align-items-baseline gap-2 mb-2">
                        <h2 class="ci-carte-titre fs-6 fw-bold" id="titre-avis">Avis reçus</h2>
                        <span class="text-body-secondary small"><?= esc((string) $nbAvis) ?> avis</span>
                    </div>
                    <?= view('profil/partials/_liste_avis', ['avis' => $avisRecus, 'sens' => 'recu', 'afficherDate' => false, 'limite' => 3, 'idListe' => 'avis-profil', 'messageVide' => 'Aucun avis pour le moment.'], ['saveData' => false]) ?>
                </div>
            </section>
        </div>

        <div class="col-12 d-lg-none">
            <?php if ($peutSignaler): ?>
                <button type="button" class="btn btn-outline-danger btn-lg w-100" data-bs-toggle="modal" data-bs-target="#modale-signalement">
                    Signaler <?= esc($nom) ?>
                </button>
            <?php endif ?>
            <p class="text-body-secondary small text-center mt-2 mb-0">Possible jusqu’à 30 jours après un trajet commun.</p>
        </div>
    </div>
</div>

<?php if ($peutSignaler): ?>
    <div class="modal fade" id="modale-signalement" tabindex="-1" aria-labelledby="titre-modale-signalement" aria-hidden="true"
        <?= $ouvrirSignal ? 'data-ci-ouvrir-auto' : '' ?>>
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <?= form_open($urlSignalement) ?>
                    <input type="hidden" name="utilisateur_signale_id" value="<?= esc((string) ($profil['id'] ?? ''), 'attr') ?>">
                    <div class="modal-header align-items-start">
                        <div>
                            <span class="ci-modale-icone mb-3" aria-hidden="true"><i class="bi bi-flag"></i></span>
                            <h2 class="modal-title" id="titre-modale-signalement">Signaler <?= esc($nom) ?></h2>
                        </div>
                        <button type="button" class="ci-btn-fermer ms-auto" data-bs-dismiss="modal" aria-label="Fermer">
                            <i class="bi bi-x-lg" aria-hidden="true"></i>
                        </button>
                    </div>
                    <div class="modal-body">
                        <p class="text-body-secondary small">Ton signalement est confidentiel : la personne signalée ne saura pas qu’il vient de toi.</p>

                        <fieldset class="mb-3">
                            <legend class="form-label fs-6">Motif</legend>
                            <div class="d-grid gap-2">
                                <?php foreach ($motifs as $valeur => $libelle): ?>
                                    <div>
                                        <input type="radio" class="btn-check" name="motif" id="motif-<?= esc($valeur, 'attr') ?>"
                                               value="<?= esc($valeur, 'attr') ?>" autocomplete="off" required
                                               <?= $motifChoisi === $valeur ? 'checked' : '' ?>>
                                        <label class="ci-chip ci-chip--sans-pastille w-100" for="motif-<?= esc($valeur, 'attr') ?>"><?= esc($libelle) ?></label>
                                    </div>
                                <?php endforeach ?>
                            </div>
                            <?php if (isset($erreurs['motif'])): ?>
                                <div class="text-danger small mt-2" role="alert"><?= esc($erreurs['motif']) ?></div>
                            <?php endif ?>
                        </fieldset>

                        <label class="form-label" for="signalement-description">Que s’est-il passé ? <span class="fw-medium text-body-secondary">(facultatif)</span></label>
                        <textarea class="form-control<?= isset($erreurs['description']) ? ' is-invalid' : '' ?>" id="signalement-description"
                                  name="description" rows="4" maxlength="1000"
                                  placeholder="Date du trajet, ce qui s’est passé…"
                                  <?= isset($erreurs['description']) ? 'aria-describedby="erreur-description"' : '' ?>><?= esc((string) old('description', '')) ?></textarea>
                        <?php if (isset($erreurs['description'])): ?>
                            <div class="invalid-feedback" id="erreur-description"><?= esc($erreurs['description']) ?></div>
                        <?php endif ?>
                    </div>
                    <div class="modal-footer flex-nowrap gap-2 pt-4">
                        <button type="button" class="btn btn-outline-primary btn-lg w-50" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-danger btn-lg w-50">Envoyer</button>
                    </div>
                <?= form_close() ?>
            </div>
        </div>
    </div>
<?php endif ?>
<?= $this->endSection() ?>
