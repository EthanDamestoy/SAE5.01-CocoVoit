<?php
$vehicule = is_array($vehicule ?? null) ? $vehicule : [];
$libelle  = $libelle ?? 'Véhicule';

$description = trim(trim(($vehicule['marque'] ?? '') . ' ' . ($vehicule['modele'] ?? '')));
if (! empty($vehicule['couleur'])) {
    $description .= ($description !== '' ? ' · ' : '') . mb_convert_case((string) $vehicule['couleur'], MB_CASE_TITLE);
}

$motorisation = strtolower(strtr((string) ($vehicule['motorisation'] ?? ''), ['é' => 'e', 'É' => 'e']));
$moteurs      = [
    'electrique' => ['texte' => 'Électrique', 'icone' => '<i class="bi bi-lightning-charge-fill" aria-hidden="true"></i>', 'classe' => 'ci-badge--succes'],
    'hybride'    => ['texte' => 'Hybride', 'icone' => view('profil/partials/_icone', ['nom' => 'hybride'], ['saveData' => false]), 'classe' => 'ci-badge--succes'],
    'thermique'  => ['texte' => 'Thermique', 'icone' => '<i class="bi bi-fire" aria-hidden="true"></i>', 'classe' => 'ci-badge--neutre'],
];
$moteur = $moteurs[$motorisation] ?? null;
?>
<div class="d-flex align-items-center gap-3">
    <span class="ci-vehicule-icone" aria-hidden="true"><?= view('profil/partials/_icone', ['nom' => 'voiture'], ['saveData' => false]) ?></span>
    <div class="flex-grow-1 min-w-0">
        <span class="d-block text-body-secondary small"><?= esc($libelle) ?></span>
        <span class="d-block fw-bold"><?= esc($description !== '' ? $description : 'Véhicule non renseigné') ?></span>
        <?php if ($moteur !== null): ?>
            <span class="ci-badge <?= esc($moteur['classe'], 'attr') ?> mt-1"><?= $moteur['icone'] ?><?= esc($moteur['texte']) ?></span>
        <?php endif ?>
    </div>
    <?php if (! empty($urlModifier)): ?>
        <a class="ci-lien-action" href="<?= esc($urlModifier, 'attr') ?>">Modifier<span class="visually-hidden"> <?= esc(mb_strtolower($libelleModifier ?? 'mon véhicule')) ?></span></a>
    <?php endif ?>
</div>
