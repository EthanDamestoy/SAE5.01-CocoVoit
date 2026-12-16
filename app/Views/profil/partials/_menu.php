<?php
$ongletActif = $ongletActif ?? 'apropos';
$onglets     = [
    'apropos' => ['libelle' => 'À propos de vous', 'icone' => 'bi-person', 'url' => $urlProfil ?? site_url('profil')],
    'compte'  => ['libelle' => 'Compte', 'icone' => 'bi-person-vcard', 'url' => $urlCompte ?? site_url('profil/compte')],
];
?>
<nav aria-label="Sections du profil">
    <ul class="nav ci-onglets">
        <?php foreach ($onglets as $cle => $onglet): ?>
            <li class="nav-item flex-fill flex-lg-grow-0">
                <a class="nav-link<?= $cle === $ongletActif ? ' active' : '' ?>" href="<?= esc($onglet['url'], 'attr') ?>"
                    <?= $cle === $ongletActif ? 'aria-current="page"' : '' ?>>
                    <i class="bi <?= esc($onglet['icone'], 'attr') ?>" aria-hidden="true"></i><?= esc($onglet['libelle']) ?>
                </a>
            </li>
        <?php endforeach ?>
    </ul>
</nav>
