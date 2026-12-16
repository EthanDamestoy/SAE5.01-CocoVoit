<?php
$taille ??= 64;
$anonyme = ! empty($personne['est_anonyme']);
$photo   = $anonyme ? null : ($personne['photo'] ?? null);
// Chemin relatif à public/ (ex. uploads/photos/xxx.jpg)
if ($photo && ! preg_match('#^https?://#i', $photo)) {
    $photo = base_url($photo);
}
$initiales = $anonyme ? '?' : mb_strtoupper(mb_substr($personne['prenom'] ?? '', 0, 1) . mb_substr($personne['nom'] ?? '', 0, 1));
?>
<?php if ($photo): ?>
    <img src="<?= esc($photo, 'attr') ?>" alt="" class="rounded-circle object-fit-cover" width="<?= $taille ?>" height="<?= $taille ?>">
<?php else: ?>
    <span class="rounded-circle bg-secondary-subtle d-inline-flex align-items-center justify-content-center fw-bold" style="width: <?= $taille ?>px; height: <?= $taille ?>px"><?= esc($initiales) ?></span>
<?php endif ?>
