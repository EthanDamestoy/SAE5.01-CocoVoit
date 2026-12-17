// Comportements communs aux pages du layout principal, reliés par classes et attributs data-

// Notifications : affichées au chargement
document.querySelectorAll('.notif-voiture').forEach((toast) => {
    bootstrap.Toast.getOrCreateInstance(toast).show();
});

// Modal à rouvrir après une erreur de formulaire : <body data-modal-ouverte="id">
const modalOuverte = document.getElementById(document.body.dataset.modalOuverte ?? '');
if (modalOuverte) {
    bootstrap.Modal.getOrCreateInstance(modalOuverte).show();
}

// Formulaire envoyé dès qu'on change le champ : class="js-envoi-auto"
document.querySelectorAll('.js-envoi-auto').forEach((champ) => {
    champ.addEventListener('change', () => champ.form.requestSubmit());
});

// Confirmation avant envoi : <form data-confirmation="Message ?">
document.querySelectorAll('form[data-confirmation]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        if (! confirm(form.dataset.confirmation)) {
            event.preventDefault();
        }
    });
});

// Couleur « Autre » : affiche le champ texte .couleur-autre du bloc .js-choix-couleur
document.querySelectorAll('.js-choix-couleur').forEach((bloc) => {
    const champAutre = bloc.querySelector('.couleur-autre');
    bloc.addEventListener('change', (event) => {
        if (event.target.name === 'couleur') {
            champAutre.classList.toggle('d-none', event.target.value !== bloc.dataset.autre);
        }
    });
});

// Onglets : celui de l'ancre (#compte) est affiché, et l'ancre suit l'onglet choisi
const onglets = document.querySelectorAll('[data-bs-toggle="pill"]');
const afficherOngletDeLAncre = () => {
    const onglet = location.hash && document.querySelector(`[data-bs-toggle="pill"][data-bs-target="${CSS.escape(location.hash)}"]`);
    if (onglet) {
        bootstrap.Tab.getOrCreateInstance(onglet).show();
    }
};
if (onglets.length > 0) {
    afficherOngletDeLAncre();
    window.addEventListener('hashchange', afficherOngletDeLAncre);
    onglets.forEach((onglet) => {
        onglet.addEventListener('shown.bs.tab', () => history.replaceState(null, '', onglet.dataset.bsTarget));
    });
}
