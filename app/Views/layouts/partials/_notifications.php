<?php
// Messages flash affichés en bas à droite, amenés par une petite voiture
$notifications = [];

foreach (['success' => 'success', 'error' => 'danger'] as $cle => $type) {
    if ($message = session()->getFlashdata($cle)) {
        $notifications[] = [$type, [$message]];
    }
}
if ($erreurs = session()->getFlashdata('errors')) {
    $notifications[] = ['danger', array_values((array) $erreurs)];
}
?>
<?php if ($notifications): ?>
    <div class="toast-container position-fixed bottom-0 end-0 p-3">
        <?php foreach ($notifications as [$type, $messages]): ?>
            <div class="toast notif-voiture text-bg-<?= $type ?> border-0" role="<?= $type === 'danger' ? 'alert' : 'status' ?>" aria-live="<?= $type === 'danger' ? 'assertive' : 'polite' ?>" aria-atomic="true" data-bs-animation="false" data-bs-delay="5000">
                <div class="d-flex align-items-center">
                    <svg class="notif-voiture-auto flex-shrink-0 ms-2" viewBox="0 0 48 24" width="40" height="20" aria-hidden="true">
                        <path fill="currentColor" d="M3 17v-4c0-1.5 1-2.5 2.5-2.7L12 9.4 17.5 4c.6-.6 1.4-1 2.3-1h13c1 0 1.8.4 2.4 1.2L39.5 9.5l4 .9c1.5.4 2.5 1.6 2.5 3.1V17z" />
                        <path fill="rgba(255,255,255,.55)" d="M14.5 9.3 19 5h6v4.3zM27 5h6.2c.5 0 .9.2 1.2.6L37 9.3H27z" />
                        <g class="notif-voiture-roue"><circle cx="13" cy="17.5" r="4.2" fill="#212529" /><path d="M13 14v7M9.5 17.5h7" stroke="#adb5bd" stroke-width="1.2" /></g>
                        <g class="notif-voiture-roue"><circle cx="36" cy="17.5" r="4.2" fill="#212529" /><path d="M36 14v7M32.5 17.5h7" stroke="#adb5bd" stroke-width="1.2" /></g>
                    </svg>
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
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('.notif-voiture').forEach((toast) => bootstrap.Toast.getOrCreateInstance(toast).show());
        });
    </script>
<?php endif ?>
