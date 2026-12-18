<?php
/**
 * Formulaire de réservation d'un trajet : mène au paiement Stripe.
 * $trajet : ligne avec id_trajet, prix_par_place et places_restantes.
 * $carte  : facultatif, carte enregistrée (CarteService::carte()) qui sera débitée directement.
 * $places : facultatif, nombre de places choisi d'avance.
 */
$restantes = (int) $trajet['places_restantes'];
$carte ??= null;
$places = min((int) ($places ?? 1), $restantes);
?>
<?php if ($restantes > 0): ?>
    <form class="d-flex align-items-center gap-2" method="post" action="<?= site_url('trajets/' . (int) $trajet['id_trajet'] . '/reserver') ?>">
        <?= csrf_field() ?>
        <label class="visually-hidden" for="places-<?= (int) $trajet['id_trajet'] ?>"><?= lang('Reservations.champPlaces') ?></label>
        <select class="form-select form-select-sm w-auto" id="places-<?= (int) $trajet['id_trajet'] ?>" name="places">
            <?php for ($n = 1; $n <= $restantes; $n++): ?>
                <option value="<?= $n ?>"<?= $n === $places ? ' selected' : '' ?>><?= $n ?> place<?= $n > 1 ? 's' : '' ?></option>
            <?php endfor ?>
        </select>
        <button class="btn btn-sm btn-primary text-nowrap" type="submit">
            <i class="bi bi-credit-card me-1" aria-hidden="true"></i><?= lang('Reservations.reserver') ?>
        </button>
        <?php if ($carte !== null): ?>
            <small class="text-body-secondary text-nowrap"><?= esc(ucfirst($carte['marque'])) ?> •••• <?= esc($carte['fin']) ?></small>
        <?php endif ?>
    </form>
<?php endif ?>
