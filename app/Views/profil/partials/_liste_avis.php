<?php
use CodeIgniter\I18n\Time;

$avis         = is_array($avis ?? null) ? array_values($avis) : [];
$sens         = ($sens ?? 'recu') === 'donne' ? 'donne' : 'recu';
$afficherDate = $afficherDate ?? true;
$limite       = isset($limite) ? max(0, (int) $limite) : null;
$idListe      = $idListe ?? 'liste-avis';
$messageVide  = $messageVide ?? ($sens === 'recu' ? 'Aucun avis reçu pour le moment.' : 'Tu n’as encore donné aucun avis.');

$personne = static function (array $a, string $role): array {
    if (isset($a[$role]) && is_array($a[$role])) {
        return $a[$role];
    }

    return [
        'id'     => $a[$role . '_id'] ?? 0,
        'prenom' => $a[$role . '_prenom'] ?? '',
        'nom'    => $a[$role . '_nom'] ?? '',
        'photo'  => $a[$role . '_photo'] ?? null,
    ];
};

$dateCourte = static function (?string $date): string {
    if ($date === null || $date === '') {
        return '';
    }
    try {
        return Time::parse($date, null, 'fr_FR')->toLocalizedString('d MMM');
    } catch (Throwable) {
        return '';
    }
};

$visibles = $limite === null ? $avis : array_slice($avis, 0, $limite);
$caches   = $limite === null ? [] : array_slice($avis, $limite);

$ligne = static function (array $a) use ($personne, $dateCourte, $sens, $afficherDate): string {
    $p     = $personne($a, $sens === 'recu' ? 'auteur' : 'destinataire');
    $nom   = trim(($p['prenom'] ?? '') . ' ' . ($p['nom'] ?? ''));
    $date  = $afficherDate ? $dateCourte($a['date'] ?? $a['created_at'] ?? null) : '';
    $html  = '<li class="ci-avis d-flex gap-3">';
    $html .= view('profil/partials/_avatar', ['personne' => $p, 'taille' => 'sm', 'variante' => null, 'anonyme' => null], ['saveData' => false]);
    $html .= '<div class="flex-grow-1 min-w-0">';
    $html .= '<div class="d-flex flex-wrap align-items-center column-gap-2">';
    $html .= '<span class="fw-bold small">' . ($sens === 'donne' ? '<span class="visually-hidden">Avis donné à </span>' : '') . esc($nom !== '' ? $nom : 'Utilisateur') . '</span>';
    $html .= view('profil/partials/_etoiles', ['note' => $a['note'] ?? 0], ['saveData' => false]);
    if ($date !== '') {
        $html .= '<span class="ms-auto text-body-secondary ci-texte-xs">' . esc($date) . '</span>';
    }
    $html .= '</div>';
    if (! empty($a['trajet'])) {
        $html .= '<div class="text-body-secondary ci-texte-xs">' . esc($a['trajet']) . '</div>';
    }
    if (isset($a['commentaire']) && trim((string) $a['commentaire']) !== '') {
        $html .= '<p class="text-body-secondary small mb-0 mt-1">' . esc($a['commentaire']) . '</p>';
    }
    $html .= '</div></li>';

    return $html;
};
?>
<?php if ($avis === []): ?>
    <p class="text-body-secondary small mb-0 pt-3 border-top"><?= esc($messageVide) ?></p>
<?php else: ?>
    <ul class="list-unstyled mb-0">
        <?php foreach ($visibles as $a): ?>
            <?= $ligne((array) $a) ?>
        <?php endforeach ?>
    </ul>
    <?php if ($caches !== []): ?>
        <div class="collapse" id="<?= esc($idListe, 'attr') ?>-suite">
            <ul class="list-unstyled mb-0">
                <?php foreach ($caches as $a): ?>
                    <?= $ligne((array) $a) ?>
                <?php endforeach ?>
            </ul>
        </div>
        <button type="button" class="btn btn-light w-100 mt-2" data-bs-toggle="collapse"
                data-bs-target="#<?= esc($idListe, 'attr') ?>-suite" aria-expanded="false"
                aria-controls="<?= esc($idListe, 'attr') ?>-suite"
                data-ci-libelle-ouvert="Replier les avis">
            Dérouler les autres avis
        </button>
    <?php endif ?>
<?php endif ?>
