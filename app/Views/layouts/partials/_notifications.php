<?php
use App\Constantes\Notif;

// Notifications affichées en bas à droite, amenées par une petite voiture.
// $erreurs : erreurs d'un formulaire réaffiché sans redirection.
$notifications = [];

foreach (Notif::COULEURS as $cle => $type) {
    if ($message = session()->getFlashdata($cle)) {
        $notifications[] = [$type, [$message]];
    }
}
if ($erreurs = session()->getFlashdata(Notif::ERREURS) ?: ($erreurs ?? [])) {
    $notifications[] = ['danger', array_values((array) $erreurs)];
}
?>
<?php if ($notifications): ?>
    <div class="toast-container position-fixed bottom-0 end-0 p-3">
        <?php foreach ($notifications as [$type, $messages]): ?>
            <div class="toast notif-voiture text-bg-<?= $type ?> border-0" role="<?= $type === 'danger' ? 'alert' : 'status' ?>" aria-live="<?= $type === 'danger' ? 'assertive' : 'polite' ?>" aria-atomic="true" data-bs-animation="false" data-bs-delay="5000" data-bs-autohide="<?= $type === 'danger' ? 'false' : 'true' ?>">
                <div class="d-flex align-items-center">
                    <img class="flex-shrink-0 ms-2" src="<?= base_url('img/voiture2.svg') ?>" width="40" height="20" alt="">
                    <div class="toast-body">
                        <?php if (count($messages) === 1): ?>
                            <?= esc($messages[0]) ?>
                        <?php else: ?>
                            <ul class="mb-0 ps-3">
                                <?php foreach ($messages as $message): ?>
                                    <li><?= esc($message) ?></li>
                                <?php endforeach ?>
                            </ul>
                        <?php endif ?>
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Fermer"></button>
                </div>
            </div>
        <?php endforeach ?>
    </div>
<?php endif ?>
