// Page de recherche : carte des trajets trouvés, tri immédiat et suggestions d'adresses.

document.querySelectorAll('[data-envoi-auto]').forEach((champ) => {
    champ.addEventListener('change', () => champ.form.requestSubmit());
});

// Suggestions du service d'adresses de l'IGN pendant la saisie.
document.querySelectorAll('[data-autocompletion]').forEach((champ) => {
    let attente = null;
    let requete = null;

    champ.addEventListener('input', () => {
        clearTimeout(attente);
        const texte = champ.value.trim();
        if (texte.length < 3) {
            return;
        }
        attente = setTimeout(() => {
            requete?.abort();
            requete = new AbortController();
            const url = new URL('https://data.geopf.fr/geocodage/search');
            url.search = new URLSearchParams({ q: texte, autocomplete: '1', limit: '5' });
            fetch(url, { signal: requete.signal })
                .then((reponse) => reponse.json())
                .then((resultat) => {
                    const noms = [...new Set((resultat.features ?? []).map((lieu) => lieu.properties.label))];
                    champ.list.replaceChildren(...noms.map((nom) => new Option(nom, nom)));
                })
                .catch(() => {});
        }, 250);
    });
});

const zoneCarte = document.getElementById('recherche-carte');
if (zoneCarte && window.L) {
    const LE_HAVRE = [49.4944, 0.1079];
    const carte = L.map(zoneCarte, { zoomControl: false }).setView(LE_HAVRE, 12);
    L.control.zoom({ position: 'bottomright' }).addTo(carte);
    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
    }).addTo(carte);

    const point = (texte) => texte.split(',').map(Number);
    const trajets = [...document.querySelectorAll('.recherche-trajet')].map((article) => {
        const depart = point(article.dataset.depart);
        const etiquette = document.createElement('span');
        etiquette.className = 'marqueur-trajet';
        etiquette.append(article.dataset.heure, ' ');
        const prix = document.createElement('b');
        prix.textContent = article.dataset.prix;
        etiquette.append(prix);

        const marqueur = L.marker(depart, {
            icon: L.divIcon({ className: '', html: etiquette, iconSize: null }),
            keyboard: false,
            title: `Départ à ${article.dataset.heure}, ${article.dataset.prix}`,
        }).addTo(carte);
        const ligne = L.polyline([depart, point(article.dataset.arrivee)], {
            color: '#00754a', weight: 3, dashArray: '6 6',
        });

        return { article, marqueur, etiquette, ligne, depart };
    });

    const surligner = (trajet, actif) => {
        trajet.article.classList.toggle('est-survole', actif);
        trajet.etiquette.classList.toggle('est-survole', actif);
        if (actif) {
            trajet.ligne.addTo(carte);
            trajet.marqueur.setZIndexOffset(1000);
        } else {
            trajet.ligne.remove();
            trajet.marqueur.setZIndexOffset(0);
        }
    };

    trajets.forEach((trajet) => {
        trajet.article.addEventListener('mouseenter', () => surligner(trajet, true));
        trajet.article.addEventListener('mouseleave', () => surligner(trajet, false));
        trajet.article.addEventListener('focusin', () => surligner(trajet, true));
        trajet.article.addEventListener('focusout', (event) => {
            if (! trajet.article.contains(event.relatedTarget)) {
                surligner(trajet, false);
            }
        });
        trajet.marqueur.on('mouseover', () => surligner(trajet, true));
        trajet.marqueur.on('mouseout', () => surligner(trajet, false));
        trajet.marqueur.on('click', () => {
            trajet.article.scrollIntoView({ behavior: 'smooth', block: 'center' });
            trajet.article.focus({ preventScroll: true });
        });
    });

    if (trajets.length > 0) {
        // Sur grand écran, le panneau des résultats couvre la gauche de la carte.
        const panneau = document.querySelector('.recherche-panneau');
        const barre = document.querySelector('.recherche-barre');
        const flottant = getComputedStyle(zoneCarte).position === 'absolute';
        carte.fitBounds(L.latLngBounds(trajets.map((t) => t.depart)), {
            paddingTopLeft: flottant ? [panneau.offsetWidth + 48, barre.offsetHeight + 48] : [32, 32],
            paddingBottomRight: [48, 48],
            maxZoom: 14,
        });
    }
}
