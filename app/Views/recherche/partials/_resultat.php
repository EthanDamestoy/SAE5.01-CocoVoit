<?php
use App\Constantes\StatutReservation;
use App\Models\UtilisateurModel;
use CodeIgniter\I18n\Time;

/**
 * Un trajet trouvé.
 * $trajet : ligne comme celles de TrajetModel (id_trajet, lieux, dates, prix_par_place, places_restantes, id_conducteur,
 *           prenom, nom, marque, modele, preferences), avec en plus :
 *           lat_depart, long_depart, lat_arrivee, long_arrivee (pour la carte),
 *           note_conducteur (moyenne des avis ou null), ma_reservation (statut de la réservation de l'utilisateur ou null).
 * $carte  : carte enregistrée de l'utilisateur (CarteService::carte()) ou null.
 * $places : nombre de passagers recherché.
 */
$depart    = Time::parse($trajet['date_heure_depart_estime']);
$arrivee   = Time::parse($trajet['date_heure_arrivee_estime']);
$minutes   = intdiv($arrivee->getTimestamp() - $depart->getTimestamp(), 60);
$duree     = $minutes >= 60 ? intdiv($minutes, 60) . ' h ' . sprintf('%02d', $minutes % 60) : $minutes . ' min';
$prix      = number_format((float) $trajet['prix_par_place'], 2, ',', ' ') . ' €';
$restantes = (int) $trajet['places_restantes'];
$reserve   = in_array($trajet['ma_reservation'], [StatutReservation::EN_ATTENTE, StatutReservation::ACCEPTEE], true);
$id        = (int) $trajet['id_trajet'];

$etat = match ($trajet['ma_reservation']) {
    StatutReservation::ACCEPTEE   => ['succes', 'Ta réservation · Acceptée'],
    StatutReservation::EN_ATTENTE => ['attente', 'Ta demande · En attente'],
    StatutReservation::REFUSEE    => ['refus', 'Ta demande · Refusée'],
    default                       => null,
};

// Le trajet régulier a sa propre étiquette.
$preferences = ['trajet_regulier' => false] + $trajet['preferences'];
?>
<article class="recherche-trajet card" id="trajet-<?= $id ?>" tabindex="-1"
         data-id="<?= $id ?>"
         data-depart="<?= esc((string) $trajet['lat_depart'], 'attr') ?>,<?= esc((string) $trajet['long_depart'], 'attr') ?>"
         data-arrivee="<?= esc((string) $trajet['lat_arrivee'], 'attr') ?>,<?= esc((string) $trajet['long_arrivee'], 'attr') ?>"
         data-heure="<?= $depart->format('H:i') ?>" data-prix="<?= esc($prix, 'attr') ?>">
    <div class="card-body">
        <?php if ($etat !== null): ?>
            <span class="recherche-etat recherche-etat-<?= $etat[0] ?> mb-2"><?= esc($etat[1]) ?></span>
        <?php endif ?>

        <div class="d-flex justify-content-between align-items-start gap-2">
            <div class="flex-grow-1 overflow-hidden">
                <div class="recherche-jour small text-body-secondary"><?= esc($depart->toLocalizedString('EEE d MMM')) ?></div>
                <ol class="recherche-horaire list-unstyled mb-0">
                    <li>
                        <time class="fw-semibold" datetime="<?= esc($depart->toDateTimeString(), 'attr') ?>"><?= $depart->format('H:i') ?></time>
                        <span class="text-truncate fw-semibold" title="<?= esc($trajet['lieu_depart'], 'attr') ?>"><?= esc($trajet['lieu_depart']) ?></span>
                    </li>
                    <li class="recherche-duree small text-body-secondary"><?= esc($duree) ?></li>
                    <li>
                        <time class="fw-semibold" datetime="<?= esc($arrivee->toDateTimeString(), 'attr') ?>"><?= $arrivee->format('H:i') ?></time>
                        <span class="text-truncate fw-semibold" title="<?= esc($trajet['lieu_arrivee'], 'attr') ?>"><?= esc($trajet['lieu_arrivee']) ?></span>
                    </li>
                </ol>
            </div>
            <div class="recherche-prix text-nowrap" title="Prix par place"><?= $prix ?></div>
        </div>

        <?php if ($trajet['preferences']['trajet_regulier']): ?>
            <span class="badge rounded-pill border border-primary text-primary bg-white mt-2">
                <i class="bi bi-arrow-repeat me-1" aria-hidden="true"></i>Trajet régulier
            </span>
        <?php endif ?>

        <div class="d-flex flex-wrap align-items-center gap-2 mt-2">
            <a class="fw-semibold text-body text-decoration-none" href="<?= site_url('profil/public/' . (int) $trajet['id_conducteur']) ?>">
                <?= esc(UtilisateurModel::nomCourt($trajet)) ?>
            </a>
            <?php if ($trajet['note_conducteur'] !== null): ?>
                <small class="text-body-secondary">
                    <i class="bi bi-star-fill text-warning" aria-hidden="true"></i>
                    <span class="visually-hidden">Note :</span><?= esc(str_replace('.', ',', (string) (float) $trajet['note_conducteur'])) ?>
                </small>
            <?php endif ?>
            <small class="text-body-secondary"><?= esc($trajet['marque']) ?> <?= esc($trajet['modele']) ?></small>
        </div>

        <?php if (array_filter($preferences)): ?>
            <div class="mt-2 small">
                <?= view('profil/partials/_preferences', ['preferences' => $preferences, 'sexe' => 'F']) ?>
            </div>
        <?php endif ?>
    </div>

    <div class="card-footer bg-white d-flex flex-wrap align-items-center justify-content-between gap-2">
        <small class="text-body-secondary">
            <?= $restantes ?> place<?= $restantes > 1 ? 's' : '' ?> libre<?= $restantes > 1 ? 's' : '' ?>
        </small>

        <?php if ($reserve): ?>
            <a class="btn btn-sm btn-outline-primary" href="<?= site_url('messages/trajet/' . $id) ?>">
                <i class="bi bi-chat-dots me-1" aria-hidden="true"></i>Discussion
            </a>
        <?php elseif ($restantes > 0): ?>
            <?= view('trajets/partials/_form_reserver', ['trajet' => $trajet, 'carte' => $carte, 'places' => $places]) ?>
        <?php else: ?>
            <span class="badge text-bg-light border">Complet</span>
        <?php endif ?>
    </div>
</article>
