<?= $this->extend('layouts/auth_layout') ?>

<?= $this->section('titre') ?>Vérification<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?= view('profil/partials/_entete', [
    'titre'       => 'Vérifie ton adresse',
    'description' => 'Saisis le code reçu par mail.',
]) ?>

<div class="card mb-3">
    <div class="card-header bg-white">
        <h2 class="h6 mb-0">Code de vérification</h2>
    </div>
    <div class="card-body">
        <form method="post" action="<?= site_url('inscription/code') ?>">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label" for="code">Code à 6 chiffres</label>
                <input class="form-control" id="code" name="code" inputmode="numeric" maxlength="6" required autofocus autocomplete="one-time-code">
            </div>
            <button class="btn btn-primary w-100" type="submit">Valider</button>
        </form>
        <form method="post" action="<?= site_url('inscription/renvoyer') ?>" class="mt-2">
            <?= csrf_field() ?>
            <button class="btn btn-outline-secondary w-100" type="submit">Renvoyer un code</button>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
