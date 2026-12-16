<?= $this->extend('layouts/base_layout') ?>

<?= $this->section('content') ?>
<div class="d-lg-none">
    <?= view('profil/partials/_menu', ['actif' => 'avis']) ?>
</div>

<?= view('profil/partials/_entete', [
    'titre' => 'Mes avis',
    'description' => 'Retrouvez les avis reçus et ceux que vous avez laissés.',
]) ?>

<div class="card">
    <div class="card-header">
        <ul class="nav nav-tabs card-header-tabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#recus" type="button" role="tab">Reçus (<?= count($avisRecus ?? []) ?>)</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#donnes" type="button" role="tab">Donnés (<?= count($avisDonnes ?? []) ?>)</button>
            </li>
        </ul>
    </div>
    <div class="card-body tab-content">
        <div class="tab-pane fade show active" id="recus" role="tabpanel">
            <?= view('profil/partials/_liste_avis', ['avis' => $avisRecus ?? []]) ?>
        </div>
        <div class="tab-pane fade" id="donnes" role="tabpanel">
            <?= view('profil/partials/_liste_avis', ['avis' => $avisDonnes ?? []]) ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
