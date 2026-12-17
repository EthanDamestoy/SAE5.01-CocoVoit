<?= $this->extend('layouts/auth_layout') ?>

<?= $this->section('titre') ?>Connexion<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?= view('profil/partials/_entete', [
    'titre'       => 'Connexion',
    'description' => 'Accède à tes trajets avec ton compte universitaire.',
]) ?>

<div class="card mb-3">
    <div class="card-body">
        <form method="post" action="<?= site_url('connexion') ?>">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label" for="email_univ">Adresse universitaire</label>
                <input class="form-control" type="email" id="email_univ" name="email_univ" maxlength="<?= App\Constantes\Compte::EMAIL_MAX ?>" required autofocus autocomplete="username">
            </div>
            <div class="mb-3">
                <label class="form-label" for="mot_de_passe">Mot de passe</label>
                <input class="form-control" type="password" id="mot_de_passe" name="mot_de_passe" required autocomplete="current-password">
            </div>
            <a href="<?= site_url('oublie') ?>">Mot de passe oublié ?</a>
            <button class="btn btn-primary w-100" type="submit">Se connecter</button>
        </form>
    </div>
</div>

<p class="text-center text-body-secondary">Pas encore de compte ? <a href="<?= site_url('inscription') ?>">Créer un compte</a></p>
<?= $this->endSection() ?>
