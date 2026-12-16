<?php
$note    = max(0.0, min(5.0, round(((float) ($note ?? 0)) * 2) / 2));
$pleines = (int) floor($note);
$demi    = ($note - $pleines) >= 0.5;
$vides   = 5 - $pleines - ($demi ? 1 : 0);
$texte   = 'Note : ' . number_format($note, $demi ? 1 : 0, ',', ' ') . ' sur 5';
?>
<span class="ci-etoiles" role="img" aria-label="<?= esc($texte, 'attr') ?>"><?= str_repeat('<i class="bi bi-star-fill" aria-hidden="true"></i>', $pleines) ?><?= $demi ? '<i class="bi bi-star-half" aria-hidden="true"></i>' : '' ?><?= str_repeat('<i class="bi bi-star" aria-hidden="true"></i>', $vides) ?></span>
