// Proposer un trajet : assistant en 3 étapes, dates d'un trajet régulier et prix conseillé.

(() => {
    const form = document.querySelector('.js-assistant');
    if (! form) {
        return;
    }

    const champ = (nom) => form.elements.namedItem(nom);
    const date = (texte) => new Date(`${texte}T00:00`);
    const cle = (jour) => [jour.getFullYear(), jour.getMonth() + 1, jour.getDate()].map((n) => String(n).padStart(2, '0')).join('-');
    const formater = (texte, options) => date(texte).toLocaleDateString('fr-FR', options);
    const aujourdhui = cle(new Date());

    // --- Étapes ---

    const etapes = [...form.querySelectorAll('.js-etape')];
    let etape = 1;

    const regulier = () => champ('regulier').value === '1';
    const dates = new Set([...form.querySelectorAll('.js-dates-champs input')].map((input) => input.value));

    const resumes = {
        1: () => {
            const lieux = [champ('depart').value, champ('arrivee').value].filter(Boolean).join(' → ');
            const quand = regulier() ? (dates.size > 0 ? `${dates.size} trajets` : '') : (champ('date').value && formater(champ('date').value, { day: 'numeric', month: 'short' }));
            return [lieux, quand, champ('heure_depart').value].filter(Boolean).join(' · ');
        },
        2: () => `${champ('places').value} place(s) · ${champ('prix').value} €`,
        3: () => '',
    };

    const etapeValide = () => {
        const champs = [...etapes[etape - 1].querySelectorAll('input, select')].filter((c) => ! c.disabled && c.type !== 'hidden');
        if (! champs.every((c) => c.reportValidity())) {
            return false;
        }
        if (etape === 1 && regulier() && dates.size === 0) {
            form.querySelector('.js-dates-erreur').classList.add('d-block');
            return false;
        }
        return true;
    };

    const afficherEtape = (numero) => {
        etape = numero;
        etapes.forEach((section) => { section.hidden = Number(section.dataset.etape) !== etape; });

        form.querySelectorAll('.js-etape-lien').forEach((lien) => {
            const n = Number(lien.dataset.etape);
            lien.classList.toggle('list-group-item-primary', n === etape);
            lien.querySelector('.badge').className = `badge rounded-pill mt-1 ${n === etape ? 'text-bg-primary' : n < etape ? 'text-bg-success' : 'text-bg-secondary'}`;
            lien.querySelector('.js-resume').textContent = n < etape ? resumes[n]() : '';
            lien.querySelector('.js-aller').hidden = n >= etape;
        });
        document.querySelectorAll('.js-etape-numero').forEach((numeroAffiche) => { numeroAffiche.textContent = etape; });

        form.querySelector('.js-precedent').hidden = etape === 1;
        form.querySelector('.js-suivant').hidden = etape === etapes.length;
        form.querySelector('.js-publier').hidden = etape !== etapes.length;
        form.querySelector('.js-publier-libelle').textContent = regulier() && dates.size > 1 ? `Publier les ${dates.size} trajets` : 'Publier le trajet';
        window.scrollTo({ top: 0 });
    };

    form.querySelector('.js-suivant').addEventListener('click', () => etapeValide() && afficherEtape(etape + 1));
    form.querySelector('.js-precedent').addEventListener('click', () => afficherEtape(etape - 1));
    form.querySelectorAll('.js-aller').forEach((bouton) => {
        bouton.addEventListener('click', () => afficherEtape(Number(bouton.dataset.etape)));
    });
    form.addEventListener('submit', (event) => {
        if (etape < etapes.length) {
            event.preventDefault();
            if (etapeValide()) {
                afficherEtape(etape + 1);
            }
        }
    });

    // --- Lieux ---

    form.querySelector('.js-inverser').addEventListener('click', () => {
        [champ('depart').value, champ('arrivee').value] = [champ('arrivee').value, champ('depart').value];
        champ('depart').dispatchEvent(new Event('change'));
    });

    // --- Fréquence et dates ---

    const datesMax = Number(form.dataset.datesMax);
    const lundi = (jour) => {
        const debut = new Date(jour);
        debut.setDate(debut.getDate() - ((debut.getDay() + 6) % 7));
        return debut;
    };

    const boutonJour = (jour, choisies, basculer) => {
        const texte = cle(jour);
        const choisie = choisies.has(texte);
        const bouton = document.createElement('button');
        bouton.type = 'button';
        bouton.className = `btn btn-sm w-100 ${choisie ? 'btn-primary' : 'btn-light'}`;
        bouton.disabled = texte < aujourdhui || (! choisie && choisies.size >= datesMax);
        bouton.setAttribute('aria-pressed', String(choisie));
        bouton.addEventListener('click', () => basculer(texte));
        return bouton;
    };

    const basculer = (ensemble, texte) => (ensemble.has(texte) ? ensemble.delete(texte) : ensemble.add(texte));

    let debutSemaine = lundi(dates.size > 0 ? date([...dates].sort()[0]) : new Date());

    const afficherDates = () => {
        const triees = [...dates].sort();

        form.querySelector('.js-dates-champs').replaceChildren(...triees.map((texte) => Object.assign(document.createElement('input'), { type: 'hidden', name: 'dates[]', value: texte })));
        form.querySelector('.js-dates-resume').textContent = triees.length === 0
            ? 'Aucune date choisie.'
            : `Du ${formater(triees[0], { day: 'numeric', month: 'short' })} au ${formater(triees.at(-1), { day: 'numeric', month: 'short' })} · ${triees.length} trajet(s)`;
        form.querySelector('.js-dates-erreur').classList.toggle('d-block', false);

        const semaine = form.querySelector('.js-semaine');
        semaine.replaceChildren(...Array.from({ length: 7 }, (_, i) => {
            const jour = new Date(debutSemaine);
            jour.setDate(jour.getDate() + i);
            const bouton = boutonJour(jour, dates, (texte) => { basculer(dates, texte); afficherDates(); });
            bouton.classList.add('px-0');
            bouton.innerHTML = `<span class="d-block small">${jour.toLocaleDateString('fr-FR', { weekday: 'short' })}</span>${jour.getDate()}`;
            const cellule = document.createElement('div');
            cellule.className = 'flex-fill';
            cellule.style.minWidth = '0';
            cellule.append(bouton);
            return cellule;
        }));
        form.querySelector('.js-semaine-precedente').disabled = cle(debutSemaine) <= aujourdhui;
    };

    const decalerSemaine = (jours) => () => { debutSemaine.setDate(debutSemaine.getDate() + jours); afficherDates(); };
    form.querySelector('.js-semaine-precedente').addEventListener('click', decalerSemaine(-7));
    form.querySelector('.js-semaine-suivante').addEventListener('click', decalerSemaine(7));

    const afficherFrequence = () => {
        form.querySelector('.js-si-unique').hidden = regulier();
        form.querySelector('.js-si-regulier').hidden = ! regulier();
        champ('date').disabled = regulier();
        form.querySelector('.js-dates-champs').querySelectorAll('input').forEach((input) => { input.disabled = ! regulier(); });
    };
    form.querySelectorAll('.js-frequence').forEach((radio) => radio.addEventListener('change', afficherFrequence));

    // Calendrier complet : on travaille sur une copie, appliquée seulement avec « Valider ».
    const calendrier = document.getElementById('calendrier');
    const brouillon = new Set();
    let premierMois = new Date();

    const afficherCalendrier = () => {
        calendrier.querySelectorAll('.js-mois').forEach((bloc, decalage) => {
            const mois = new Date(premierMois.getFullYear(), premierMois.getMonth() + decalage, 1);
            const titre = document.createElement('p');
            titre.className = 'fw-semibold text-center text-capitalize mb-2';
            titre.textContent = mois.toLocaleDateString('fr-FR', { month: 'long', year: 'numeric' });

            const grille = document.createElement('div');
            grille.className = 'd-grid gap-1';
            grille.style.gridTemplateColumns = 'repeat(7, 1fr)';
            ['L', 'M', 'M', 'J', 'V', 'S', 'D'].forEach((initiale) => {
                grille.append(Object.assign(document.createElement('span'), { className: 'small text-center text-body-secondary', textContent: initiale }));
            });
            for (let vide = 0; vide < (mois.getDay() + 6) % 7; vide++) {
                grille.append(document.createElement('span'));
            }
            for (let jour = new Date(mois); jour.getMonth() === mois.getMonth(); jour.setDate(jour.getDate() + 1)) {
                const bouton = boutonJour(jour, brouillon, (texte) => { basculer(brouillon, texte); afficherCalendrier(); });
                bouton.textContent = jour.getDate();
                grille.append(bouton);
            }
            bloc.replaceChildren(titre, grille);
        });

        const debut = new Date();
        calendrier.querySelector('.js-mois-precedent').disabled = premierMois.getFullYear() === debut.getFullYear() && premierMois.getMonth() === debut.getMonth();
        calendrier.querySelector('.js-calendrier-nombre').textContent = brouillon.size;
    };

    calendrier.addEventListener('show.bs.modal', () => {
        brouillon.clear();
        dates.forEach((texte) => brouillon.add(texte));
        premierMois = new Date(debutSemaine.getFullYear(), debutSemaine.getMonth(), 1);
        if (premierMois < new Date(new Date().getFullYear(), new Date().getMonth(), 1)) {
            premierMois = new Date();
        }
        afficherCalendrier();
    });
    const decalerMois = (mois) => () => { premierMois = new Date(premierMois.getFullYear(), premierMois.getMonth() + mois, 1); afficherCalendrier(); };
    calendrier.querySelector('.js-mois-precedent').addEventListener('click', decalerMois(-1));
    calendrier.querySelector('.js-mois-suivant').addEventListener('click', decalerMois(1));
    calendrier.querySelector('.js-calendrier-valider').addEventListener('click', () => {
        dates.clear();
        brouillon.forEach((texte) => dates.add(texte));
        if (dates.size > 0) {
            debutSemaine = lundi(date([...dates].sort()[0]));
        }
        afficherDates();
        afficherFrequence();
        bootstrap.Modal.getInstance(calendrier).hide();
    });

    // --- Places ---

    const places = champ('places');
    const vehicule = form.querySelector('.js-vehicule-trajet');
    const placesMax = () => Number(vehicule.selectedOptions[0]?.dataset.places ?? places.max);
    const ajusterPlaces = (ecart) => {
        places.max = placesMax();
        places.value = Math.min(Math.max(Number(places.value) + ecart, Number(places.min)), placesMax());
    };
    form.querySelector('.js-moins').addEventListener('click', () => ajusterPlaces(-1));
    form.querySelector('.js-plus').addEventListener('click', () => ajusterPlaces(1));
    vehicule.addEventListener('change', () => ajusterPlaces(0));

    // --- Prix conseillé : distance à vol d'oiseau entre les deux adresses ---

    const badgePrix = form.querySelector('.js-prix-conseille');
    const geocoder = (adresse) => fetch(`${form.dataset.geocodage}?limit=1&autocomplete=0&index=address&q=${encodeURIComponent(adresse)}`)
        .then((reponse) => reponse.json())
        .then((resultat) => resultat.features?.[0]?.geometry.coordinates ?? Promise.reject());
    const distanceKm = ([long1, lat1], [long2, lat2]) => {
        const rad = (degres) => degres * Math.PI / 180;
        const a = Math.sin(rad(lat2 - lat1) / 2) ** 2 + Math.cos(rad(lat1)) * Math.cos(rad(lat2)) * Math.sin(rad(long2 - long1) / 2) ** 2;
        return 12742 * Math.asin(Math.sqrt(a));
    };

    const conseillerPrix = () => {
        const [depart, arrivee] = [champ('depart').value.trim(), champ('arrivee').value.trim()];
        badgePrix.hidden = true;
        if (depart.length < 3 || arrivee.length < 3) {
            return;
        }
        Promise.all([geocoder(depart), geocoder(arrivee)]).then(([a, b]) => {
            const prix = Math.max(0.5, Math.round(distanceKm(a, b) * Number(form.dataset.prixKm) * 2) / 2);
            badgePrix.dataset.prix = prix;
            form.querySelector('.js-prix-conseille-valeur').textContent = prix.toLocaleString('fr-FR', { minimumFractionDigits: 2 });
            badgePrix.hidden = false;
        }).catch(() => {});
    };
    form.querySelectorAll('.js-lieu').forEach((lieu) => lieu.addEventListener('change', conseillerPrix));
    badgePrix.addEventListener('click', () => { champ('prix').value = badgePrix.dataset.prix; });

    // --- Départ ---

    afficherDates();
    afficherFrequence();
    ajusterPlaces(0);
    conseillerPrix();
    afficherEtape(1);
})();
