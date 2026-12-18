<?php
use App\Constantes\StatutReservation;
use App\Constantes\StatutTrajet;
use App\Models\TrajetModel;
use CodeIgniter\I18n\Time;

/**
 * Carte d'un trajet (ligne de TrajetModel::duUtilisateur()).
 * $idUser : utilisateur connecté, pour afficher son rôle sur le trajet.
 */
$depart      = Time::parse($trajet['date_heure_depart_estime']);
$arrivee     = Time::parse($trajet['date_heure_arrivee_estime']);
$conducteur  = (int) $trajet['id_conducteur'] === $idUser;
$reservation = $trajet['ma_reservation'];
$discussion  = $conducteur || in_array($reservation, [StatutReservation::EN_ATTENTE, StatutReservation::ACCEPTEE], true);
$annulable   = ! $conducteur && $reservation !== null && TrajetModel::estAVenir($trajet);

$etiquettes = [];
if ($trajet['statut_trajet'] !== StatutTrajet::A_VENIR) {
    $etiquettes[] = ['text-bg-secondary', lang('Trajets.statut.' . $trajet['statut_trajet'])];
}
if ($conducteur) {
    $etiquettes[] = ['text-bg-primary', lang('Trajets.conducteur')];
} elseif ($reservation !== null) {
    $couleur = match ($reservation) {
        StatutReservation::ACCEPTEE   => 'text-bg-success',
        StatutReservation::EN_ATTENTE => 'text-bg-warning',
        default                       => 'text-bg-light border',
    };
    $etiquettes[] = [$couleur, lang('Trajets.reservation.' . $reservation)];
}
?>
<article class="card h-100">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-start gap-3 mb-3">
            <div>
                <div class="small text-body-secondary text-capitalize"><?= esc($depart->toLocalizedString('EEEE d MMMM')) ?></div>
                <div class="fs-5 fw-semibold">
                    <?= $depart->format('H:i') ?> <i class="bi bi-arrow-right small text-body-secondary" aria-label="à"></i> <?= $arrivee->format('H:i') ?>
                </div>
            </div>
            <div class="text-end">
                <div class="fs-5 fw-bold text-primary text-nowrap"><?= number_format((float) $trajet['prix_par_place'], 2, ',', ' ') ?> €</div>
                <small class="text-body-secondary">par place</small>
            </div>
        </div>

        <ul class="trajet-lieux list-unstyled mb-0">
            <li><span class="d-block text-truncate" title="<?= esc($trajet['lieu_depart'], 'attr') ?>"><?= esc($trajet['lieu_depart']) ?></span></li>
            <li><span class="d-block text-truncate" title="<?= esc($trajet['lieu_arrivee'], 'attr') ?>"><?= esc($trajet['lieu_arrivee']) ?></span></li>
        </ul>

        <?php if (array_filter($trajet['preferences'])): ?>
            <div class="mt-3">
                <?= view('profil/partials/_preferences', ['preferences' => $trajet['preferences'], 'sexe' => 'F']) ?>
            </div>
        <?php endif ?>
    </div>

    <div class="card-footer bg-white d-flex align-items-center gap-2 flex-wrap">
        <a class="d-flex align-items-center gap-2 text-body text-decoration-none me-auto" href="<?= site_url('profil/public/' . (int) $trajet['id_conducteur']) ?>">
            <?= view('profil/partials/_avatar', ['personne' => $trajet, 'taille' => 32]) ?>
            <span class="lh-sm">
                <span class="d-block fw-semibold"><?= esc($trajet['prenom']) ?> <?= esc(mb_substr($trajet['nom'], 0, 1)) ?>.</span>
                <small class="text-body-secondary"><?= esc($trajet['marque']) ?> <?= esc($trajet['modele']) ?></small>
            </span>
        </a>

        <?php foreach ($etiquettes as [$couleur, $texte]): ?>
            <span class="badge <?= $couleur ?>"><?= esc($texte) ?></span>
        <?php endforeach ?>

        <?php if ($etiquettes === [] || $conducteur): ?>
            <span class="badge text-bg-light border">
                <i class="bi bi-person me-1" aria-hidden="true"></i><?= $trajet['places_restantes'] ?> place<?= $trajet['places_restantes'] > 1 ? 's' : '' ?> libre<?= $trajet['places_restantes'] > 1 ? 's' : '' ?>
            </span>
        <?php endif ?>

        <?php if ($annulable): ?>
            <form method="post" action="<?= site_url('reservations/' . (int) $trajet['id_ma_reservation'] . '/annuler') ?>">
                <?= csrf_field() ?>
                <button class="btn btn-sm btn-outline-danger" type="submit"><?= lang('Reservations.annuler') ?></button>
            </form>
        <?php endif ?>

        <?php if ($discussion): ?>
            <a class="btn btn-sm btn-outline-primary" href="<?= site_url('messages/trajet/' . (int) $trajet['id_trajet']) ?>">
                <i class="bi bi-chat-dots" aria-hidden="true"></i><span class="visually-hidden">Discussion du trajet</span>
            </a>
        <?php endif ?>
    </div>
</article>
