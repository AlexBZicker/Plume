// Corrige et enchaîne les questions sans recharger la page : transitions fluides, et le son
// reste autorisé par le navigateur (iPhone compris). Sans JavaScript, le site marche comme avant.
const principal = document.querySelector('main');
const boutonSon = document.querySelector('#son');
let sonActif = localStorage.getItem('son') !== 'non';
let audio;

// Petits sons synthétisés : aucun fichier à télécharger.
const SONS = {
    juste: [[660, 0], [880, .1], [1320, .2]],
    faux: [[220, 0], [165, .16]],
    suivant: [[520, 0]],
};
function jouer(nom) {
    if (!sonActif || !audio) return;
    for (const [frequence, debut] of SONS[nom]) {
        const note = audio.createOscillator();
        const volume = audio.createGain();
        const t = audio.currentTime + debut;
        note.type = 'triangle';
        note.frequency.value = frequence;
        volume.gain.setValueAtTime(nom === 'suivant' ? .05 : .15, t);
        volume.gain.exponentialRampToValueAtTime(.001, t + .22);
        note.connect(volume).connect(audio.destination);
        note.start(t);
        note.stop(t + .25);
    }
}
// Le navigateur n'autorise le son qu'après un geste de l'utilisateur.
function debloquer() {
    if (!audio && window.AudioContext) audio = new AudioContext();
    audio?.resume();
}

function afficherSon() {
    if (!boutonSon) return;
    boutonSon.textContent = sonActif ? '🔊' : '🔇';
    boutonSon.setAttribute('aria-pressed', String(sonActif));
    const caseSon = document.querySelector('#son-profil');
    if (caseSon) caseSon.checked = sonActif;
}

function reglerSon(actif) {
    sonActif = actif;
    localStorage.setItem('son', actif ? 'oui' : 'non');
    afficherSon();
    debloquer();
    jouer('suivant');
}

// Lecture de la dictée avec la voix et la vitesse choisies sur le profil.
function dire(phrase, vitesse) {
    const lecture = new SpeechSynthesisUtterance(phrase);
    const choisie = speechSynthesis.getVoices().find((v) => v.name === localStorage.getItem('voix'));
    if (choisie) lecture.voice = choisie;
    lecture.lang = 'fr-FR';
    lecture.rate = vitesse * (Number(localStorage.getItem('vitesse') || .9) / .9);
    speechSynthesis.cancel();
    speechSynthesis.speak(lecture);
}

function reagir() {
    const resultat = principal.querySelector('[data-verdict]');
    if (!resultat) return;
    const carte = resultat.closest('.carte');
    const juste = resultat.dataset.verdict === 'juste';
    carte.classList.add(juste ? 'reussite' : 'echec');
    jouer(juste ? 'juste' : 'faux');
    if (juste && !matchMedia('(prefers-reduced-motion: reduce)').matches) poussiere(carte);
    principal.querySelector('.suivante')?.focus({ preventScroll: true });
}

// Éclats de craie en cas de réussite.
function poussiere(carte) {
    const { left, top, width } = carte.getBoundingClientRect();
    for (let i = 0; i < 28; i++) {
        const eclat = document.createElement('i');
        eclat.className = 'eclat';
        eclat.style.left = `${left + width / 2}px`;
        eclat.style.top = `${top + 60}px`;
        eclat.style.setProperty('--x', `${(Math.random() - .5) * Math.min(width, 520)}px`);
        eclat.style.setProperty('--y', `${(Math.random() - .6) * 260}px`);
        eclat.style.background = ['#fff', '#a9d8ff', '#ffe9a8', '#b4eeaa'][i % 4];
        eclat.onanimationend = () => eclat.remove();
        document.body.append(eclat);
    }
}

// Remplace le contenu par celui de la page reçue.
async function charger(url, options) {
    const reponse = await fetch(url, options);
    const page = new DOMParser().parseFromString(await reponse.text(), 'text/html');
    const contenu = page.querySelector('main');
    // Erreur ou session expirée : on laisse le navigateur afficher la vraie page.
    if (!reponse.ok || !contenu || !page.querySelector('#son')) return location.assign(reponse.url);

    const remplacer = () => {
        principal.innerHTML = contenu.innerHTML;
        history.replaceState(null, '', reponse.url);
        scrollTo(0, 0);
    };
    if (document.startViewTransition) await document.startViewTransition(remplacer).updateCallbackDone;
    else remplacer();
    reagir();
    principal.querySelector('input[type=text]')?.focus({ preventScroll: true });
}

let occupe = false;
principal.addEventListener('submit', async (e) => {
    const formulaire = e.target;
    if (!formulaire.matches('.reponse')) return;
    e.preventDefault();
    if (occupe) return;
    occupe = true;
    debloquer();
    const donnees = new FormData(formulaire, e.submitter);
    try {
        await charger(formulaire.action, { method: 'POST', body: donnees });
    } catch {
        // Réseau coupé : on le dit, sans renvoyer la réponse une seconde fois.
        alert('Connexion perdue. Actualisez la page puis réessayez.');
    } finally {
        occupe = false;
    }
});

principal.addEventListener('click', (e) => {
    const lien = e.target.closest('.suivante');
    if (lien && !e.ctrlKey && !e.metaKey) {
        e.preventDefault();
        debloquer();
        jouer('suivant');
        charger(lien.href).catch(() => location.assign(lien.href));
    }

    // Dictée
    const ecouter = e.target.closest('.ecouter');
    if (ecouter) {
        dire(ecouter.closest('[data-phrase]').dataset.phrase, Number(ecouter.dataset.vitesse));
    }
});

boutonSon?.addEventListener('click', () => reglerSon(!sonActif));
afficherSon();

// Page profil : réglages propres à l'appareil.
document.querySelector('#son-profil')?.addEventListener('change', (e) => reglerSon(e.target.checked));
const listeVoix = document.querySelector('#voix');
if (listeVoix && window.speechSynthesis) {
    // La liste des voix arrive parfois après le chargement de la page.
    const remplir = () => {
        const francaises = speechSynthesis.getVoices().filter((v) => v.lang.toLowerCase().startsWith('fr'));
        listeVoix.replaceChildren(new Option('Voix par défaut', ''), ...francaises.map((v) => new Option(v.name, v.name)));
        const gardee = localStorage.getItem('voix');
        listeVoix.value = francaises.some((v) => v.name === gardee) ? gardee : '';
    };
    remplir();
    speechSynthesis.addEventListener('voiceschanged', remplir);
    listeVoix.addEventListener('change', () => localStorage.setItem('voix', listeVoix.value));

    const vitesse = document.querySelector('#vitesse');
    vitesse.value = localStorage.getItem('vitesse') || '0.9';
    vitesse.addEventListener('change', () => localStorage.setItem('vitesse', vitesse.value));
    document.querySelector('#essai-voix').addEventListener('click', () => dire('Les élèves écrivent à la craie sur leur ardoise.', .9));
}

// Bouton pour voir le mot de passe pendant la saisie.
for (const champ of document.querySelectorAll('input[type=password]')) {
    const bouton = document.createElement('button');
    bouton.type = 'button';
    bouton.className = 'voir';
    bouton.textContent = '👁 Afficher';
    bouton.setAttribute('aria-pressed', 'false');
    bouton.addEventListener('click', () => {
        const visible = champ.type === 'password';
        champ.type = visible ? 'text' : 'password';
        bouton.textContent = visible ? '🙈 Masquer' : '👁 Afficher';
        bouton.setAttribute('aria-pressed', String(visible));
    });
    (champ.closest('label') ?? champ).after(bouton);
}
