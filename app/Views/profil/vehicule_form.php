<?php
$vehicule = is_array($vehicule ?? null) ? $vehicule : null;
$estAjout = $vehicule === null || empty($vehicule['id']);
$action   = $action ?? ($estAjout ? 'profil/vehicules/ajouter' : 'profil/vehicules/modifier/' . $vehicule['id']);
$erreurs  = $erreurs ?? $errors ?? session('errors') ?? [];
$erreurs  = is_array($erreurs) ? $erreurs : [];

helper('form');

$couleurs = [
    'Blanc' => '#ffffff',
    'Noir'  => '#1b1f2a',
    'Gris'  => '#9aa3b5',
    'Bleu'  => '#2b59ff',
    'Rouge' => '#d93030',
    'Vert'  => '#1e9e50',
    'Autre' => null,
];
$couleur = (string) old('couleur', $vehicule['couleur'] ?? '');
foreach (array_keys($couleurs) as $nomCouleur) {
    if (mb_strtolower($couleur) === mb_strtolower($nomCouleur)) {
        $couleur = $nomCouleur;
    }
}
if ($couleur !== '' && ! array_key_exists($couleur, $couleurs)) {
    $couleur = 'Autre';
}

$moteurs = [
    'electrique' => ['libelle' => 'Électrique', 'bi' => 'bi-lightning-charge'],
    'thermique'  => ['libelle' => 'Thermique', 'bi' => 'bi-fire'],
    'hybride'    => ['libelle' => 'Hybride', 'svg' => 'hybride'],
];
$motorisation = strtolower(strtr((string) old('motorisation', $vehicule['motorisation'] ?? ''), ['é' => 'e', 'É' => 'e']));

$champ = static function (string $nom) use ($erreurs): array {
    $erreur = $erreurs[$nom] ?? null;

    return [
        'classe' => $erreur !== null ? ' is-invalid' : '',
        'aria'   => $erreur !== null ? ' aria-describedby="erreur-' . $nom . '" aria-invalid="true"' : '',
        'html'   => $erreur !== null ? '<div class="invalid-feedback d-block" id="erreur-' . esc($nom, 'attr') . '">' . esc($erreur) . '</div>' : '',
    ];
};
?>
<?= $this->extend('layouts/base_layout') ?>

<?= $this->section('titre') ?><?= $estAjout ? 'Ajouter un véhicule' : 'Modifier mon véhicule' ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="px-3 px-lg-5 py-4">
    <div class="ci-carte-centree">
        <a class="ci-lien-retour" href="<?= esc(site_url('profil/vehicules'), 'attr') ?>"><i class="bi bi-arrow-left" aria-hidden="true"></i>Mes véhicules</a>

        <div class="card mt-3">
            <div class="card-body p-4 p-lg-4">
                <h1 class="h4 fw-extrabold mb-4"><?= $estAjout ? 'Ajouter un véhicule' : 'Mon véhicule' ?></h1>

                <?= form_open($action, ['novalidate' => '']) ?>
                    <div class="row g-3 mb-3">
                        <div class="col-sm-6">
                            <?php $c = $champ('marque') ?>
                            <label class="form-label" for="marque">Marque</label>
                            <input type="text" class="form-control<?= $c['classe'] ?>" id="marque" name="marque" required maxlength="50"
                                   value="<?= esc((string) old('marque', $vehicule['marque'] ?? ''), 'attr') ?>" placeholder="Peugeot"<?= $c['aria'] ?>>
                            <?= $c['html'] ?>
                        </div>
                        <div class="col-sm-6">
                            <?php $c = $champ('modele') ?>
                            <label class="form-label" for="modele">Modèle</label>
                            <input type="text" class="form-control<?= $c['classe'] ?>" id="modele" name="modele" required maxlength="50"
                                   value="<?= esc((string) old('modele', $vehicule['modele'] ?? ''), 'attr') ?>" placeholder="208"<?= $c['aria'] ?>>
                            <?= $c['html'] ?>
                        </div>
                    </div>

                    <fieldset class="mb-3">
                        <legend class="form-label fs-6">Couleur</legend>
                        <div class="d-flex flex-wrap gap-2">
                            <?php foreach ($couleurs as $nomCouleur => $hex): ?>
                                <?php $id = 'couleur-' . mb_strtolower($nomCouleur) ?>
                                <input type="radio" class="btn-check" name="couleur" id="<?= esc($id, 'attr') ?>" value="<?= esc($nomCouleur, 'attr') ?>"
                                       autocomplete="off" <?= $couleur === $nomCouleur ? 'checked' : '' ?>>
                                <label class="ci-chip<?= $hex === null ? ' ci-chip--sans-pastille' : '' ?>" for="<?= esc($id, 'attr') ?>">
                                    <?php if ($hex !== null): ?>
                                        <svg class="ci-pastille-couleur" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><circle cx="10" cy="10" r="10" fill="<?= esc($hex, 'attr') ?>"/></svg>
                                    <?php endif ?>
                                    <?= esc($nomCouleur) ?>
                                </label>
                            <?php endforeach ?>
                        </div>
                        <?= $champ('couleur')['html'] ?>
                    </fieldset>

                    <fieldset class="mb-4">
                        <legend class="form-label fs-6">Moteur</legend>
                        <div class="row g-2">
                            <?php foreach ($moteurs as $valeur => $moteur): ?>
                                <div class="col-4">
                                    <input type="radio" class="btn-check" name="motorisation" id="moteur-<?= esc($valeur, 'attr') ?>"
                                           value="<?= esc($valeur, 'attr') ?>" autocomplete="off" <?= $motorisation === $valeur ? 'checked' : '' ?>>
                                    <label class="ci-tuile" for="moteur-<?= esc($valeur, 'attr') ?>">
                                        <?php if (isset($moteur['svg'])): ?>
                                            <?= view('profil/partials/_icone', ['nom' => $moteur['svg']], ['saveData' => false]) ?>
                                        <?php else: ?>
                                            <i class="bi <?= esc($moteur['bi'], 'attr') ?> fs-5" aria-hidden="true"></i>
                                        <?php endif ?>
                                        <?= esc($moteur['libelle']) ?>
                                    </label>
                                </div>
                            <?php endforeach ?>
                        </div>
                        <?= $champ('motorisation')['html'] ?>
                    </fieldset>

                    <div class="d-flex gap-2">
                        <a class="btn btn-outline-primary btn-lg w-50" href="<?= esc(site_url('profil/vehicules'), 'attr') ?>">Annuler</a>
                        <button type="submit" class="btn btn-primary btn-lg w-50">Enregistrer</button>
                    </div>
                <?= form_close() ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
