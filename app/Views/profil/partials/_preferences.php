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
];
$preferences ??= [];
$sexe        ??= null;

// L'option « Femmes uniquement » n'est proposée qu'aux utilisatrices
if ($sexe !== 'F') {
    unset($libelles['femme_only']);
}
?>
<?php if (! empty($edition)): ?>
    <div class="row">
        <?php foreach ($libelles as $champ => $libelle): ?>
            <div class="col-sm-6">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="<?= $champ ?>" name="<?= $champ ?>" value="1" <?= old($champ, $preferences[$champ] ?? false) ? 'checked' : '' ?>>
                    <label class="form-check-label" for="<?= $champ ?>"><?= esc($libelle) ?></label>
                </div>
            </div>
        <?php endforeach ?>
    </div>
<?php else: ?>
    <?php $actives = array_intersect_key($libelles, array_filter($preferences)) ?>
    <?php if ($actives): ?>
        <?php foreach ($actives as $libelle): ?>
            <span class="badge text-bg-light border me-1 mb-1"><?= esc($libelle) ?></span>
        <?php endforeach ?>
    <?php else: ?>
        <p class="text-body-secondary mb-0">Aucune préférence.</p>
    <?php endif ?>
<?php endif ?>
