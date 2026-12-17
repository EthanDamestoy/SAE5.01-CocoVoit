<?php
$fuseau = new DateTimeZone('Europe/Paris');
?>
<?php foreach ($messages as $m): ?>
    <?php
    $deMoi = $m['id_expediteur'] === $idUser;
    $nom   = match (true) {
        $deMoi            => 'Toi',
        $m['est_anonyme'] => 'Utilisateur anonyme',
        default           => $m['prenom'] . ' ' . mb_substr($m['nom'], 0, 1) . '.',
    };
    // Les dates d'envoi sont enregistrées dans le fuseau de l'application (UTC)
    $date = (new DateTime($m['date_envoi'], new DateTimeZone(app_timezone())))->setTimezone($fuseau);
    ?>
    <div class="d-flex gap-2 mb-3<?= $deMoi ? ' flex-row-reverse' : '' ?>" data-id-message="<?= $m['id_message'] ?>">
        <div class="flex-shrink-0"><?= view('profil/partials/_avatar', ['personne' => $m, 'taille' => 36]) ?></div>
        <div class="chat-message">
            <div class="small text-body-secondary<?= $deMoi ? ' text-end' : '' ?>">
                <span class="fw-semibold"><?= esc($nom) ?></span>
                <?php if ($m['id_expediteur'] === (int) $trajet['id_conducteur']): ?>
                    <span class="badge text-bg-primary">Conducteur</span>
                <?php endif ?>
                <?= $date->format('d/m/Y H:i') ?>
            </div>
            <?php if ($m['est_censure']): ?>
                <div class="rounded-3 px-3 py-2 border text-body-secondary fst-italic">Message supprimé par la modération</div>
            <?php else: ?>
                <div class="chat-texte rounded-3 px-3 py-2 <?= $deMoi ? 'bg-primary text-white' : 'bg-light border' ?>"><?= esc($m['contenu']) ?></div>
            <?php endif ?>
        </div>
    </div>
<?php endforeach ?>
