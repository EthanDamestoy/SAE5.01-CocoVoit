<?php
/**
 * @var string                    $token
 * @var array<int|string, string> $erreurs
 */
?>
<?= $this->extend('layouts/auth_layout') ?>

<?= $this->section('titre') ?>Nouveau mot de passe<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?= view('profil/partials/_entete', [
    'titre'       => 'Nouveau mot de passe',
    'description' => 'Choisis ton nouveau mot de passe.',
]) ?>

<?php foreach ($erreurs as $erreur): ?>
    <p class="alert alert-danger" role="alert"><?= esc($erreur) ?></p>
<?php endforeach ?>

<div class="card mb-3">
    <div class="card-body">
        <form method="post" action="<?= site_url('oublie/' . $token) ?>">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label" for="mot_de_passe">Nouveau mot de passe</label>
                <input class="form-control" type="password" id="mot_de_passe" name="mot_de_passe" minlength="8" required autofocus autocomplete="new-password" aria-describedby="aide-mdp">
                <div class="form-text" id="aide-mdp">8 caractères minimum, avec une minuscule, une majuscule et un chiffre.</div>
            </div>
            <div class="mb-3">
                <label class="form-label" for="confirmation">Confirmation</label>
                <input class="form-control" type="password" id="confirmation" name="confirmation" minlength="8" required autocomplete="new-password">
            </div>
            <button class="btn btn-primary w-100" type="submit">Changer le mot de passe</button>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
