<?php
$erreurs = $erreurs ?? $errors ?? session('errors') ?? [];
$erreurs = is_array($erreurs) ? $erreurs : [];

helper('form');

$champs = [
    'mot_de_passe_actuel'       => ['libelle' => 'Mot de passe actuel', 'autocomplete' => 'current-password', 'aide' => null],
    'nouveau_mot_de_passe'      => ['libelle' => 'Nouveau mot de passe', 'autocomplete' => 'new-password', 'aide' => 'Au moins 8 caractères.'],
    'confirmation_mot_de_passe' => ['libelle' => 'Confirme le nouveau mot de passe', 'autocomplete' => 'new-password', 'aide' => null],
];
?>
<?= $this->extend('layouts/base_layout') ?>

<?= $this->section('titre') ?>Changer mon mot de passe<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="px-3 px-lg-5 py-4">
    <div class="ci-carte-centree">
        <a class="ci-lien-retour" href="<?= esc(site_url('profil/compte'), 'attr') ?>"><i class="bi bi-arrow-left" aria-hidden="true"></i>Mon compte</a>

        <div class="card mt-3">
            <div class="card-body p-4">
                <h1 class="h4 fw-extrabold mb-1">Changer mon mot de passe</h1>
                <p class="text-body-secondary small mb-4">Tu resteras connecté sur cet appareil.</p>

                <?= form_open('profil/mot-de-passe', ['novalidate' => '']) ?>
                    <?php foreach ($champs as $nom => $champ): ?>
                        <?php
                        $erreur  = $erreurs[$nom] ?? null;
                        $decrits = trim(($champ['aide'] !== null ? 'aide-' . $nom : '') . ($erreur !== null ? ' erreur-' . $nom : ''));
                        ?>
                        <div class="mb-3">
                            <label class="form-label" for="<?= esc($nom, 'attr') ?>"><?= esc($champ['libelle']) ?></label>
                            <div class="input-group">
                                <input type="password" class="form-control border-end-0<?= $erreur !== null ? ' is-invalid' : '' ?>"
                                       id="<?= esc($nom, 'attr') ?>" name="<?= esc($nom, 'attr') ?>" required
                                       autocomplete="<?= esc($champ['autocomplete'], 'attr') ?>"
                                       <?= $nom !== 'mot_de_passe_actuel' ? 'minlength="8"' : '' ?>
                                       <?= $decrits !== '' ? 'aria-describedby="' . esc($decrits, 'attr') . '"' : '' ?>
                                       <?= $erreur !== null ? 'aria-invalid="true"' : '' ?>>
                                <button type="button" class="btn btn-outline-secondary border-start-0 text-body-secondary ci-btn-mdp<?= $erreur !== null ? ' border-danger' : '' ?>"
                                        data-ci-voir-mdp="<?= esc($nom, 'attr') ?>" aria-pressed="false"
                                        aria-label="Afficher le mot de passe (<?= esc(mb_strtolower($champ['libelle']), 'attr') ?>)">
                                    <i class="bi bi-eye" aria-hidden="true"></i>
                                </button>
                            </div>
                            <?php if ($champ['aide'] !== null): ?>
                                <div class="form-text" id="aide-<?= esc($nom, 'attr') ?>"><?= esc($champ['aide']) ?></div>
                            <?php endif ?>
                            <?php if ($erreur !== null): ?>
                                <div class="invalid-feedback d-block" id="erreur-<?= esc($nom, 'attr') ?>"><?= esc($erreur) ?></div>
                            <?php endif ?>
                        </div>
                    <?php endforeach ?>

                    <div class="d-flex gap-2 mt-4">
                        <a class="btn btn-outline-primary btn-lg w-50" href="<?= esc(site_url('profil/compte'), 'attr') ?>">Annuler</a>
                        <button type="submit" class="btn btn-primary btn-lg w-50">Enregistrer</button>
                    </div>
                <?= form_close() ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
