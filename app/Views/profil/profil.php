<?php helper('form') ?>
<?= $this->extend('layouts/base_layout') ?>

<?= $this->section('content') ?>
<div class="d-lg-none">
    <?= view('profil/partials/_menu', ['actif' => 'profil']) ?>
</div>

<?= view('profil/partials/_entete', [
    'titre' => $editing ? 'Modifier mon profil' : 'Mon profil',
    'description' => $editing ? 'Mettez à jour vos informations personnelles et vos préférences.' : 'Vos informations personnelles et vos préférences de covoiturage.',
    'actionUrl' => $editing ? null : 'profil/edit',
    'actionLabel' => 'Modifier mon profil',
]) ?>

<div class="card">
    <div class="card-body">
        <?php if ($editing): ?>
            <?= form_open_multipart('profil/update') ?>
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label" for="nom">Nom</label>
                        <input class="form-control" type="text" id="nom" name="nom" maxlength="50" required value="<?= esc(old('nom', $utilisateur['nom'])) ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="prenom">Prénom</label>
                        <input class="form-control" type="text" id="prenom" name="prenom" maxlength="50" required value="<?= esc(old('prenom', $utilisateur['prenom'])) ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="email_facultatif">Email secondaire</label>
                        <input class="form-control" type="email" id="email_facultatif" name="email_facultatif" maxlength="100" value="<?= esc(old('email_facultatif', $utilisateur['email_facultatif'] ?? '')) ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="photo">Photo de profil</label>
                        <input class="form-control" type="file" id="photo" name="photo" accept="image/jpeg,image/png,image/webp">
                        <div class="form-text">JPEG, PNG ou WebP, 2 Mo max.</div>
                        <?php if (! empty($utilisateur['photo'])): ?>
                            <div class="form-check mt-2">
                                <input class="form-check-input" type="checkbox" id="retirer_photo" name="retirer_photo" value="1">
                                <label class="form-check-label" for="retirer_photo">Retirer la photo actuelle</label>
                            </div>
                        <?php endif ?>
                    </div>
                    <div class="col-12">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" role="switch" id="est_anonyme" name="est_anonyme" value="1" <?= old('est_anonyme', $utilisateur['est_anonyme']) ? 'checked' : '' ?>>
                            <label class="form-check-label" for="est_anonyme">Profil anonyme (nom et photo masqués)</label>
                        </div>
                    </div>
                </div>

                <h2 class="h5">Préférences</h2>
                <?= view('profil/partials/_preferences', ['preferences' => $preferences, 'sexe' => $utilisateur['sexe'] ?? null, 'edition' => true]) ?>

                <div class="mt-4">
                    <button class="btn btn-primary" type="submit">Enregistrer</button>
                    <a class="btn btn-outline-secondary" href="<?= site_url('profil') ?>">Annuler</a>
                </div>
            <?= form_close() ?>
        <?php else: ?>
            <div class="d-flex align-items-center gap-3 mb-4">
                <?= view('profil/partials/_avatar', ['personne' => $utilisateur, 'taille' => 72]) ?>
                <div class="flex-grow-1">
                    <h2 class="h4 mb-0"><?= esc($utilisateur['prenom'] . ' ' . $utilisateur['nom']) ?></h2>
                    <?php if ($utilisateur['est_anonyme']): ?>
                        <span class="badge text-bg-secondary">Profil anonyme</span>
                    <?php endif ?>
                </div>
            </div>

            <dl class="row">
                <dt class="col-sm-3">Email universitaire</dt>
                <dd class="col-sm-9"><?= esc($utilisateur['email_univ']) ?></dd>
                <dt class="col-sm-3">Email secondaire</dt>
                <dd class="col-sm-9"><?= esc($utilisateur['email_facultatif'] ?: 'Non renseigné') ?></dd>

				<dt class="col-sm-3">Sexe</dt>
                <dd class="col-sm-9"><?= esc($utilisateur['sexe'] ?: 'Non renseigné') ?></dd>
            </dl>

            <h2 class="h5">Préférences</h2>
            <?= view('profil/partials/_preferences', ['preferences' => $preferences, 'sexe' => $utilisateur['sexe'] ?? null]) ?>

            <h2 class="h5 mt-4">Véhicules</h2>
            <?php if ($vehicules): ?>
                <ul class="mb-0">
                    <?php foreach ($vehicules as $v): ?>
                        <li><?= esc($v['marque'] . ' ' . $v['modele']) ?> (<?= esc($v['couleur']) ?>, <?= (int) $v['nb_places'] ?> places)</li>
                    <?php endforeach ?>
                </ul>
            <?php else: ?>
                <p class="text-body-secondary mb-0">Aucun véhicule. <a href="<?= site_url('profil/vehicules') ?>">Ajouter un véhicule</a></p>
            <?php endif ?>
        <?php endif ?>
    </div>
</div>
<?= $this->endSection() ?>
