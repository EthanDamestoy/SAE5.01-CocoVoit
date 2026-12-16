<?php if (empty($avis)): ?>
    <p class="text-body-secondary mb-0">Aucun avis.</p>
<?php else: ?>
    <ul class="list-group list-group-flush">
        <?php foreach ($avis as $a): ?>
            <li class="list-group-item px-0">
                <div class="d-flex justify-content-between">
                    <strong><?= esc(trim(($a['prenom'] ?? '') . ' ' . mb_substr($a['nom'] ?? '', 0, 1) . '.')) ?></strong>
                    <small class="text-body-secondary"><?= esc(date('d/m/Y', strtotime($a['date_avis']))) ?></small>
                </div>
                <div class="text-warning"><?= str_repeat('★', (int) $a['note']) . str_repeat('☆', 5 - (int) $a['note']) ?></div>
                <?php if (! empty($a['commentaire'])): ?>
                    <p class="mb-0"><?= esc($a['commentaire']) ?></p>
                <?php endif ?>
            </li>
        <?php endforeach ?>
    </ul>
<?php endif ?>
