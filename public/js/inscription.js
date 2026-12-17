const { nom, prenom, email_univ: mail } = document.querySelector('form').elements;
let auto = mail.value === '';

const normaliser = (texte) => texte.trim().toLowerCase()
    .replaceAll('œ', 'oe').replaceAll('æ', 'ae')
    .normalize('NFD').replace(/\p{M}/gu, '')
    .replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');

const remplir = () => {
    if (! auto) {
        return;
    }

    const [p, n] = [normaliser(prenom.value), normaliser(nom.value)];
    mail.value = p !== '' && n !== '' ? `${p}.${n}${mail.dataset.domaine}` : '';
};

nom.addEventListener('input', remplir);
prenom.addEventListener('input', remplir);
mail.addEventListener('input', () => { auto = mail.value === ''; });
