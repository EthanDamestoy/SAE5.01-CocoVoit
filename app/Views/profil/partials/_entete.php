<?php
$personne = is_array($personne ?? null) ? $personne : [];
$estMoi   = (bool) ($estMoi ?? false);
$anonyme  = ! $estMoi && ! empty($personne['mode_anonyme']);
$verifie  = ! empty($personne['est_verifie']);
$badges   = $estMoi ? [] : array_filter((array) ($personne['badges'] ?? []), 'is_string');
$nom      = $anonyme ? 'Profil anonyme' : trim(($personne['prenom'] ?? '') . ' ' . ($personne['nom'] ?? ''));

$stats       = is_array($stats ?? null) ? $stats : null;
$statistiques = [];
if ($stats !== null) {
    $note = $stats['note_moyenne'] ?? null;
    $statistiques = [
        ['valeur' => $note === null ? '–' : number_format((float) $note, 1, ',', ' '), 'libelle' => 'note moyenne'],
        ['valeur' => (string) ($stats['nb_trajets_conducteur'] ?? '–'), 'libelle' => 'trajets conducteur'],
        ['valeur' => (string) ($stats['nb_trajets_passager'] ?? '–'), 'libelle' => 'trajets passager'],
    ];
}
?>
<div class="ci-hero">
    <svg class="ci-hero-vague d-none d-lg-block" viewBox="0 0 520 190" fill="none" aria-hidden="true" focusable="false">
        <path d="M0 150C0.336541 150 0.672216 149.999 1.00703 149.998M520 40C519.708 40.1946 519.417 40.3884 519.126 40.5814M10.7982 149.748C11.4675 149.717 12.1332 149.682 12.7953 149.644M22.5671 148.857C23.23 148.787 23.8891 148.714 24.5446 148.638M34.2569 147.259C34.9066 147.149 35.5526 147.036 36.195 146.919M45.7919 144.906C46.425 144.754 47.0545 144.599 47.6803 144.442M57.1054 141.771C57.7374 141.572 58.3657 141.37 58.9905 141.164M68.2251 137.826C68.8355 137.585 69.4425 137.341 70.0463 137.095M79.0132 133.138C79.6048 132.858 80.1935 132.575 80.7793 132.289M89.4984 127.769C90.0729 127.453 90.6451 127.136 91.2148 126.816M99.6687 121.847C100.228 121.504 100.785 121.16 101.34 120.814M109.596 115.504C110.141 115.143 110.686 114.781 111.23 114.418M119.347 108.905C119.887 108.534 120.425 108.163 120.964 107.791M129.036 102.209C129.574 101.837 130.113 101.466 130.653 101.095M138.77 95.5817C139.314 95.2189 139.859 94.8569 140.404 94.4959M148.66 89.1858C149.215 88.84 149.772 88.4956 150.331 88.1527M158.785 83.1836C159.355 82.8641 159.927 82.5466 160.502 82.2311M169.221 77.7106C169.806 77.4253 170.395 77.1423 170.987 76.8617M179.954 72.9052C180.557 72.6587 181.164 72.4149 181.775 72.1739M191.009 68.8357C191.634 68.6304 192.263 68.4281 192.895 68.2288M202.32 65.5585C202.945 65.4008 203.575 65.246 204.208 65.0943M213.805 63.0805C214.447 62.9644 215.093 62.8513 215.743 62.7413M225.455 61.3616C226.111 61.2858 226.77 61.2131 227.433 61.1434M237.205 60.3557C237.867 60.3181 238.532 60.2834 239.202 60.2517M248.993 60.0021C249.328 60.0007 249.663 60 250 60C250.347 60 250.694 60.0005 251.04 60.0015M261.206 60.1764C261.9 60.1983 262.59 60.2222 263.277 60.2481M273.441 60.7797C274.128 60.8257 274.811 60.8736 275.491 60.9233M285.633 61.8142C286.311 61.8837 286.985 61.9548 287.657 62.0276M297.756 63.2678C298.423 63.3592 299.088 63.4521 299.749 63.5462M309.811 65.1133C310.491 65.2279 311.167 65.3436 311.84 65.4604M321.857 67.3119C322.523 67.4422 323.187 67.5731 323.847 67.7048M333.797 69.7674C334.469 69.9115 335.139 70.0558 335.806 70.2002M345.756 72.3902C346.418 72.5373 347.078 72.684 347.736 72.8302M357.679 75.0154C358.346 75.1593 359.013 75.302 359.678 75.4435M369.65 77.4692C370.316 77.5968 370.983 77.7224 371.648 77.8459M381.693 79.5339C382.365 79.6335 383.036 79.7301 383.707 79.8237M393.82 80.9786C394.496 81.0375 395.172 81.0925 395.849 81.1436M406.025 81.5908C406.7 81.5983 407.375 81.6012 408.053 81.5995M418.22 81.2139C418.899 81.1636 419.58 81.1082 420.264 81.0475M430.347 79.7818C431.011 79.6739 431.678 79.5609 432.347 79.4426M442.313 77.3206C442.976 77.1557 443.642 76.9856 444.311 76.81M454.044 73.9276C454.679 73.7187 455.316 73.5049 455.956 73.2861M465.492 69.7358C466.123 69.482 466.757 69.2235 467.393 68.9601M476.709 64.8506C477.334 64.5581 477.962 64.2612 478.593 63.9597M487.678 59.3942C488.273 59.0811 488.871 58.764 489.471 58.443M498.395 53.4751C498.966 53.1453 499.539 52.812 500.114 52.4753M508.871 47.1817C509.431 46.8328 509.993 46.4807 510.557 46.1253" stroke="#fff" stroke-opacity=".35" stroke-width="3" stroke-linecap="round"/>
    </svg>
    <?php if (! empty($urlRetour)): ?>
        <div class="ci-hero-retour">
            <a class="btn btn-sm text-white fw-bold d-none d-lg-inline-flex align-items-center gap-2" href="<?= esc($urlRetour, 'attr') ?>">
                <i class="bi bi-arrow-left" aria-hidden="true"></i><?= esc($libelleRetour ?? 'Retour') ?>
            </a>
            <a class="btn btn-light bg-white border-0 d-lg-none" href="<?= esc($urlRetour, 'attr') ?>" aria-label="<?= esc($libelleRetour ?? 'Retour', 'attr') ?>">
                <i class="bi bi-chevron-left" aria-hidden="true"></i>
            </a>
        </div>
    <?php endif ?>
</div>

<div class="ci-identite px-3 px-lg-5">
    <div class="d-flex flex-column flex-lg-row align-items-center align-items-lg-end gap-2 gap-lg-4 text-center text-lg-start">
        <?= view('profil/partials/_avatar', ['personne' => $personne, 'taille' => 'xl', 'variante' => $estMoi ? 'or' : 'vert', 'anonyme' => $anonyme], ['saveData' => false]) ?>

        <div class="pb-lg-1">
            <h1 class="ci-nom"><?= esc($nom !== '' ? $nom : 'Utilisateur') ?></h1>
            <?php if ($estMoi): ?>
                <?php if ($verifie || ! empty($personne['formation'])): ?>
                    <p class="d-flex align-items-center justify-content-center justify-content-lg-start gap-2 text-body-secondary small mb-0 mt-1">
                        <?php if ($verifie): ?><i class="bi bi-shield-check text-primary" aria-hidden="true"></i><span>Profil vérifié</span><?php endif ?>
                        <?php if (! empty($personne['formation'])): ?>
                            <span class="d-none d-lg-inline"><?= $verifie ? '· ' : '' ?><?= esc($personne['formation']) ?></span>
                        <?php endif ?>
                    </p>
                <?php endif ?>
            <?php elseif ($badges !== [] || $verifie): ?>
                <ul class="list-unstyled d-flex flex-wrap justify-content-center justify-content-lg-start gap-2 mb-0 mt-2">
                    <?php foreach ($badges as $badge): ?>
                        <li class="ci-badge ci-badge--or"><i class="bi bi-award" aria-hidden="true"></i><?= esc($badge) ?></li>
                    <?php endforeach ?>
                    <?php if ($verifie): ?>
                        <li class="ci-badge ci-badge--vert"><i class="bi bi-shield-check" aria-hidden="true"></i>Profil vérifié</li>
                    <?php endif ?>
                </ul>
            <?php endif ?>
        </div>

        <?php if ($statistiques !== []): ?>
            <dl class="d-flex justify-content-between justify-content-lg-end gap-3 gap-lg-5 w-100 w-lg-auto ms-lg-auto mb-0 mt-2 mt-lg-0 pb-lg-1 text-center text-lg-start">
                <?php foreach ($statistiques as $statistique): ?>
                    <div class="d-flex flex-column-reverse">
                        <dt class="ci-stat-libelle fw-normal"><?= esc($statistique['libelle']) ?></dt>
                        <dd class="ci-stat-valeur mb-0"><?= esc($statistique['valeur']) ?></dd>
                    </div>
                <?php endforeach ?>
            </dl>
        <?php endif ?>
    </div>
</div>
