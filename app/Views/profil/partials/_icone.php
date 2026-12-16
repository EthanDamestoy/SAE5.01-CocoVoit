<?php
$traces = [
    'animaux' => [
        'viewBox' => '0 0 20 20',
        'largeur' => 1.83,
        'chemins' => [
            'M7.17 8.33a1.33 1.33 0 1 1-2.67 0 1.33 1.33 0 0 1 2.67 0Z',
            'M10.5 5.42a1.33 1.33 0 1 1-2.67 0 1.33 1.33 0 0 1 2.67 0Z',
            'M14.25 6.25a1.33 1.33 0 1 1-2.67 0 1.33 1.33 0 0 1 2.67 0Z',
            'M16.33 9.58a1.33 1.33 0 1 1-2.67 0 1.33 1.33 0 0 1 2.67 0Z',
            'M6.67 14.17C6.67 11.67 8.33 10 10 10s3.33 1.67 3.33 4.17c0 1.25-1.25 1.66-3.33 1.66s-3.33-.41-3.33-1.66Z',
        ],
    ],
    'non_fumeur' => [
        'viewBox' => '0 0 20 20',
        'largeur' => 1.83,
        'chemins' => [
            'M15 12.5V15M17.5 12.5V15M2.5 12.5h10.83V15H2.5v-2.5Z',
            'M3.33 3.33l13.34 13.34',
        ],
    ],
    'bagage' => [
        'viewBox' => '0 0 20 20',
        'largeur' => 1.83,
        'chemins' => [
            'M5.83 6.67h8.34c.92 0 1.66.74 1.66 1.66V15c0 .92-.74 1.67-1.66 1.67H5.83c-.92 0-1.66-.75-1.66-1.67V8.33c0-.92.74-1.66 1.66-1.66Z',
            'M7.5 6.67v-2.5h5v2.5',
        ],
    ],
    'hybride' => [
        'viewBox' => '0 0 20 20',
        'largeur' => 1.67,
        'chemins' => [
            'M4.17 15.83c0-7.5 5-11.66 12.5-11.66 0 7.5-4.17 12.5-11.67 12.5',
            'M4.17 15.83 10 10',
        ],
    ],
    'voiture' => [
        'viewBox' => '0 0 26 26',
        'largeur' => 2.17,
        'chemins' => [
            'M5.42 17.33h15.16M6.5 17.33l1.63-5.41h9.74l1.63 5.41M7.58 17.33v2.17M18.42 17.33v2.17',
            'M9.97 17.33a1.3 1.3 0 1 1-2.6 0 1.3 1.3 0 0 1 2.6 0Z',
            'M18.63 17.33a1.3 1.3 0 1 1-2.6 0 1.3 1.3 0 0 1 2.6 0Z',
        ],
    ],
];

$icone = $traces[$nom ?? ''] ?? null;
if ($icone === null) {
    return;
}
?>
<svg class="ci-icone" viewBox="<?= esc($icone['viewBox'], 'attr') ?>" fill="none" stroke="currentColor"
     stroke-width="<?= esc((string) $icone['largeur'], 'attr') ?>" stroke-linecap="round" stroke-linejoin="round"
     aria-hidden="true" focusable="false"><?php foreach ($icone['chemins'] as $chemin): ?><path d="<?= esc($chemin, 'attr') ?>"/><?php endforeach ?></svg>
