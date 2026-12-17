<?= $this->extend('layouts/base_layout') ?>

<?= $this->section('content') ?>
<?= view('profil/partials/_entete', [
    'titre' => 'Messages',
    'description' => 'Une discussion par trajet, avec le conducteur et les passagers.',
]) ?>

<?php if ($discussions === []): ?>
    <div class="card">
        <div class="card-body text-center text-body-secondary py-5">
            <i class="bi bi-chat-dots fs-1" aria-hidden="true"></i>
            <p class="mb-0 mt-2">Aucune discussion. Elles apparaissent quand tu proposes ou réserves un trajet.</p>
        </div>
    </div>
<?php else: ?>
    <div class="list-group">
        <?php foreach ($discussions as $d): ?>
            <a class="list-group-item list-group-item-action py-3" href="<?= site_url('messages/trajet/' . (int) $d['id_trajet']) ?>">
                <span class="d-flex justify-content-between gap-3">
                    <span class="fw-semibold"><?= esc($d['lieu_depart']) ?> → <?= esc($d['lieu_arrivee']) ?></span>
                    <small class="text-body-secondary text-nowrap">Départ le <?= date('d/m/Y à H:i', strtotime($d['date_heure_depart_estime'])) ?></small>
                </span>
                <span class="d-block text-body-secondary text-truncate">
                    <?php if ($d['dernier_envoi'] === null): ?>
                        Aucun message
                    <?php elseif ($d['dernier_censure'] === 't'): ?>
                        <em>Message supprimé par la modération</em>
                    <?php else: ?>
                        <?= esc($d['dernier_contenu']) ?>
                    <?php endif ?>
                </span>
            </a>
        <?php endforeach ?>
    </div>
<?php endif ?>
<?= $this->endSection() ?>
