<?php
$onglets = [
    'profil'    => ['profil', 'Mon profil', 'bi-person'],
    'vehicules' => ['profil/vehicules', 'Mes véhicules', 'bi-car-front'],
    'avis'      => ['profil/avis', 'Mes avis', 'bi-star'],
    'compte'    => ['profil/compte', 'Compte', 'bi-gear'],
];
$classes = ! empty($vertical) ? 'nav nav-pills flex-column gap-1' : 'nav nav-pills mb-4';
?>
<ul class="<?= esc($classes, 'attr') ?>">
    <?php foreach ($onglets as $cle => [$url, $libelle, $icone]): ?>
        <li class="nav-item">
            <a class="nav-link d-flex align-items-center gap-2<?= ! empty($vertical) ? ' small px-2' : '' ?><?= $actif === $cle ? ' active' : ' text-body-secondary' ?>"
               href="<?= site_url($url) ?>"<?= $actif === $cle ? ' aria-current="page"' : '' ?>>
                <i class="bi <?= esc($icone, 'attr') ?>" aria-hidden="true"></i><?= esc($libelle) ?>
            </a>
        </li>
    <?php endforeach ?>
</ul>
