<?php helper('form') ?>
<?= $this->extend('layouts/base_layout') ?>

<?= $this->section('content') ?>
<div class="d-lg-none">
    <?= view('profil/partials/_menu', ['actif' => 'compte']) ?>
</div>

<?= view('profil/partials/_entete', [
    'titre' => 'Changer mon mot de passe',
    'description' => 'Mettez à jour le mot de passe associé à votre compte.',
]) ?>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header bg-white">
                <h2 class="h6 mb-0">Nouveau mot de passe</h2>
            </div>
            <div class="card-body">
                <?= form_open('profil/mot-de-passe') ?>
                    <div class="mb-3">
                        <label class="form-label" for="mot_de_passe_actuel">Mot de passe actuel</label>
                        <input class="form-control" type="password" id="mot_de_passe_actuel" name="mot_de_passe_actuel" autocomplete="current-password" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="nouveau_mot_de_passe">Nouveau mot de passe</label>
                        <input class="form-control" type="password" id="nouveau_mot_de_passe" name="nouveau_mot_de_passe" autocomplete="new-password" minlength="8" required>
                        <div class="form-text">8 caractères minimum.</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="confirmation">Confirmation</label>
                        <input class="form-control" type="password" id="confirmation" name="confirmation" autocomplete="new-password" minlength="8" required>
                    </div>
                    <button class="btn btn-primary" type="submit">Enregistrer</button>
                    <a class="btn btn-outline-secondary" href="<?= site_url('profil/compte') ?>">Annuler</a>
                <?= form_close() ?>
            </div>
        </div>
    </div>
    <aside class="col-lg-4">
        <div class="card h-100">
            <div class="card-header bg-white">
                <h2 class="h6 mb-0"><i class="bi bi-shield-lock me-2 text-body-secondary" aria-hidden="true"></i>À retenir</h2>
            </div>
            <div class="card-body">
                <p class="mb-2">Votre nouveau mot de passe doit contenir au moins 8 caractères.</p>
                <p class="text-body-secondary mb-0">Vous devrez saisir votre mot de passe actuel pour confirmer la modification.</p>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
