// Affiche les nouveaux messages de la discussion sans recharger la page.
(() => {
    const DELAI = 5000;
    const fil = document.getElementById('fil');

    const enBas = () => fil.scrollHeight - fil.scrollTop - fil.clientHeight < 50;
    const descendre = () => { fil.scrollTop = fil.scrollHeight; };

    async function actualiser() {
        const dernier = [...fil.querySelectorAll('[data-id-message]')].pop();
        const reponse = await fetch(`${fil.dataset.url}?apres=${dernier?.dataset.idMessage ?? 0}`, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
        });

        // Session expirée ou accès retiré : le rechargement affiche la bonne page
        if (reponse.redirected || reponse.status === 404) {
            location.reload();
            return;
        }

        const html = reponse.ok ? (await reponse.text()).trim() : '';
        if (html === '') {
            return;
        }

        const suivre = enBas();
        document.getElementById('fil-vide').classList.add('d-none');
        fil.insertAdjacentHTML('beforeend', html);
        if (suivre) {
            descendre();
        }
    }

    async function boucle() {
        if (!document.hidden) {
            // Réseau coupé : nouvel essai au prochain passage
            await actualiser().catch(() => {});
        }
        setTimeout(boucle, DELAI);
    }

    descendre();
    setTimeout(boucle, DELAI);
})();
