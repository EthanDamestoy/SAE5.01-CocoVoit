<?php
$actionUrl ??= null;
$actionLabel ??= null;
$actionModalTarget ??= null;
?>
<header class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4 pb-3 border-bottom">
    <div>
        <h1 class="h3 mb-1"><?= esc($titre) ?></h1>
        <p class="text-body-secondary mb-0"><?= esc($description) ?></p>
    </div>
    <?php if (! empty($actionModalTarget) && ! empty($actionLabel)): ?>
        <button class="btn btn-primary flex-shrink-0" type="button" data-bs-toggle="modal" data-bs-target="<?= esc($actionModalTarget, 'attr') ?>"><?= esc($actionLabel) ?></button>
    <?php elseif (! empty($actionUrl) && ! empty($actionLabel)): ?>
        <a class="btn btn-primary flex-shrink-0" href="<?= site_url($actionUrl) ?>"><?= esc($actionLabel) ?></a>
    <?php endif ?>
</header>
