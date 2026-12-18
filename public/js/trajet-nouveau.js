// Proposer un trajet : assistant en 3 étapes, dates d'un trajet régulier et prix conseillé.
(() => {
    const form = document.querySelector('.js-assistant');
    if (! form) {
        return;
    }

    // ---------- Outils ----------

    const trouver = (selecteur, parent = form) => parent.querySelector(selecteur);
    const tous = (selecteur, parent = form) => [...parent.querySelectorAll(selecteur)];
    const champ = (nom) => form.elements.namedItem(nom);
    const creer = (balise, proprietes = {}) => Object.assign(document.createElement(balise), proprietes);

    const DATES_MAX = Number(form.dataset.datesMax);
    const PRIX_KM = Number(form.dataset.prixKm);
    const RAYON_TERRE_KM = 6371;
    const INITIALES_JOURS = ['L', 'M', 'M', 'J', 'V', 'S', 'D'];
    const JOUR_COURT = { day: 'numeric', month: 'short' };

    /** « AAAA-MM-JJ » en heure locale (toISOString passerait en UTC et décalerait la date). */
    const versTexte = (jour) => [jour.getFullYear(), jour.getMonth() + 1, jour.getDate()]
        .map((nombre) => String(nombre).padStart(2, '0'))
        .join('-');
    const versDate = (texte) => new Date(`${texte}T00:00`);
    const formater = (texte, options = JOUR_COURT) => versDate(texte).toLocaleDateString('fr-FR', options);

    const ajouterJours = (jour, nombre) => {
        const copie = new Date(jour);
        copie.setDate(copie.getDate() + nombre);
        return copie;
    };
    const lundiDe = (jour) => ajouterJours(jour, -((jour.getDay() + 6) % 7));
    const premierDuMois = (jour, decalage = 0) => new Date(jour.getFullYear(), jour.getMonth() + decalage, 1);

    const aujourdhui = versTexte(new Date());

    // ---------- État ----------

    const etapes = tous('.js-etape');
    let etape = 1;

    const regulier = () => champ('regulier').value === '1';
    const dates = new Set(tous('.js-dates-champs input').map((input) => input.value));
    const triees = (ensemble) => [...ensemble].sort();
    const basculer = (ensemble, texte) => {
        if (! ensemble.delete(texte)) {
            ensemble.add(texte);
        }
    };

    let debutSemaine = lundiDe(dates.size > 0 ? versDate(triees(dates)[0]) : new Date());

    // ---------- Étapes ----------

    const resumes = {
        1: () => {
            const lieux = [champ('depart').value, champ('arrivee').value].filter(Boolean).join(' → ');
            const quand = regulier()
                ? dates.size > 0 && `${dates.size} trajets`
                : champ('date').value && formater(champ('date').value);
            return [lieux, quand, champ('heure_depart').value].filter(Boolean).join(' · ');
        },
        2: () => `${champ('places').value} place(s) · ${champ('prix').value} €`,
    };

    const COULEURS_BADGE = { faite: 'text-bg-success', courante: 'text-bg-primary', a_venir: 'text-bg-secondary' };

    const etapeValide = () => {
        const champs = tous('input, select', etapes[etape - 1]).filter((c) => ! c.disabled && c.type !== 'hidden');
        if (! champs.every((c) => c.reportValidity())) {
            return false;
        }

        const sansDate = etape === 1 && regulier() && dates.size === 0;
        trouver('.js-dates-erreur').classList.toggle('d-block', sansDate);
        return ! sansDate;
    };

    const afficherEtape = (numero) => {
        etape = numero;
        const derniere = etape === etapes.length;

        etapes.forEach((section) => {
            section.hidden = Number(section.dataset.etape) !== etape;
        });

        tous('.js-etape-lien').forEach((lien) => {
            const n = Number(lien.dataset.etape);
            const etat = n < etape ? 'faite' : n === etape ? 'courante' : 'a_venir';

            lien.classList.toggle('list-group-item-primary', etat === 'courante');
            trouver('.badge', lien).className = `badge rounded-pill mt-1 ${COULEURS_BADGE[etat]}`;
            trouver('.js-resume', lien).textContent = etat === 'faite' ? resumes[n]() : '';
            trouver('.js-aller', lien).hidden = etat !== 'faite';
        });
        tous('.js-etape-numero', document).forEach((compteur) => {
            compteur.textContent = etape;
        });

        trouver('.js-precedent').hidden = etape === 1;
        trouver('.js-suivant').hidden = derniere;
        trouver('.js-publier').hidden = ! derniere;
        trouver('.js-publier-libelle').textContent = regulier() && dates.size > 1
            ? `Publier les ${dates.size} trajets`
            : 'Publier le trajet';

        window.scrollTo({ top: 0 });
    };

    const etapeSuivante = () => {
        if (etapeValide()) {
            afficherEtape(etape + 1);
        }
    };

    trouver('.js-suivant').addEventListener('click', etapeSuivante);
    trouver('.js-precedent').addEventListener('click', () => afficherEtape(etape - 1));
    tous('.js-aller').forEach((bouton) => {
        bouton.addEventListener('click', () => afficherEtape(Number(bouton.dataset.etape)));
    });

    // Entrée dans un champ : passer à l'étape suivante plutôt qu'envoyer le formulaire trop tôt.
    form.addEventListener('submit', (event) => {
        if (etape < etapes.length) {
            event.preventDefault();
            etapeSuivante();
        }
    });

    // ---------- Fréquence ----------

    const afficherFrequence = () => {
        trouver('.js-si-unique').hidden = regulier();
        trouver('.js-si-regulier').hidden = ! regulier();
        champ('date').disabled = regulier();
        tous('.js-dates-champs input').forEach((input) => {
            input.disabled = ! regulier();
        });
    };

    tous('.js-frequence').forEach((radio) => radio.addEventListener('change', afficherFrequence));

    // ---------- Dates d'un trajet régulier ----------

    /** Bouton d'un jour : choisi ou non, désactivé s'il est passé ou si le maximum de dates est atteint. */
    const boutonJour = (jour, choisies, apresClic) => {
        const texte = versTexte(jour);
        const choisi = choisies.has(texte);
        const bouton = creer('button', {
            type: 'button',
            className: `btn btn-sm w-100 ${choisi ? 'btn-primary' : 'btn-light'}`,
            disabled: texte < aujourdhui || (! choisi && choisies.size >= DATES_MAX),
        });

        bouton.setAttribute('aria-pressed', String(choisi));
        bouton.addEventListener('click', () => {
            basculer(choisies, texte);
            apresClic();
        });
        return bouton;
    };

    const afficherSemaine = () => {
        const jours = Array.from({ length: 7 }, (_, i) => ajouterJours(debutSemaine, i));

        trouver('.js-semaine').replaceChildren(...jours.map((jour) => {
            const bouton = boutonJour(jour, dates, afficherDates);
            bouton.classList.add('px-0');
            bouton.append(
                creer('span', { className: 'd-block small', textContent: jour.toLocaleDateString('fr-FR', { weekday: 'short' }) }),
                String(jour.getDate()),
            );

            const cellule = creer('div', { className: 'flex-fill' });
            cellule.style.minWidth = '0';
            cellule.append(bouton);
            return cellule;
        }));

        trouver('.js-semaine-precedente').disabled = versTexte(debutSemaine) <= aujourdhui;
    };

    const afficherDates = () => {
        const liste = triees(dates);

        trouver('.js-dates-champs').replaceChildren(...liste.map((texte) => creer('input', {
            type: 'hidden',
            name: 'dates[]',
            value: texte,
            disabled: ! regulier(),
        })));

        trouver('.js-dates-resume').textContent = liste.length === 0
            ? 'Aucune date choisie.'
            : `Du ${formater(liste[0])} au ${formater(liste.at(-1))} · ${liste.length} trajet(s)`;
        trouver('.js-dates-erreur').classList.remove('d-block');

        afficherSemaine();
    };

    const decalerSemaine = (jours) => () => {
        debutSemaine = ajouterJours(debutSemaine, jours);
        afficherSemaine();
    };

    trouver('.js-semaine-precedente').addEventListener('click', decalerSemaine(-7));
    trouver('.js-semaine-suivante').addEventListener('click', decalerSemaine(7));

    // ---------- Calendrier complet ----------
    // On travaille sur une copie des dates, appliquée seulement avec « Valider ».

    const calendrier = document.getElementById('calendrier');
    const brouillon = new Set();
    let premierMois = premierDuMois(new Date());

    const grilleDuMois = (mois) => {
        const entetes = INITIALES_JOURS.map((initiale) => creer('span', {
            className: 'small text-center text-body-secondary',
            textContent: initiale,
        }));
        const casesVides = Array.from({ length: (mois.getDay() + 6) % 7 }, () => creer('span'));
        const jours = [];

        for (let jour = mois; jour.getMonth() === mois.getMonth(); jour = ajouterJours(jour, 1)) {
            const bouton = boutonJour(jour, brouillon, afficherCalendrier);
            bouton.textContent = jour.getDate();
            jours.push(bouton);
        }

        const grille = creer('div', { className: 'd-grid gap-1' });
        grille.style.gridTemplateColumns = 'repeat(7, 1fr)';
        grille.append(...entetes, ...casesVides, ...jours);
        return grille;
    };

    const afficherCalendrier = () => {
        tous('.js-mois', calendrier).forEach((bloc, decalage) => {
            const mois = premierDuMois(premierMois, decalage);
            const titre = creer('p', {
                className: 'fw-semibold text-center text-capitalize mb-2',
                textContent: mois.toLocaleDateString('fr-FR', { month: 'long', year: 'numeric' }),
            });
            bloc.replaceChildren(titre, grilleDuMois(mois));
        });

        trouver('.js-mois-precedent', calendrier).disabled = premierMois <= premierDuMois(new Date());
        trouver('.js-calendrier-nombre', calendrier).textContent = brouillon.size;
    };

    const decalerMois = (nombre) => () => {
        premierMois = premierDuMois(premierMois, nombre);
        afficherCalendrier();
    };

    calendrier.addEventListener('show.bs.modal', () => {
        brouillon.clear();
        dates.forEach((texte) => brouillon.add(texte));
        premierMois = new Date(Math.max(premierDuMois(debutSemaine), premierDuMois(new Date())));
        afficherCalendrier();
    });
    trouver('.js-mois-precedent', calendrier).addEventListener('click', decalerMois(-1));
    trouver('.js-mois-suivant', calendrier).addEventListener('click', decalerMois(1));
    trouver('.js-calendrier-valider', calendrier).addEventListener('click', () => {
        dates.clear();
        brouillon.forEach((texte) => dates.add(texte));
        if (dates.size > 0) {
            debutSemaine = lundiDe(versDate(triees(dates)[0]));
        }
        afficherDates();
        bootstrap.Modal.getInstance(calendrier).hide();
    });

    // ---------- Places ----------

    const places = champ('places');
    const vehicule = trouver('.js-vehicule-trajet');

    /** Ajoute l'écart aux places, entre 1 et les places du véhicule choisi. */
    const ajusterPlaces = (ecart = 0) => {
        places.max = vehicule.selectedOptions[0]?.dataset.places ?? places.max;
        places.value = Math.min(Math.max(Number(places.value) + ecart, Number(places.min)), Number(places.max));
    };

    trouver('.js-moins').addEventListener('click', () => ajusterPlaces(-1));
    trouver('.js-plus').addEventListener('click', () => ajusterPlaces(1));
    vehicule.addEventListener('change', () => ajusterPlaces());

    // ---------- Prix conseillé ----------

    const badgePrix = trouver('.js-prix-conseille');

    /** Coordonnées [longitude, latitude] de l'adresse, avec le même service que le serveur. */
    const geocoder = async (adresse) => {
        const parametres = new URLSearchParams({ q: adresse, limit: 1, autocomplete: 0, index: 'address' });
        const reponse = await fetch(`${form.dataset.geocodage}?${parametres}`);
        const { features } = await reponse.json();

        if (! features?.length) {
            throw new Error(`Adresse inconnue : ${adresse}`);
        }
        return features[0].geometry.coordinates;
    };

    /** Distance à vol d'oiseau en kilomètres (formule de haversine). */
    const distanceKm = ([long1, lat1], [long2, lat2]) => {
        const rad = (degres) => degres * Math.PI / 180;
        const a = Math.sin(rad(lat2 - lat1) / 2) ** 2
            + Math.cos(rad(lat1)) * Math.cos(rad(lat2)) * Math.sin(rad(long2 - long1) / 2) ** 2;

        return 2 * RAYON_TERRE_KM * Math.asin(Math.sqrt(a));
    };

    /** Prix par kilomètre arrondi à 0,50 €, jamais moins de 0,50 €. */
    const prixConseille = (km) => Math.max(0.5, Math.round(km * PRIX_KM * 2) / 2);

    const conseillerPrix = async () => {
        const depart = champ('depart').value.trim();
        const arrivee = champ('arrivee').value.trim();

        badgePrix.hidden = true;
        if (depart.length < 3 || arrivee.length < 3) {
            return;
        }

        try {
            const coordonnees = await Promise.all([geocoder(depart), geocoder(arrivee)]);
            const prix = prixConseille(distanceKm(...coordonnees));

            badgePrix.dataset.prix = prix;
            trouver('.js-prix-conseille-valeur').textContent = prix.toLocaleString('fr-FR', { minimumFractionDigits: 2 });
            badgePrix.hidden = false;
        } catch {
            // Adresse inconnue ou service indisponible : pas de prix conseillé.
        }
    };

    tous('.js-lieu').forEach((lieu) => lieu.addEventListener('change', conseillerPrix));
    badgePrix.addEventListener('click', () => {
        champ('prix').value = badgePrix.dataset.prix;
    });

    trouver('.js-inverser').addEventListener('click', () => {
        const [depart, arrivee] = [champ('depart'), champ('arrivee')];
        [depart.value, arrivee.value] = [arrivee.value, depart.value];
        conseillerPrix();
    });

    // ---------- Démarrage ----------

    afficherDates();
    afficherFrequence();
    ajusterPlaces();
    conseillerPrix();
    afficherEtape(1);
})();
