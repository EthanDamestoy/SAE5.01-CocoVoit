<?= $this->extend('layouts/auth_layout') ?>

<?= $this->section('titre') ?>Inscription terminée<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?= view('profil/partials/_entete', [
    'titre'       => 'Adresse vérifiée',
    'description' => 'Ton inscription est terminée.',
]) ?>

<a class="btn btn-primary w-100" href="<?= site_url('connexion') ?>">Se connecter</a>
<?= $this->endSection() ?>
