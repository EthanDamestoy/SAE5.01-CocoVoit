<?php
$personne = is_array($personne ?? null) ? $personne : [];
$taille   = in_array($taille ?? null, ['sm', 'md', 'lg', 'xl'], true) ? $taille : 'sm';
$anonyme  = $anonyme ?? ! empty($personne['mode_anonyme']);
$variante = in_array($variante ?? null, ['or', 'vert', 'sable'], true)
    ? $variante
    : (((int) ($personne['id'] ?? 0)) % 2 === 0 ? 'vert' : 'sable');

$prenom    = trim((string) ($personne['prenom'] ?? ''));
$nom       = trim((string) ($personne['nom'] ?? ''));
$initiales = mb_strtoupper(mb_substr($prenom, 0, 1) . mb_substr($nom, 0, 1));
?>
<span class="ci-avatar ci-avatar--<?= esc($taille, 'attr') ?> ci-avatar--<?= esc($variante, 'attr') ?>" aria-hidden="true"><?php if ($anonyme): ?><i class="bi bi-person"></i><?php elseif (! empty($personne['photo'])): ?><img src="<?= esc($personne['photo'], 'attr') ?>" alt=""><?php else: ?><?= esc($initiales !== '' ? $initiales : '?') ?><?php endif ?></span>
