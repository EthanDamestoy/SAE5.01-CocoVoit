<?php
$libelles = [
    'prise_elec'      => 'Prise électrique',
    'pmr'             => 'Accès PMR',
    'fumeur'          => 'Fumeurs acceptés',
    'animaux'         => 'Animaux acceptés',
    'trajet_regulier' => 'Trajet régulier',
    'place_arr'       => 'Place arrière',
    'femme_only'      => 'Femmes uniquement',
    'velo'            => 'Transport de vélo',
    'bagage'          => 'Bagages acceptés',
];
$icones = [
    'prise_elec'      => 'bi-plug',
    'pmr'             => 'bi-universal-access',
    'fumeur'          => 'bi-wind',
    'animaux'         => 'bi-heart',
    'trajet_regulier' => 'bi-arrow-repeat',
    'place_arr'       => 'bi-people',
    'femme_only'      => 'bi-gender-female',
    'velo'            => 'bi-bicycle',
    'bagage'          => 'bi-luggage',
];
$preferences ??= [];
$sexe        ??= null;
$masquees    ??= [];

if ($sexe !== 'F') {
    $masquees[] = 'femme_only';
}
$libelles = array_diff_key($libelles, array_flip($masquees));
?>
<?php if (! empty($edition)): ?>
    <ul class="list-group list-group-flush">
        <?php foreach ($libelles as $champ => $libelle): ?>
            <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                <label class="form-check-label d-flex align-items-center gap-2" for="<?= $champ ?>">
                    <i class="bi <?= $icones[$champ] ?> text-body-secondary" aria-hidden="true"></i><?= esc($libelle) ?>
                </label>
                <div class="form-check form-switch mb-0">
                    <input class="form-check-input" type="checkbox" role="switch" id="<?= $champ ?>" name="<?= $champ ?>" value="1" <?= old($champ, $preferences[$champ] ?? false) ? 'checked' : '' ?>>
                </div>
            </li>
        <?php endforeach ?>
    </ul>
<?php else: ?>
    <?php $actives = array_intersect_key($libelles, array_filter($preferences)) ?>
    <?php if ($actives): ?>
        <?php foreach ($actives as $champ => $libelle): ?>
            <span class="badge text-bg-light border me-1 mb-1"><i class="bi <?= $icones[$champ] ?> me-1" aria-hidden="true"></i><?= esc($libelle) ?></span>
        <?php endforeach ?>
    <?php else: ?>
        <p class="text-body-secondary mb-0">Aucune préférence.</p>
    <?php endif ?>
<?php endif ?>
