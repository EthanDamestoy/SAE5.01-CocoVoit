<?php
use App\Constantes\Compte;
use App\Models\VehiculeModel;

helper('form');
$vehiculesMax = 5;
$avisVisibles = 3;
?>
<?= $this->extend('layouts/base_layout') ?>

<?= $this->section('content') ?>
<div class="card mb-3">
    <div class="card-body d-flex flex-column flex-md-row align-items-md-center gap-3">
        <div class="d-flex align-items-center gap-3 flex-grow-1">
            <button class="btn p-0 border-0 rounded-circle position-relative" type="button" data-bs-toggle="modal" data-bs-target="#photo-modifier" aria-label="Changer ma photo de profil">
                <?= view('profil/partials/_avatar', ['personne' => $utilisateur, 'taille' => 72]) ?>
                <span class="position-absolute bottom-0 end-0 d-flex align-items-center justify-content-center rounded-circle bg-primary text-white border border-2 border-white small" style="width: 26px; height: 26px"><i class="bi bi-camera" aria-hidden="true"></i></span>
            </button>
            <div>
                <h2 class="h4 mb-1"><?= esc($utilisateur['prenom'] . ' ' . $utilisateur['nom']) ?></h2>
                <p class="text-body-secondary small mb-0">
                    <i class="bi bi-shield-check" aria-hidden="true"></i> <?= esc($utilisateur['email_univ']) ?>
                </p>
            </div>
        </div>
        <dl class="d-flex gap-4 mb-0 text-center">
            <div>
                <dt class="h5 mb-0"><?= $stats['note_moyenne'] === null ? '—' : esc(number_format($stats['note_moyenne'], 1, ',', '')) ?></dt>
                <dd class="small text-body-secondary mb-0">note moyenne</dd>
            </div>
            <div>
                <dt class="h5 mb-0"><?= (int) $stats['trajets_conducteur'] ?></dt>
                <dd class="small text-body-secondary mb-0">trajets conducteur</dd>
            </div>
            <div>
                <dt class="h5 mb-0"><?= (int) $stats['trajets_passager'] ?></dt>
                <dd class="small text-body-secondary mb-0">trajets passager</dd>
            </div>
        </dl>
    </div>
</div>

<ul class="nav nav-pills mb-3" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active d-flex align-items-center gap-2" id="onglet-apropos" data-bs-toggle="pill" data-bs-target="#apropos" type="button" role="tab" aria-controls="apropos" aria-selected="true">
            <i class="bi bi-person" aria-hidden="true"></i>À propos de vous
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link d-flex align-items-center gap-2" id="onglet-compte" data-bs-toggle="pill" data-bs-target="#compte" type="button" role="tab" aria-controls="compte" aria-selected="false">
            <i class="bi bi-person-vcard" aria-hidden="true"></i>Compte
        </button>
    </li>
</ul>

<div class="tab-content">
    <div class="tab-pane fade show active" id="apropos" role="tabpanel" aria-labelledby="onglet-apropos">
        <div class="row g-3">
            <div class="col-lg-6 d-flex flex-column gap-3">
                <section class="card">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h2 class="h6 mb-0">Mes préférences</h2>
                        <button class="btn btn-sm btn-outline-primary" type="button" data-bs-toggle="modal" data-bs-target="#preferences-modifier">Modifier</button>
                    </div>
                    <div class="card-body">
                        <?= view('profil/partials/_preferences', ['preferences' => $preferences, 'sexe' => $utilisateur['sexe'] ?? null]) ?>
                    </div>
                </section>

                <section class="card">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h2 class="h6 mb-0">Mes véhicules</h2>
                        <button class="btn btn-sm btn-outline-primary" type="button" data-bs-toggle="modal" data-bs-target="#vehicule-ajouter">Ajouter</button>
                    </div>
                    <?php if ($vehicules): ?>
                        <ul class="list-group list-group-flush">
                            <?php foreach ($vehicules as $i => $v): ?>
                                <?php if ($i === $vehiculesMax): ?>
                                    </ul>
                                    <ul class="list-group list-group-flush collapse" id="vehicules-suite">
                                <?php endif ?>
                                <li class="list-group-item d-flex align-items-center gap-3">
                                    <?= view('profil/partials/_icone_vehicule', ['vehicule' => $v]) ?>
                                    <div class="flex-grow-1">
                                        <?= esc($v['marque'] . ' ' . $v['modele']) ?> · <?= esc($v['couleur']) ?>
                                        <div>
                                            <span class="badge text-bg-light border"><?= esc(VehiculeModel::MOTEURS[$v['moteur']][0] ?? '') ?></span>
                                            <span class="badge text-bg-light border"><?= (int) $v['nb_places'] ?> places</span>
                                        </div>
                                    </div>
                                    <button class="btn btn-sm btn-outline-primary" type="button" data-bs-toggle="modal" data-bs-target="#vehicule-modifier-<?= (int) $v['id_vehicule'] ?>" aria-label="Modifier <?= esc($v['marque'] . ' ' . $v['modele'], 'attr') ?>">
                                        <i class="bi bi-pencil" aria-hidden="true"></i>
                                    </button>
                                    <?= form_open('profil/vehicules/supprimer/' . (int) $v['id_vehicule'], ['class' => 'd-inline', 'data-confirmation' => lang('Profil.vehiculeConfirmation')]) ?>
                                        <button class="btn btn-sm btn-outline-danger" type="submit" aria-label="Supprimer <?= esc($v['marque'] . ' ' . $v['modele'], 'attr') ?>">
                                            <i class="bi bi-trash" aria-hidden="true"></i>
                                        </button>
                                    <?= form_close() ?>
                                </li>
                            <?php endforeach ?>
                        </ul>
                        <?php if (count($vehicules) > $vehiculesMax): ?>
                            <div class="card-footer bg-white text-center">
                                <button class="btn btn-link btn-sm" type="button" data-bs-toggle="collapse" data-bs-target="#vehicules-suite" aria-expanded="false" aria-controls="vehicules-suite">
                                    Voir les <?= count($vehicules) ?> véhicules
                                </button>
                            </div>
                        <?php endif ?>
                    <?php else: ?>
                        <div class="card-body">
                            <p class="text-body-secondary mb-0">Aucun véhicule.</p>
                        </div>
                    <?php endif ?>
                </section>
            </div>

            <div class="col-lg-6">
                <section class="card">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h2 class="h6 mb-0">Avis reçus</h2>
                        <span class="badge text-bg-light border"><?= count($avisRecus) ?> avis</span>
                    </div>
                    <div class="card-body">
                        <?= view('profil/partials/_liste_avis', ['avis' => array_slice($avisRecus, 0, $avisVisibles)]) ?>
                        <?php if (count($avisRecus) > $avisVisibles): ?>
                            <div class="collapse" id="avis-suite">
                                <?= view('profil/partials/_liste_avis', ['avis' => array_slice($avisRecus, $avisVisibles)]) ?>
                            </div>
                            <button class="btn btn-outline-secondary w-100 mt-2" type="button" data-bs-toggle="collapse" data-bs-target="#avis-suite" aria-expanded="false" aria-controls="avis-suite">
                                Dérouler les autres avis
                            </button>
                        <?php endif ?>
                    </div>
                </section>
            </div>
        </div>

    </div>

    <div class="tab-pane fade" id="compte" role="tabpanel" aria-labelledby="onglet-compte">
        <div class="row g-3">
            <div class="col-lg-4">
                <section class="card h-100">
                    <div class="card-header bg-white">
                        <h2 class="h6 mb-0">Infos du compte</h2>
                    </div>
                    <ul class="list-group list-group-flush">
                        <?php foreach ([
                            'Nom'                 => $utilisateur['nom'],
                            'Prénom'              => $utilisateur['prenom'],
                            'Mail universitaire'  => $utilisateur['email_univ'],
                            'Sexe'                => ['F' => 'Femme', 'M' => 'Homme'][$utilisateur['sexe'] ?? ''] ?? 'Non renseigné',
                            'Date d’inscription'  => empty($utilisateur['date_inscription']) ? '—' : date('d/m/Y', strtotime($utilisateur['date_inscription'])),
                        ] as $libelle => $valeur): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center gap-2">
                                <div class="text-break">
                                    <div class="small text-body-secondary"><?= esc($libelle) ?></div>
                                    <?= esc($valeur) ?>
                                </div>
                                <i class="bi bi-lock text-body-secondary" title="Non modifiable" aria-label="Non modifiable"></i>
                            </li>
                        <?php endforeach ?>
                    </ul>
                </section>
            </div>

            <div class="col-lg-4">
                <section class="card">
                    <div class="card-header bg-white">
                        <h2 class="h6 mb-0">Connexion et contact</h2>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex align-items-center gap-3">
                            <i class="bi bi-envelope text-body-secondary" aria-hidden="true"></i>
                            <div class="flex-grow-1 text-break">
                                Mail secondaire
                                <div class="small text-body-secondary"><?= esc($utilisateur['email_facultatif'] ?: 'Non renseigné') ?></div>
                            </div>
                            <button class="btn btn-sm btn-outline-primary" type="button" data-bs-toggle="modal" data-bs-target="#email-modifier">Modifier</button>
                        </li>
                        <li class="list-group-item d-flex align-items-center gap-3">
                            <i class="bi bi-key text-body-secondary" aria-hidden="true"></i>
                            <div class="flex-grow-1">Mot de passe</div>
                            <button class="btn btn-sm btn-outline-primary" type="button" data-bs-toggle="modal" data-bs-target="#mot-de-passe">Changer</button>
                        </li>
                    </ul>
                </section>

                <section class="card mt-3" id="carte">
                    <div class="card-header bg-white">
                        <h2 class="h6 mb-0">Paiement</h2>
                    </div>
                    <div class="card-body d-flex align-items-center gap-3">
                        <i class="bi bi-credit-card text-body-secondary" aria-hidden="true"></i>
                        <div class="flex-grow-1">
                            <?php if ($carte === null): ?>
                                Carte bancaire
                                <div class="small text-body-secondary">Aucune carte enregistrée</div>
                            <?php else: ?>
                                <?= esc(ucfirst($carte['marque'])) ?> •••• <?= esc($carte['fin']) ?>
                                <div class="small text-body-secondary">Expire fin <?= esc($carte['expiration']) ?></div>
                            <?php endif ?>
                        </div>
                        <?= form_open('profil/carte') ?>
                            <button class="btn btn-sm btn-outline-primary" type="submit"><?= $carte === null ? 'Ajouter' : 'Remplacer' ?></button>
                        <?= form_close() ?>
                        <?php if ($carte !== null): ?>
                            <?= form_open('profil/carte/supprimer', ['data-confirmation' => lang('Profil.carteConfirmation')]) ?>
                                <button class="btn btn-sm btn-outline-danger" type="submit">
                                    <i class="bi bi-trash" aria-hidden="true"></i><span class="visually-hidden">Supprimer la carte</span>
                                </button>
                            <?= form_close() ?>
                        <?php endif ?>
                    </div>
                    <div class="card-footer bg-white small text-body-secondary">
                        La carte est saisie et conservée par Stripe : CocoVoit n'en garde que les 4 derniers chiffres.
                    </div>
                </section>
            </div>

            <div class="col-lg-4">
                <section class="card">
                    <div class="card-header bg-white">
                        <h2 class="h6 mb-0">Règles</h2>
                    </div>
                    <div class="list-group list-group-flush">
                        <a class="list-group-item list-group-item-action d-flex justify-content-between align-items-center" href="<?= site_url('cgu') ?>">
                            <span><i class="bi bi-file-text me-2 text-body-secondary" aria-hidden="true"></i>Conditions d’utilisation</span>
                            <i class="bi bi-chevron-right small text-body-secondary" aria-hidden="true"></i>
                        </a>
                        <a class="list-group-item list-group-item-action d-flex justify-content-between align-items-center" href="<?= site_url('confidentialite') ?>">
                            <span><i class="bi bi-shield-lock me-2 text-body-secondary" aria-hidden="true"></i>Confidentialité</span>
                            <i class="bi bi-chevron-right small text-body-secondary" aria-hidden="true"></i>
                        </a>
                    </div>
                </section>

                <?= form_open('deconnexion', ['class' => 'mt-3', 'data-confirmation' => lang('Connexion.deconnexionConfirmation')]) ?>
                    <button class="btn btn-outline-secondary w-100" type="submit">
                        <i class="bi bi-box-arrow-right me-1" aria-hidden="true"></i>Se déconnecter
                    </button>
                <?= form_close() ?>

                <button class="btn btn-outline-danger w-100 mt-2" type="button" data-bs-toggle="modal" data-bs-target="#compte-supprimer">
                    <i class="bi bi-trash me-1" aria-hidden="true"></i>Supprimer mon compte
                </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="photo-modifier" tabindex="-1" aria-labelledby="titre-photo-modifier" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <?= form_open_multipart('profil/photo') ?>
                <div class="modal-header">
                    <h2 class="modal-title h5" id="titre-photo-modifier">Photo de profil</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>
                <div class="modal-body">
                    <label class="form-label" for="photo">Nouvelle photo</label>
                    <input class="form-control" type="file" id="photo" name="photo" accept="image/jpeg,image/png,image/webp">
                    <div class="form-text">JPEG, PNG ou WebP, 2 Mo max. Sans photo, vos initiales sont affichées.</div>
                    <?php if (! empty($utilisateur['photo'])): ?>
                        <div class="form-check mt-3">
                            <input class="form-check-input" type="checkbox" id="retirer_photo" name="retirer_photo" value="1">
                            <label class="form-check-label" for="retirer_photo">Retirer la photo actuelle</label>
                        </div>
                    <?php endif ?>
                </div>
                <div class="modal-footer flex-nowrap">
                    <button type="button" class="btn btn-outline-primary w-50" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary w-50">Enregistrer</button>
                </div>
            <?= form_close() ?>
        </div>
    </div>
</div>

<div class="modal fade" id="compte-supprimer" tabindex="-1" aria-labelledby="titre-compte-supprimer" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <?= form_open('profil/supprimer') ?>
                <div class="modal-header">
                    <h2 class="modal-title h5" id="titre-compte-supprimer">Supprimer mon compte</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>
                <div class="modal-body">
                    <p>Cette action est <strong>définitive</strong>. Vos informations personnelles seront effacées et vos trajets et réservations à venir annulés.</p>
                    <p>Vos messages, avis et trajets passés resteront visibles sous le nom « Compte supprimé ».</p>
                    <label class="form-label" for="suppression-mot-de-passe">Mot de passe</label>
                    <input class="form-control" type="password" id="suppression-mot-de-passe" name="mot_de_passe" autocomplete="current-password" maxlength="<?= Compte::MOT_DE_PASSE_MAX ?>" required>
                </div>
                <div class="modal-footer flex-nowrap">
                    <button type="button" class="btn btn-outline-primary w-50" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-danger w-50">Supprimer</button>
                </div>
            <?= form_close() ?>
        </div>
    </div>
</div>

<div class="modal fade" id="email-modifier" tabindex="-1" aria-labelledby="titre-email-modifier" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <?= form_open('profil/email') ?>
                <div class="modal-header">
                    <h2 class="modal-title h5" id="titre-email-modifier">Mail secondaire</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>
                <div class="modal-body">
                    <label class="form-label" for="email_facultatif">Adresse email</label>
                    <input class="form-control" type="email" id="email_facultatif" name="email_facultatif" maxlength="<?= Compte::EMAIL_MAX ?>" value="<?= esc(old('email_facultatif', $utilisateur['email_facultatif'] ?? '')) ?>">
                    <div class="form-text">Laissez vide pour la retirer.</div>
                </div>
                <div class="modal-footer flex-nowrap">
                    <button type="button" class="btn btn-outline-primary w-50" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary w-50">Enregistrer</button>
                </div>
            <?= form_close() ?>
        </div>
    </div>
</div>

<div class="modal fade" id="mot-de-passe" tabindex="-1" aria-labelledby="titre-mot-de-passe" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <?= form_open('profil/mot-de-passe') ?>
                <div class="modal-header">
                    <h2 class="modal-title h5" id="titre-mot-de-passe">Changer mon mot de passe</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label" for="mot_de_passe_actuel">Mot de passe actuel</label>
                        <input class="form-control" type="password" id="mot_de_passe_actuel" name="mot_de_passe_actuel" autocomplete="current-password" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="nouveau_mot_de_passe">Nouveau mot de passe</label>
                        <input class="form-control" type="password" id="nouveau_mot_de_passe" name="nouveau_mot_de_passe" autocomplete="new-password" minlength="<?= Compte::MOT_DE_PASSE_MIN ?>" maxlength="<?= Compte::MOT_DE_PASSE_MAX ?>" required>
                        <div class="form-text"><?= lang('Compte.motDePasseAide', ['min' => Compte::MOT_DE_PASSE_MIN]) ?></div>
                    </div>
                    <div>
                        <label class="form-label" for="confirmation">Confirmation</label>
                        <input class="form-control" type="password" id="confirmation" name="confirmation" autocomplete="new-password" minlength="<?= Compte::MOT_DE_PASSE_MIN ?>" maxlength="<?= Compte::MOT_DE_PASSE_MAX ?>" required>
                    </div>
                </div>
                <div class="modal-footer flex-nowrap">
                    <button type="button" class="btn btn-outline-primary w-50" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary w-50">Enregistrer</button>
                </div>
            <?= form_close() ?>
        </div>
    </div>
</div>

<?php // vehicule à null : sinon CodeIgniter garde celui de la vue précédente?>
<?= view('profil/partials/_modal_vehicule', ['vehicule' => null]) ?>
<?php foreach ($vehicules as $v): ?>
    <?= view('profil/partials/_modal_vehicule', ['vehicule' => $v]) ?>
<?php endforeach ?>

<div class="modal fade" id="preferences-modifier" tabindex="-1" aria-labelledby="titre-preferences-modifier" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <?= form_open('profil/preferences') ?>
                <div class="modal-header">
                    <h2 class="modal-title h5" id="titre-preferences-modifier">Mes préférences</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>
                <div class="modal-body">
                    <?= view('profil/partials/_preferences', ['preferences' => $preferences, 'sexe' => $utilisateur['sexe'] ?? null, 'edition' => true]) ?>
                </div>
                <div class="modal-footer flex-nowrap">
                    <button type="button" class="btn btn-outline-primary w-50" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary w-50">Enregistrer</button>
                </div>
            <?= form_close() ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

