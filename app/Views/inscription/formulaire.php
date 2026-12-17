<?php
use App\Constantes\Compte;

/**
 * @var array<string, string>     $donnees
 * @var array<int|string, string> $erreurs
 */
?>
<?= $this->extend('layouts/auth_layout') ?>

<?= $this->section('titre') ?>Inscription<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?= view('profil/partials/_entete', [
    'titre'       => 'Inscription',
    'description' => lang('Inscription.emailReserve'),
]) ?>

<div class="card mb-3">
    <div class="card-body">
        <form method="post" action="<?= site_url('inscription') ?>">
            <?= csrf_field() ?>
            <div class="row g-3 mb-3">
                <div class="col-sm-6">
                    <label class="form-label" for="nom">Nom</label>
                    <input class="form-control" id="nom" name="nom" maxlength="<?= Compte::NOM_MAX ?>" required autofocus value="<?= esc($donnees['nom'] ?? '', 'attr') ?>">
                </div>
                <div class="col-sm-6">
                    <label class="form-label" for="prenom">Prénom</label>
                    <input class="form-control" id="prenom" name="prenom" maxlength="<?= Compte::NOM_MAX ?>" required value="<?= esc($donnees['prenom'] ?? '', 'attr') ?>">
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label" for="email_univ">Adresse universitaire</label>
                <input class="form-control" type="email" id="email_univ" name="email_univ" maxlength="<?= Compte::EMAIL_MAX ?>" required placeholder="prenom.nom<?= Compte::DOMAINE_EMAIL ?>" data-domaine="<?= Compte::DOMAINE_EMAIL ?>" value="<?= esc($donnees['email_univ'] ?? '', 'attr') ?>">
            </div>
            <div class="mb-3">
                <label class="form-label" for="sexe">Sexe</label>
                <select class="form-select" id="sexe" name="sexe" required>
                    <option value="">Choisir</option>
                    <option value="F" <?= ($donnees['sexe'] ?? '') === 'F' ? 'selected' : '' ?>>Femme</option>
                    <option value="M" <?= ($donnees['sexe'] ?? '') === 'M' ? 'selected' : '' ?>>Homme</option>
                    <option value="N" <?= ($donnees['sexe'] ?? '') === 'N' ? 'selected' : '' ?>>Non précisé</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label" for="mot_de_passe">Mot de passe</label>
                <input class="form-control" type="password" id="mot_de_passe" name="mot_de_passe" minlength="<?= Compte::MOT_DE_PASSE_MIN ?>" required autocomplete="new-password" aria-describedby="aide-mdp">
                <div class="form-text" id="aide-mdp"><?= lang('Compte.motDePasseAide', ['min' => Compte::MOT_DE_PASSE_MIN]) ?></div>
            </div>
            <div class="mb-3">
                <label class="form-label" for="confirmation">Confirmation</label>
                <input class="form-control" type="password" id="confirmation" name="confirmation" minlength="<?= Compte::MOT_DE_PASSE_MIN ?>" required autocomplete="new-password">
            </div>
            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" id="cgu" name="cgu" value="1" required <?= ($donnees['cgu'] ?? '') === '1' ? 'checked' : '' ?>>
                <label class="form-check-label" for="cgu">J'accepte les <a href="<?= site_url('cgu') ?>" target="_blank">conditions générales d'utilisation</a></label>
            </div>
            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" id="confidentialite" name="confidentialite" value="1" required <?= ($donnees['confidentialite'] ?? '') === '1' ? 'checked' : '' ?>>
                <label class="form-check-label" for="confidentialite">J'accepte la <a href="<?= site_url('confidentialite') ?>" target="_blank">politique de confidentialité</a></label>
            </div>
            <button class="btn btn-primary w-100" type="submit">Recevoir mon code</button>
        </form>
    </div>
</div>

<p class="text-center text-body-secondary">Déjà un compte ? <a href="<?= site_url('connexion') ?>">Se connecter</a></p>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('js/inscription.js') ?>"></script>
<?= $this->endSection() ?>
