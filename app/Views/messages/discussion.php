<?php
use App\Models\MessageModel;

$url = 'messages/trajet/' . (int) $trajet['id_trajet'];
?>
<?= $this->extend('layouts/base_layout') ?>

<?= $this->section('content') ?>
<a class="d-inline-flex align-items-center gap-1 mb-2" href="<?= site_url('messages') ?>">
    <i class="bi bi-arrow-left" aria-hidden="true"></i>Toutes les discussions
</a>
<h1 class="h3 mb-1"><?= esc($trajet['lieu_depart']) ?> → <?= esc($trajet['lieu_arrivee']) ?></h1>
<p class="text-body-secondary">Départ le <?= date('d/m/Y à H:i', strtotime($trajet['date_heure_depart_estime'])) ?></p>

<div class="card">
    <div class="card-body chat-fil" id="fil" role="log" aria-label="Messages" tabindex="0" data-url="<?= site_url($url . '/nouveaux') ?>">
        <p class="text-body-secondary text-center<?= $messages === [] ? '' : ' d-none' ?>" id="fil-vide">Aucun message. Lance la discussion !</p>
        <?= view('messages/_liste', ['messages' => $messages, 'trajet' => $trajet, 'idUser' => $idUser]) ?>
    </div>
    <form class="card-footer d-flex align-items-end gap-2" action="<?= site_url($url) ?>" method="post">
        <?= csrf_field() ?>
        <label class="visually-hidden" for="contenu">Ton message</label>
        <textarea class="form-control" id="contenu" name="contenu" rows="2" maxlength="<?= MessageModel::LONGUEUR_MAX ?>" placeholder="Écris ton message…" required><?= old('contenu') ?></textarea>
        <button class="btn btn-primary" type="submit">Envoyer</button>
    </form>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('js/discussion.js') ?>"></script>
<?= $this->endSection() ?>
