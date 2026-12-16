<?php
helper('form');
$anonyme = ! empty($utilisateur['est_anonyme']);
$nom     = $anonyme ? 'Utilisateur anonyme' : trim(($utilisateur['prenom'] ?? '') . ' ' . mb_substr($utilisateur['nom'] ?? '', 0, 1) . '.');
$avis   ??= [];
?>
<?= $this->extend('layouts/base_layout') ?>

<?= $this->section('content') ?>
<div class="row g-3">
    <div class="col-lg-4">
        <div class="card text-center">
            <div class="card-body">
                <?= view('profil/partials/_avatar', ['personne' => $utilisateur, 'taille' => 96]) ?>
                <h1 class="h4 mt-3"><?= esc($nom) ?></h1>
                <?php if (isset($noteMoyenne)): ?>
                    <p class="mb-1"><?= number_format((float) $noteMoyenne, 1, ',', '') ?> / 5 (<?= count($avis) ?> avis)</p>
                <?php endif ?>
                <a class="btn btn-primary w-100 mt-2" href="<?= site_url('messages/' . (int) ($utilisateur['id_user'] ?? 0)) ?>">Envoyer un message</a>
                <button class="btn btn-outline-danger btn-sm w-100 mt-2" type="button" data-bs-toggle="modal" data-bs-target="#signaler">Signaler</button>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card mb-3">
            <div class="card-body">
                <h2 class="h5">Préférences</h2>
                <?= view('profil/partials/_preferences', ['preferences' => $preferences ?? []]) ?>
            </div>
        </div>
        <div class="card mb-3">
            <div class="card-body">
                <h2 class="h5">Véhicules</h2>
                <?php if (! empty($vehicules)): ?>
                    <ul class="mb-0">
                        <?php foreach ($vehicules as $v): ?>
                            <li><?= esc($v['marque'] . ' ' . $v['modele']) ?> (<?= esc($v['couleur']) ?>, <?= (int) $v['nb_places'] ?> places)</li>
                        <?php endforeach ?>
                    </ul>
                <?php else: ?>
                    <p class="text-body-secondary mb-0">Aucun véhicule.</p>
                <?php endif ?>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <h2 class="h5">Avis reçus</h2>
                <?= view('profil/partials/_liste_avis', ['avis' => $avis]) ?>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="signaler" tabindex="-1" aria-labelledby="signaler-titre" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <?= form_open('signalements/creer') ?>
                <input type="hidden" name="id_destinataire" value="<?= (int) ($utilisateur['id_user'] ?? 0) ?>">
                <div class="modal-header">
                    <h2 class="modal-title h5" id="signaler-titre">Signaler ce profil</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>
                <div class="modal-body">
                    <label class="form-label" for="motif">Motif</label>
                    <select class="form-select mb-3" id="motif" name="motif" required>
                        <option value="">Choisir…</option>
                        <option>Comportement inapproprié</option>
                        <option>Absence au rendez-vous</option>
                        <option>Conduite dangereuse</option>
                        <option>Faux profil</option>
                        <option>Autre</option>
                    </select>
                    <label class="form-label" for="description">Description</label>
                    <textarea class="form-control" id="description" name="description" rows="4" maxlength="1000" required></textarea>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-danger">Envoyer</button>
                </div>
            <?= form_close() ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
