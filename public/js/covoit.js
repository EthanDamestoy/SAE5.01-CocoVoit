
document.querySelectorAll('.notif-voiture').forEach((toast) => {
    bootstrap.Toast.getOrCreateInstance(toast).show();
});

const modalOuverte = document.getElementById(document.body.dataset.modalOuverte ?? '');
if (modalOuverte) {
    bootstrap.Modal.getOrCreateInstance(modalOuverte).show();
}

document.querySelectorAll('form[data-confirmation]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        if (! confirm(form.dataset.confirmation)) {
            event.preventDefault();
        }
    });
});

const formsVehicule = document.querySelectorAll('.js-vehicule');
if (formsVehicule.length > 0) {
    const suggerer = (champ, noms) => champ.list.replaceChildren(...noms.map((nom) => new Option(nom, nom)));

    const trouver = (noms, champ) => noms.find((nom) => nom.toLowerCase() === champ.value.trim().toLowerCase());
    const charger = (url) => fetch(url).then((reponse) => reponse.json());
    const { catalogue: urlCatalogue, moteurs: urlMoteurs } = formsVehicule[0].dataset;

    Promise.all([charger(urlCatalogue), charger(urlMoteurs).catch(() => ({}))]).then(([catalogue, moteurs]) => {
        const marques = Object.keys(catalogue);
        formsVehicule.forEach((bloc) => {
            const marque = bloc.querySelector('[name="marque"]');
            const modele = bloc.querySelector('[name="modele"]');
            const suggererModeles = () => {
                const nom = trouver(marques, marque);
                suggerer(modele, nom ? [...catalogue[nom], bloc.dataset.autre] : []);
            };
            suggerer(marque, marques);
            suggererModeles();
            marque.addEventListener('input', suggererModeles);
            let moteurAvant = null; 
            bloc.addEventListener('change', (event) => {
                if (event.target.name === 'moteur') {
                    moteurAvant = null;
                }
            });
            modele.addEventListener('input', () => {
                const nom = trouver(marques, marque);
                const moteur = nom && moteurs[nom]?.[trouver(catalogue[nom], modele)];
                if (moteur) {
                    moteurAvant ??= bloc.querySelector('[name="moteur"]:checked');
                    bloc.querySelector(`[name="moteur"][value="${moteur}"]`).checked = true;
                } else if (moteurAvant) {
                    moteurAvant.checked = true;
                    moteurAvant = null;
                }
            });
        });
    }).catch(() => {}); 
}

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
