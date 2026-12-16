<?php helper('form') ?>
<?= $this->extend('layouts/base_layout') ?>

<?= $this->section('content') ?>
<div class="d-lg-none">
    <?= view('profil/partials/_menu', ['actif' => 'compte']) ?>
</div>

<?= view('profil/partials/_entete', [
    'titre' => 'Compte',
    'description' => 'Informations de connexion et paramètres de votre compte.',
]) ?>

<div class="row g-3 mb-3">
    <div class="col-lg-6">
        <section class="card h-100">
            <div class="card-header bg-white">
                <h2 class="h6 mb-0">Informations du compte</h2>
            </div>
            <dl class="card-body row mb-0">
                <dt class="col-sm-4 text-body-secondary">Email universitaire</dt>
                <dd class="col-sm-8"><?= esc($utilisateur['email_univ'] ?? '') ?></dd>
                <dt class="col-sm-4 text-body-secondary">Inscrit depuis</dt>
                <dd class="col-sm-8 mb-0"><?= empty($utilisateur['date_inscription']) ? '—' : esc(date('d/m/Y', strtotime($utilisateur['date_inscription']))) ?></dd>
            </dl>
        </section>
    </div>
    <div class="col-lg-6">
        <section class="card h-100">
            <div class="card-header bg-white">
                <h2 class="h6 mb-0">Accès et confidentialité</h2>
            </div>
            <div class="list-group list-group-flush">
                <a class="list-group-item list-group-item-action d-flex justify-content-between align-items-center" href="<?= site_url('profil/mot-de-passe') ?>">
                    <span><i class="bi bi-key me-2 text-body-secondary" aria-hidden="true"></i>Changer mon mot de passe</span>
                    <i class="bi bi-chevron-right small text-body-secondary" aria-hidden="true"></i>
                </a>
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
    </div>
</div>

<section class="card border-danger-subtle">
    <div class="card-body d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3">
        <div>
            <h2 class="h6 mb-1">Supprimer mon compte</h2>
            <p class="text-body-secondary mb-0">Cette action supprimera votre compte et vos données.</p>
        </div>
        <button class="btn btn-outline-danger flex-shrink-0" type="button" data-bs-toggle="modal" data-bs-target="#supprimer">Supprimer mon compte</button>
    </div>
</section>

<div class="modal fade" id="supprimer" tabindex="-1" aria-labelledby="supprimer-titre" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <?= form_open('profil/supprimer') ?>
                <div class="modal-header">
                    <h2 class="modal-title h5" id="supprimer-titre">Supprimer mon compte</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>
                <div class="modal-body">Ton compte et tes données seront supprimés définitivement.</div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-danger">Supprimer</button>
                </div>
            <?= form_close() ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
