document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-ci-auto-submit]').forEach(function (champ) {
        champ.addEventListener('change', function () {
            if (champ.form.requestSubmit) { champ.form.requestSubmit(); } else { champ.form.submit(); }
        });
    });

    document.querySelectorAll('[data-ci-libelle-ouvert]').forEach(function (bouton) {
        var libelleFerme = bouton.textContent.trim();
        var cible = document.querySelector(bouton.getAttribute('data-bs-target'));
        if (!cible) { return; }
        cible.addEventListener('shown.bs.collapse', function () { bouton.textContent = bouton.getAttribute('data-ci-libelle-ouvert'); });
        cible.addEventListener('hidden.bs.collapse', function () { bouton.textContent = libelleFerme; });
    });

    document.querySelectorAll('[data-ci-voir-mdp]').forEach(function (bouton) {
        bouton.addEventListener('click', function () {
            var champ = document.getElementById(bouton.getAttribute('data-ci-voir-mdp'));
            var visible = champ.type === 'text';
            champ.type = visible ? 'password' : 'text';
            bouton.setAttribute('aria-pressed', visible ? 'false' : 'true');
            bouton.querySelector('.bi').className = 'bi ' + (visible ? 'bi-eye' : 'bi-eye-slash');
        });
    });

    document.querySelectorAll('[data-ci-ouvrir-auto]').forEach(function (modale) {
        bootstrap.Modal.getOrCreateInstance(modale).show();
    });
});

document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-ci-form-suppression]').forEach(function (formulaire) {
        var modale = formulaire.closest('.modal');
        modale.addEventListener('show.bs.modal', function (evenement) {
            var bouton = evenement.relatedTarget;
            if (!bouton) { return; }
            formulaire.action = bouton.getAttribute('data-ci-action');
            var nom = bouton.getAttribute('data-ci-nom');
            var texte = formulaire.querySelector('[data-ci-nom-cible]');
            if (nom && texte) { texte.textContent = nom + ' ne sera plus proposé pour tes prochains trajets.'; }
        });
    });
});
