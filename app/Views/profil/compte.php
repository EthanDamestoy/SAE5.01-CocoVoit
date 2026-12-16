<?php
use CodeIgniter\I18n\Time;

helper('form');

$utilisateur    = is_array($utilisateur ?? null) ? $utilisateur : [];
$moyensPaiement = isset($moyensPaiement) && is_array($moyensPaiement) ? $moyensPaiement : null;
$erreurs        = $erreurs ?? $errors ?? session('errors') ?? [];
$erreurs        = is_array($erreurs) ? $erreurs : [];

$urls = [
    'motDePasse'      => site_url('profil/mot-de-passe'),
    'deconnexion'     => site_url('deconnexion'),
    'export'          => site_url('profil/export'),
    'supprimer'       => 'profil/supprimer',
    'ajouterPaiement' => site_url('paiement/ajouter'),
    'conditions'      => site_url('conditions-utilisation'),
    'bienEtre'        => site_url('regles-bien-etre'),
    'confidentialite' => site_url('confidentialite'),
];

$dateInscription = $utilisateur['date_inscription'] ?? $utilisateur['created_at'] ?? null;
if (! empty($dateInscription)) {
    try {
        $dateInscription = Time::parse((string) $dateInscription, null, 'fr_FR')->toLocalizedString('d MMMM y');
    } catch (Throwable) {
    }
}
$sexes = ['f' => 'Femme', 'femme' => 'Femme', 'h' => 'Homme', 'm' => 'Homme', 'homme' => 'Homme', 'autre' => 'Autre'];
$sexe  = $utilisateur['sexe'] ?? null;
if ($sexe !== null) {
    $sexe = $sexes[mb_strtolower((string) $sexe)] ?? (string) $sexe;
}

$infos = [
    ['libelle' => 'Nom', 'valeur' => $utilisateur['nom'] ?? null],
    ['libelle' => 'Prénom', 'valeur' => $utilisateur['prenom'] ?? null],
    ['libelle' => 'Mail universitaire', 'valeur' => $utilisateur['email'] ?? $utilisateur['email_univ'] ?? null],
    ['libelle' => 'Sexe', 'valeur' => $sexe],
    ['libelle' => 'Date d’inscription', 'valeur' => $dateInscription],
];
$infos = array_filter($infos, static fn (array $info): bool => $info['valeur'] !== null && $info['valeur'] !== '');

$aMailSecondaire   = array_key_exists('email_secondaire', $utilisateur) || array_key_exists('email_facultatif', $utilisateur);
$emailSecondaire   = $utilisateur['email_secondaire'] ?? $utilisateur['email_facultatif'] ?? '';
$ouvrirMail        = isset($erreurs['email_secondaire']);
?>
<?= $this->extend('layouts/base_layout') ?>

<?= $this->section('titre') ?>Mon compte<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?= view('profil/partials/_entete', ['personne' => $utilisateur, 'stats' => $stats ?? null, 'estMoi' => true, 'urlRetour' => null, 'libelleRetour' => null], ['saveData' => false]) ?>

<div class="px-3 px-lg-5 pb-5">
    <div class="my-3 my-lg-4">
        <?= view('profil/partials/_menu', ['ongletActif' => 'compte', 'urlProfil' => null, 'urlCompte' => null], ['saveData' => false]) ?>
    </div>

    <div class="row g-3">
        <div class="col-lg-4">
            <section class="card" aria-labelledby="titre-infos">
                <div class="card-body">
                    <h2 class="ci-carte-titre mb-3" id="titre-infos">Infos du compte</h2>
                    <dl class="mb-0">
                        <?php foreach ($infos as $info): ?>
                            <div class="ci-ligne">
                                <div class="flex-grow-1 min-w-0">
                                    <dt class="ci-ligne-libelle fw-normal"><?= esc($info['libelle']) ?></dt>
                                    <dd class="ci-ligne-valeur mb-0"><?= esc((string) $info['valeur']) ?></dd>
                                </div>
                                <i class="bi bi-lock text-body-secondary" role="img" aria-label="Non modifiable"></i>
                            </div>
                        <?php endforeach ?>
                    </dl>
                </div>
            </section>
        </div>

        <div class="col-lg-4 d-flex flex-column gap-3">
            <section class="card" aria-labelledby="titre-connexion">
                <div class="card-body">
                    <h2 class="ci-carte-titre mb-2" id="titre-connexion">Connexion et contact</h2>
                    <?php if ($aMailSecondaire): ?>
                        <div class="ci-ligne">
                            <i class="bi bi-envelope ci-icone-bi" aria-hidden="true"></i>
                            <div class="flex-grow-1 min-w-0">
                                <span class="ci-ligne-titre d-block">Mail secondaire</span>
                                <span class="d-block small text-body-secondary text-break"><?= esc($emailSecondaire ?: 'Non renseigné') ?></span>
                            </div>
                            <button type="button" class="btn btn-link p-0 ci-lien-action" data-bs-toggle="modal" data-bs-target="#modale-mail">
                                Modifier<span class="visually-hidden"> le mail secondaire</span>
                            </button>
                        </div>
                    <?php endif ?>
                    <a class="ci-ligne" href="<?= esc($urls['motDePasse'], 'attr') ?>">
                        <i class="bi bi-key ci-icone-bi" aria-hidden="true"></i>
                        <span class="ci-ligne-titre flex-grow-1">Mot de passe</span>
                        <span class="ci-lien-action text-primary" aria-hidden="true">Changer</span>
                        <span class="visually-hidden"> : changer le mot de passe</span>
                    </a>
                </div>
            </section>

            <?php if ($moyensPaiement !== null): ?>
                <section class="card" aria-labelledby="titre-paiement">
                    <div class="card-body">
                        <h2 class="ci-carte-titre mb-2" id="titre-paiement">Moyens de paiement</h2>
                        <ul class="list-unstyled mb-0">
                            <?php foreach ($moyensPaiement as $moyen): ?>
                                <li class="ci-ligne">
                                    <i class="bi bi-credit-card ci-icone-bi" aria-hidden="true"></i>
                                    <div class="flex-grow-1 min-w-0">
                                        <span class="ci-ligne-titre d-block">
                                            <?= esc($moyen['libelle'] ?? 'Carte') ?>
                                            <span aria-hidden="true">•••• </span><span class="visually-hidden">se terminant par </span><?= esc($moyen['fin'] ?? '') ?>
                                        </span>
                                        <?php if (! empty($moyen['expiration'])): ?>
                                            <span class="d-block small text-body-secondary">Expire <?= esc($moyen['expiration']) ?></span>
                                        <?php endif ?>
                                    </div>
                                    <?php if (! empty($moyen['par_defaut'])): ?>
                                        <span class="ci-badge ci-badge--succes">Par défaut</span>
                                    <?php endif ?>
                                </li>
                            <?php endforeach ?>
                            <li>
                                <a class="ci-ligne fw-extrabold text-primary" href="<?= esc($urls['ajouterPaiement'], 'attr') ?>">
                                    <i class="bi bi-plus-lg ci-icone-bi" aria-hidden="true"></i>Ajouter un moyen de paiement
                                </a>
                            </li>
                        </ul>
                    </div>
                </section>
            <?php endif ?>
        </div>

        <div class="col-lg-4 d-flex flex-column gap-3">
            <section class="card" aria-labelledby="titre-regles">
                <div class="card-body">
                    <h2 class="ci-carte-titre mb-2" id="titre-regles">Règles</h2>
                    <ul class="list-unstyled mb-0">
                        <?php foreach ([
                            ['url' => $urls['conditions'], 'libelle' => 'Conditions d’utilisation', 'icone' => 'bi-file-earmark-text'],
                            ['url' => $urls['bienEtre'], 'libelle' => 'Règles de bien-être', 'icone' => 'bi-heart'],
                            ['url' => $urls['confidentialite'], 'libelle' => 'Confidentialité', 'icone' => 'bi-shield-check'],
                        ] as $regle): ?>
                            <li>
                                <a class="ci-ligne" href="<?= esc($regle['url'], 'attr') ?>">
                                    <i class="bi <?= esc($regle['icone'], 'attr') ?> ci-icone-bi" aria-hidden="true"></i>
                                    <span class="ci-ligne-titre flex-grow-1"><?= esc($regle['libelle']) ?></span>
                                    <i class="bi bi-chevron-right text-body-secondary" aria-hidden="true"></i>
                                </a>
                            </li>
                        <?php endforeach ?>
                    </ul>
                </div>
            </section>

            <button type="button" class="btn btn-outline-danger btn-lg w-100 d-flex align-items-center justify-content-center gap-2"
                    data-bs-toggle="modal" data-bs-target="#modale-deconnexion">
                <i class="bi bi-box-arrow-right" aria-hidden="true"></i> Se déconnecter
            </button>
            <div class="d-flex flex-column align-items-center gap-2">
                <a class="ci-lien-action d-inline-flex align-items-center gap-2" href="<?= esc($urls['export'], 'attr') ?>">
                    <i class="bi bi-download" aria-hidden="true"></i>Télécharger mes données
                </a>
                <button type="button" class="btn btn-link p-0 ci-lien-action text-danger d-inline-flex align-items-center gap-2"
                        data-bs-toggle="modal" data-bs-target="#modale-suppression">
                    <i class="bi bi-trash" aria-hidden="true"></i>Supprimer mon compte
                </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modale-deconnexion" tabindex="-1" aria-labelledby="titre-modale-deconnexion" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content text-center">
            <div class="modal-body pb-0">
                <span class="ci-modale-icone mx-auto mb-3" aria-hidden="true"><i class="bi bi-box-arrow-right"></i></span>
                <h2 class="modal-title fs-5" id="titre-modale-deconnexion">Te déconnecter ?</h2>
            </div>
            <div class="modal-footer flex-nowrap gap-2 pt-4">
                <button type="button" class="btn btn-outline-primary w-50" data-bs-dismiss="modal">Annuler</button>
                <?= form_open($urls['deconnexion'], ['class' => 'w-50']) ?>
                    <button class="btn btn-danger w-100" type="submit">Se déconnecter</button>
                <?= form_close() ?>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modale-suppression" tabindex="-1" aria-labelledby="titre-modale-suppression" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content text-center">
            <?= form_open($urls['supprimer']) ?>
                <div class="modal-body pb-0">
                    <span class="ci-modale-icone mx-auto mb-3" aria-hidden="true"><i class="bi bi-trash"></i></span>
                    <h2 class="modal-title fs-5" id="titre-modale-suppression">Supprimer ton compte ?</h2>
                    <p class="text-body-secondary small mt-2 mb-0">
                        Tes trajets, réservations, messages et avis seront supprimés. Cette action est définitive.
                    </p>
                </div>
                <div class="modal-footer flex-nowrap gap-2 pt-4">
                    <button type="button" class="btn btn-outline-primary w-50" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-danger w-50">Supprimer</button>
                </div>
            <?= form_close() ?>
        </div>
    </div>
</div>

<?php if ($aMailSecondaire): ?>
    <div class="modal fade" id="modale-mail" tabindex="-1" aria-labelledby="titre-modale-mail" aria-hidden="true"
        <?= $ouvrirMail ? 'data-ci-ouvrir-auto' : '' ?>>
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <?= form_open('profil/update') ?>
                    <input type="hidden" name="section" value="email_secondaire">
                    <div class="modal-header align-items-start">
                        <h2 class="modal-title" id="titre-modale-mail">Mail secondaire</h2>
                        <button type="button" class="ci-btn-fermer ms-auto" data-bs-dismiss="modal" aria-label="Fermer">
                            <i class="bi bi-x-lg" aria-hidden="true"></i>
                        </button>
                    </div>
                    <div class="modal-body">
                        <label class="form-label" for="email-secondaire">Adresse mail</label>
                        <input type="email" class="form-control<?= $ouvrirMail ? ' is-invalid' : '' ?>" id="email-secondaire" name="email_secondaire"
                               value="<?= esc((string) old('email_secondaire', $emailSecondaire), 'attr') ?>"
                               autocomplete="email" aria-describedby="aide-email-secondaire<?= $ouvrirMail ? ' erreur-email-secondaire' : '' ?>">
                        <div class="form-text" id="aide-email-secondaire">Utilisé pour te prévenir si tu n’as plus accès à ton mail universitaire.</div>
                        <?php if ($ouvrirMail): ?>
                            <div class="invalid-feedback d-block" id="erreur-email-secondaire"><?= esc($erreurs['email_secondaire']) ?></div>
                        <?php endif ?>
                    </div>
                    <div class="modal-footer flex-nowrap gap-2 pt-4">
                        <button type="button" class="btn btn-outline-primary btn-lg w-50" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary btn-lg w-50">Enregistrer</button>
                    </div>
                <?= form_close() ?>
            </div>
        </div>
    </div>
<?php endif ?>
<?= $this->endSection() ?>
