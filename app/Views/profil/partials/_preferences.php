<?php
$preferences = is_array($preferences ?? null) ? $preferences : [];
$colonnes    = (int) ($colonnes ?? 1);

$valeur = static function (string $cle) use ($preferences): ?bool {
    if (! array_key_exists($cle, $preferences) || $preferences[$cle] === null || $preferences[$cle] === '') {
        return null;
    }

    return filter_var($preferences[$cle], FILTER_VALIDATE_BOOLEAN);
};

$items = [];
if (($v = $valeur('discussion')) !== null) {
    $items[] = ['bi' => $v ? 'bi-chat' : 'bi-volume-mute', 'texte' => $v ? 'Aime discuter' : 'Préfère le calme'];
}
if (($v = $valeur('musique')) !== null) {
    $items[] = ['bi' => 'bi-music-note-beamed', 'texte' => $v ? 'Musique' : 'Pas de musique'];
}
if (($v = $valeur('fumeur')) !== null) {
    $items[] = $v ? ['bi' => 'bi-wind', 'texte' => 'Fumeur accepté'] : ['svg' => 'non_fumeur', 'texte' => 'Non-fumeur'];
}
if (($v = $valeur('animaux')) !== null) {
    $items[] = ['svg' => 'animaux', 'texte' => $v ? 'Animaux acceptés' : 'Pas d’animaux'];
}
$anciennesPreferences = [
    'prise_elec'      => 'Prise électrique',
    'pmr'             => 'Accès PMR',
    'trajet_regulier' => 'Trajet régulier',
    'place_arr'       => 'Place arrière',
    'femme_only'      => 'Femmes uniquement',
    'velo'            => 'Transport de vélo',
];
foreach ($anciennesPreferences as $cle => $texte) {
    if (! empty($preferences[$cle])) {
        $items[] = ['bi' => 'bi-check-circle', 'texte' => $texte];
    }
}
$tailles = ['petit' => 'Bagage petit', 'moyen' => 'Bagage moyen', 'grand' => 'Bagage grand'];
$bagage  = strtolower((string) ($preferences['bagage'] ?? ''));
if (isset($tailles[$bagage])) {
    $items[] = ['svg' => 'bagage', 'texte' => $tailles[$bagage]];
}
?>
<?php if ($items === []): ?>
    <p class="text-body-secondary small mb-0">Aucune préférence renseignée.</p>
<?php else: ?>
    <ul class="ci-liste-pref<?= $colonnes === 2 ? ' ci-liste-pref--2col' : '' ?>">
        <?php foreach ($items as $item): ?>
            <li>
                <?php if (isset($item['svg'])): ?>
                    <?= view('profil/partials/_icone', ['nom' => $item['svg']], ['saveData' => false]) ?>
                <?php else: ?>
                    <i class="bi <?= esc($item['bi'], 'attr') ?> ci-icone-bi" aria-hidden="true"></i>
                <?php endif ?>
                <span><?= esc($item['texte']) ?></span>
            </li>
        <?php endforeach ?>
    </ul>
<?php endif ?>
