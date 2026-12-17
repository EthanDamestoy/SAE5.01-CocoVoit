<?php
$taille ??= 64;
$anonyme = ! empty($personne['est_anonyme']);
$photo   = $anonyme ? null : ($personne['photo'] ?? null);

if ($photo && ! str_starts_with($photo, 'data:image/')) {
    $photo = null;
}
$initiales = $anonyme ? '?' : (mb_strtoupper(mb_substr($personne['prenom'] ?? '', 0, 1) . mb_substr($personne['nom'] ?? '', 0, 1)) ?: '?');
?>
<?php if ($photo): ?>
    <img src="<?= esc($photo, 'attr') ?>" alt="" class="rounded-circle object-fit-cover flex-shrink-0" width="<?= $taille ?>" height="<?= $taille ?>">
<?php else: ?>
    <span class="rounded-circle bg-secondary-subtle flex-shrink-0 d-inline-flex align-items-center justify-content-center fw-bold" style="width: <?= $taille ?>px; height: <?= $taille ?>px"><?= esc($initiales) ?></span>
<?php endif ?>
