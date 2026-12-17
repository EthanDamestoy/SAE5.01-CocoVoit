<?= $this->extend('layouts/auth_layout') ?>

<?= $this->section('titre') ?>Mot de passe oublié<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?= view('profil/partials/_entete', [
    'titre'       => 'Mot de passe oublié',
    'description' => 'Reçois par mail un lien pour en choisir un nouveau.',
]) ?>

<div class="card mb-3">
    <div class="card-body">
        <form method="post" action="<?= site_url('oublie') ?>">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label" for="email_univ">Adresse universitaire</label>
                <input class="form-control" type="email" id="email_univ" name="email_univ" maxlength="<?= App\Constantes\Compte::EMAIL_MAX ?>" required autofocus autocomplete="username">
            </div>
            <button class="btn btn-primary w-100" type="submit">Recevoir le lien</button>
        </form>
    </div>
</div>

<p class="text-center text-body-secondary"><a href="<?= site_url('connexion') ?>">Retour à la connexion</a></p>
<?= $this->endSection() ?>
