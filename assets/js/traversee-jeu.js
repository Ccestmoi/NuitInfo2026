/* ============================================================
   Défi Getlink Eurotunnel — Mini-jeu familial hors connexion (étape 3)
   assets/js/traversee-jeu.js — vanilla JS, zéro dépendance.

   « Chasse au Trésor de la Traversée » : un passeport famille
   (carte à 6 tampons 2×3, façon affiche moderniste) accroché au
   cockpit de traversée, jouable en arrière-plan pendant la visite.

   API : window.TraverseeJeu
     - open() / close() / toggle() : le tiroir passeport
     - reset() : « Nouvelle traversée » (efface localStorage)
     - getProgress() : { count, total, tampons, complet }
     - registerActivity(def) : branche une mission supplémentaire
       def = { id, icon, label (clé i18n), event? (id d'événement),
               offline? true, pages? ['salle','quiz'], interactif? true }

   Événement émis sur window : 'traversee:jeu'
     detail { id, count, total, complet } — le cockpit met à jour son badge.
   Persistance : localStorage 'traversee:jeu:v1' (fonctionne 100 % hors ligne).
   ============================================================ */
(function () {
    'use strict';

    var Engine = window.TraverseeEngine;
    var I18N = window.TRAVERSEE_I18N || { fr: {}, en: {} };
    var BOOT = window.TRAVERSEE_BOOT || {};
    var LS_CLE = 'traversee:jeu:v1';
    var REDUIT = !!(window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches);

    /* 6 paires FR↔EN pour le défi bilingue (3 sont tirées au sort) */
    var PAIRES = [
        { fr: 'La Manche', en: 'English Channel' },
        { fr: 'Navette', en: 'Shuttle' },
        { fr: 'Phare', en: 'Lighthouse' },
        { fr: 'Réussite', en: 'Achievement' },
        { fr: 'Traversée', en: 'Crossing' },
        { fr: 'Boussole', en: 'Compass' }
    ];

    /* Missions intégrées (étendues via registerActivity) */
    var ACTIVITES = [
        { id: 'remous',    icon: '🌊', cle: 'jeu_m1', event: 'remous' },
        { id: 'tunnel',    icon: '🌑', cle: 'jeu_m2', event: 'tunnel' },
        { id: 'uk',        icon: '🛂', cle: 'jeu_m3', event: 'uk-control', confirme: true },
        { id: 'explorer',  icon: '🏛️', cle: 'jeu_m4', pages: ['salle', 'quiz'] },
        { id: 'offline',   icon: '📡', cle: 'jeu_m5', offline: true },
        { id: 'bilingue',  icon: '🗣️', cle: 'jeu_m6', interactif: true }
    ];

    var state = { tampons: {} };
    var drawer = null;
    var elGrille = null;
    var elMatch = null;
    var elRecompense = null;
    var elBadge = null;
    var elLive = null;
    var elToast = null;
    var cases = {};      // id -> élément de la grille
    var tuiles = [];     // tuiles du défi bilingue
    var sélection = null; // tuile FR sélectionnée
    var pairesTrouvees = 0;
    var pairesChoisies = [];
    var ukEnAttente = false;
    var ouvert = false;

    function t(cle, vars) {
        var lang = Engine ? Engine.getState().lang : (BOOT.lang === 'en' ? 'en' : 'fr');
        var s = (I18N[lang] && I18N[lang][cle]) || (I18N.fr && I18N.fr[cle]) || cle;
        if (vars) {
            Object.keys(vars).forEach(function (k) { s = s.split('{' + k + '}').join(String(vars[k])); });
        }
        return s;
    }

    function total() { return ACTIVITES.length; }
    function count() {
        return ACTIVITES.reduce(function (n, a) { return n + (state.tampons[a.id] ? 1 : 0); }, 0);
    }

    function sauver() {
        try { localStorage.setItem(LS_CLE, JSON.stringify({ tampons: state.tampons })); } catch (e) { /* mémoire seule */ }
    }

    function restaurer() {
        var brut;
        try { brut = localStorage.getItem(LS_CLE); } catch (e) { return; }
        if (!brut) { return; }
        try {
            var s = JSON.parse(brut);
            if (s && s.tampons) { state.tampons = s.tampons; }
        } catch (e) { /* JSON invalide : on repart à zéro */ }
    }

    function announce(msg) {
        if (!elLive) {
            elLive = document.createElement('div');
            elLive.className = 'visuellement-cache';
            elLive.setAttribute('aria-live', 'polite');
            elLive.setAttribute('role', 'status');
            document.body.appendChild(elLive);
        }
        elLive.textContent = msg;
    }

    function emitJeu(id) {
        var detail = { id: id || null, count: count(), total: total(), complet: count() === total() };
        try {
            window.dispatchEvent(new CustomEvent('traversee:jeu', { detail: detail }));
        } catch (e) { /* bus interne suffisant */ }
        if (elBadge) { elBadge.textContent = '🎲 ' + detail.count + '/' + detail.total; }
        return detail;
    }

    /* ---------- micro-toast quand un tampon tombe tiroir fermé ---------- */
    function microToast(msg) {
        if (!elToast) {
            elToast = document.createElement('div');
            elToast.className = 'jeu-toast';
            elToast.setAttribute('role', 'status');
            elToast.setAttribute('aria-live', 'polite');
            document.body.appendChild(elToast);
        }
        elToast.textContent = msg;
        elToast.classList.remove('visible');
        void elToast.offsetWidth;
        elToast.classList.add('visible');
        clearTimeout(microToast._t);
        microToast._t = setTimeout(function () { elToast.classList.remove('visible'); }, 3800);
    }

    /* ---------- tampon ---------- */
    function stamp(id) {
        if (state.tampons[id]) { return; }
        state.tampons[id] = true;
        sauver();
        var act = null;
        for (var i = 0; i < ACTIVITES.length; i++) { if (ACTIVITES[i].id === id) { act = ACTIVITES[i]; } }
        var el = cases[id];
        if (el) { el.classList.add('gagne'); }
        var d = emitJeu(id);
        announce(t('jeu_aria_tampon', { m: act ? t(act.cle) : id }));
        if (!ouvert) { microToast(t('jeu_toast', { n: d.count + '/' + d.total })); }
        if (d.complet) { afficherRecompense(); announce(t('jeu_aria_gagne')); }
        majGrilleLangue();
    }

    /* ---------- construction du tiroir ---------- */
    function construire() {
        drawer = document.createElement('aside');
        drawer.className = 'jeu-passeport';
        drawer.id = 'jeu-passeport';
        drawer.setAttribute('aria-label', t('jeu_titre'));

        var tete = document.createElement('div');
        tete.className = 'jeu-tete';
        var titre = document.createElement('strong');
        titre.setAttribute('data-i18n', 'jeu_titre');
        titre.textContent = t('jeu_titre');
        elBadge = document.createElement('span');
        elBadge.className = 'jeu-badge';
        elBadge.textContent = '🎲 ' + count() + '/' + total();
        var fermer = document.createElement('button');
        fermer.type = 'button';
        fermer.className = 'jeu-fermer';
        fermer.setAttribute('data-i18n', 'jeu_fermer');
        fermer.textContent = t('jeu_fermer');
        fermer.addEventListener('click', close);
        tete.appendChild(titre);
        tete.appendChild(elBadge);
        tete.appendChild(fermer);
        drawer.appendChild(tete);

        var sous = document.createElement('p');
        sous.className = 'jeu-sous';
        sous.setAttribute('data-i18n', 'jeu_sous_titre');
        sous.textContent = t('jeu_sous_titre');
        drawer.appendChild(sous);

        elGrille = document.createElement('ol');
        elGrille.className = 'jeu-grille';
        ACTIVITES.forEach(function (act) {
            var li = document.createElement('li');
            li.className = 'jeu-case' + (state.tampons[act.id] ? ' gagne' : '');
            li.setAttribute('data-act', act.id);
            var hub = document.createElement('span');
            hub.className = 'jeu-hublot';
            hub.setAttribute('aria-hidden', 'true');
            hub.textContent = act.icon;
            var label = document.createElement('span');
            label.className = 'jeu-label';
            label.setAttribute('data-i18n', act.cle);
            label.textContent = t(act.cle);
            li.appendChild(hub);
            li.appendChild(label);
            elGrille.appendChild(li);
            cases[act.id] = li;
        });
        drawer.appendChild(elGrille);

        // défi bilingue interactif (mission 6)
        var match = document.createElement('div');
        match.className = 'jeu-match';
        var mt = document.createElement('h3');
        mt.setAttribute('data-i18n', 'jeu_match_titre');
        mt.textContent = t('jeu_match_titre');
        var restant = document.createElement('p');
        restant.className = 'jeu-restant';
        match.appendChild(mt);
        elMatch = document.createElement('div');
        elMatch.className = 'jeu-tuiles';
        match.appendChild(elMatch);
        match.appendChild(restant);
        drawer.appendChild(match);
        elRestant = restant;

        // récompense 6/6
        elRecompense = document.createElement('div');
        elRecompense.className = 'jeu-recompense';
        elRecompense.hidden = true;
        elRecompense.innerHTML = SVG_PASSE;
        drawer.appendChild(elRecompense);

        document.body.appendChild(drawer);
        positionner();
        if (count() === total()) { afficherRecompense(); }
    }

    var elRestant = null;

    function positionner() {
        if (!drawer) { return; }
        var cockpit = document.getElementById ? document.getElementById('cockpit') : null;
        var haut = cockpit && cockpit.offsetHeight ? cockpit.offsetHeight : 120;
        drawer.style.bottom = (haut + 12) + 'px';
    }

    /* ---------- défi bilingue : 3 paires mélangées ---------- */
    function melanger(tab) {
        var t2 = tab.slice();
        for (var i = t2.length - 1; i > 0; i--) {
            var j = Math.floor(Math.random() * (i + 1));
            var tmp = t2[i]; t2[i] = t2[j]; t2[j] = tmp;
        }
        return t2;
    }

    function construireMatch() {
        if (!elMatch) { return; }
        elMatch.innerHTML = '';
        tuiles = [];
        sélection = null;
        pairesTrouvees = 0;
        pairesChoisies = melanger(PAIRES).slice(0, 3);
        var frs = melanger(pairesChoisies.map(function (p) { return p.fr; }));
        var ens = melanger(pairesChoisies.map(function (p) { return p.en; }));
        frs.forEach(function (mot) {
            tuiles.push(creerTuile(mot, 'fr'));
        });
        ens.forEach(function (mot) {
            tuiles.push(creerTuile(mot, 'en'));
        });
        // mélange global des 6 tuiles
        melanger(tuiles).forEach(function (tuile) { elMatch.appendChild(tuile.el); });
        majRestant();
    }

    function creerTuile(mot, langue) {
        var b = document.createElement('button');
        b.type = 'button';
        b.className = 'jeu-tuile ' + langue;
        b.textContent = mot;
        b.setAttribute('data-mot', mot);
        b.setAttribute('data-langue', langue);
        var tuile = { el: b, mot: mot, langue: langue, ok: false };
        b.addEventListener('click', function () { onTuile(tuile); });
        return tuile;
    }

    function onTuile(tuile) {
        if (tuile.ok || state.tampons.bilingue) { return; }
        if (tuile.langue === 'fr') {
            if (sélection) { sélection.el.classList.remove('choisie'); }
            sélection = tuile;
            tuile.el.classList.add('choisie');
            return;
        }
        // clic sur une tuile EN
        if (!sélection) { feedback(t('jeu_match_ko'), false); return; }
        var paire = pairesChoisies.find(function (p) { return p.fr === sélection.mot; });
        if (paire && paire.en === tuile.mot) {
            sélection.ok = true;
            tuile.ok = true;
            sélection.el.classList.remove('choisie');
            sélection.el.classList.add('ok');
            tuile.el.classList.add('ok');
            sélection.el.disabled = true;
            tuile.el.disabled = true;
            pairesTrouvees++;
            sélection = null;
            feedback(t('jeu_match_ok'), true);
            majRestant();
            if (pairesTrouvees === 3) { stamp('bilingue'); }
        } else {
            tuile.el.classList.add('ko');
            var el = tuile.el;
            setTimeout(function () { el.classList.remove('ko'); }, 450);
            feedback(t('jeu_match_ko'), false);
        }
    }

    function feedback(msg, ok) {
        if (elRestant) {
            elRestant.textContent = msg + ' — ' + t('jeu_match_restant', { n: 3 - pairesTrouvees });
            elRestant.classList.toggle('ok', !!ok);
        }
        announce(msg);
    }

    function majRestant() {
        if (elRestant) { elRestant.textContent = t('jeu_match_restant', { n: 3 - pairesTrouvees }); }
    }

    /* ---------- récompense 6/6 ---------- */
    var SVG_PASSE = '' +
'<div class="passe-famille">' +
  '<svg class="passe-starburst" viewBox="0 0 100 100" aria-hidden="true">' +
    '<g>' +
      '<path d="M50 50 L46 2 L54 2 Z"/><path d="M50 50 L46 2 L54 2 Z" transform="rotate(30 50 50)"/>' +
      '<path d="M50 50 L46 2 L54 2 Z" transform="rotate(60 50 50)"/><path d="M50 50 L46 2 L54 2 Z" transform="rotate(90 50 50)"/>' +
      '<path d="M50 50 L46 2 L54 2 Z" transform="rotate(120 50 50)"/><path d="M50 50 L46 2 L54 2 Z" transform="rotate(150 50 50)"/>' +
      '<path d="M50 50 L46 2 L54 2 Z" transform="rotate(180 50 50)"/><path d="M50 50 L46 2 L54 2 Z" transform="rotate(210 50 50)"/>' +
      '<path d="M50 50 L46 2 L54 2 Z" transform="rotate(240 50 50)"/><path d="M50 50 L46 2 L54 2 Z" transform="rotate(270 50 50)"/>' +
      '<path d="M50 50 L46 2 L54 2 Z" transform="rotate(300 50 50)"/><path d="M50 50 L46 2 L54 2 Z" transform="rotate(330 50 50)"/>' +
    '</g>' +
  '</svg>' +
  '<svg class="passe-carte" viewBox="0 0 320 130" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Pass d’embarquement commémoratif">' +
    '<rect x="3" y="3" width="314" height="124" rx="4 22 4 22" fill="none" stroke="currentColor" stroke-width="3"/>' +
    '<line x1="210" y1="6" x2="210" y2="124" stroke="currentColor" stroke-width="2" stroke-dasharray="4 6"/>' +
    '<circle cx="52" cy="65" r="30" fill="none" stroke="currentColor" stroke-width="3"/>' +
    '<circle cx="52" cy="65" r="20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-dasharray="3 5"/>' +
    '<circle cx="52" cy="65" r="8" fill="currentColor"/>' +
    '<text x="96" y="42" class="passe-t" font-size="10" letter-spacing="2">BOARDING PASS</text>' +
    '<text x="96" y="64" class="passe-g" font-size="13" font-weight="bold">ÉQUIPAGE EXPLORATEUR</text>' +
    '<text x="96" y="82" class="passe-s" font-size="10">EUROTUNNEL • 2006–2046</text>' +
    '<text x="228" y="58" class="passe-t" font-size="9">CALAIS ⇄ FOLKESTONE</text>' +
    '<text x="228" y="76" class="passe-g" font-size="12" font-weight="bold">6/6 ✔</text>' +
    '<text x="228" y="94" class="passe-s" font-size="9">MISSION SOUS LA MANCHE</text>' +
  '</svg>' +
  '<p class="jeu-gagne-texte" data-i18n="jeu_gagne_texte"></p>' +
  '<button type="button" class="btn jeu-rejouer" data-i18n="jeu_rejouer"></button>' +
'</div>';

    function afficherRecompense() {
        if (!elRecompense) { return; }
        elRecompense.hidden = false;
        if (drawer) { drawer.classList.add('complet'); }
        var btn = elRecompense.querySelector ? elRecompense.querySelector('.jeu-rejouer') : null;
        if (btn) {
            btn.textContent = t('jeu_rejouer');
            if (!btn._attache) {
                btn._attache = true;
                btn.addEventListener('click', function () { reset(); });
            }
        }
        var g = elRecompense.querySelector ? elRecompense.querySelector('[data-i18n="jeu_gagne_texte"]') : null;
        if (g) { g.textContent = t('jeu_gagne_texte'); }
    }

    function majGrilleLangue() {
        // les libellés data-i18n sont retraduits par le pont du moteur (setLangue) ;
        // ici on resynchronise juste les textes dynamiques
        ACTIVITES.forEach(function (act) {
            var el = cases[act.id];
            if (!el) { return; }
            var label = null;
            for (var i = 0; i < el.children.length; i++) {
                if ((el.children[i].className || '').indexOf('jeu-label') !== -1) { label = el.children[i]; }
            }
            if (label) { label.textContent = t(act.cle); }
        });
        if (elBadge) { elBadge.textContent = '🎲 ' + count() + '/' + total(); }
    }

    /* ---------- ouvrir / fermer ---------- */
    function open() {
        if (!drawer) { construire(); }
        if (elMatch && !elMatch.children.length) { construireMatch(); }
        ouvert = true;
        drawer.classList.add('ouvert');
        drawer.setAttribute('aria-hidden', 'false');
        positionner();
        announce(t('jeu_aria_ouvert'));
        var f = null;
        for (var i = 0; i < drawer.children.length; i++) {
            var c = drawer.children[i];
            if ((c.className || '').indexOf('jeu-tete') !== -1) {
                for (var j = 0; j < c.children.length; j++) {
                    if ((c.children[j].className || '').indexOf('jeu-fermer') !== -1) { f = c.children[j]; }
                }
            }
        }
        if (f && f.focus) { f.focus(); }
    }

    function close() {
        if (!drawer) { return; }
        ouvert = false;
        drawer.classList.remove('ouvert');
        drawer.setAttribute('aria-hidden', 'true');
    }

    function toggle() { if (ouvert) { close(); } else { open(); } }

    function reset() {
        state.tampons = {};
        try { localStorage.removeItem(LS_CLE); } catch (e) { /* ok */ }
        ACTIVITES.forEach(function (act) {
            var el = cases[act.id];
            if (el) { el.classList.remove('gagne'); }
        });
        if (drawer) { drawer.classList.remove('complet'); }
        if (elRecompense) { elRecompense.hidden = true; }
        construireMatch();
        emitJeu(null);
        announce(t('jeu_titre'));
    }

    /* ---------- API publique ---------- */
    window.TraverseeJeu = {
        version: '1.0.0',
        open: open,
        close: close,
        toggle: toggle,
        reset: reset,
        getProgress: function () {
            return { count: count(), total: total(), tampons: Object.assign({}, state.tampons), complet: count() === total() };
        },
        registerActivity: function (def) {
            if (!def || !def.id || ACTIVITES.some(function (a) { return a.id === def.id; })) { return false; }
            ACTIVITES.push(def);
            if (drawer) {
                // re-rendu simple : on reconstruit la grille
                elGrille.innerHTML = '';
                cases = {};
                ACTIVITES.forEach(function (act) {
                    var li = document.createElement('li');
                    li.className = 'jeu-case' + (state.tampons[act.id] ? ' gagne' : '');
                    var hub = document.createElement('span');
                    hub.className = 'jeu-hublot';
                    hub.setAttribute('aria-hidden', 'true');
                    hub.textContent = act.icon || '⭐';
                    var label = document.createElement('span');
                    label.className = 'jeu-label';
                    label.setAttribute('data-i18n', act.cle || def.id);
                    label.textContent = t(act.cle || def.id);
                    li.appendChild(hub);
                    li.appendChild(label);
                    elGrille.appendChild(li);
                    cases[act.id] = li;
                });
            }
            emitJeu(null);
            return true;
        }
    };

    /* ---------- amorçage ---------- */
    function amorcer() {
        restaurer();
        construire();
        construireMatch();

        if (Engine) {
            // mission « explorateur » : page salle ou quiz
            if (ACTIVITES.some(function (a) { return a.pages && a.pages.indexOf(BOOT.page) !== -1; })) {
                stamp('explorer');
            }
            Engine.on('traversee:event', function (d) {
                var type = d && d.type;
                if (type === 'family-pause') {
                    // la pause en famille ouvre (ou signale) le passeport
                    open();
                    return;
                }
                ACTIVITES.forEach(function (act) {
                    if (!act.event || act.event !== type) { return; }
                    if (act.confirme) {
                        // uk-control : attendre la confirmation réelle (bascule de langue)
                        if (window.TraverseeCinema && typeof window.TraverseeCinema.claims === 'function' && window.TraverseeCinema.claims(type)) {
                            ukEnAttente = true;
                        } else {
                            stamp(act.id);
                        }
                    } else {
                        stamp(act.id);
                    }
                });
            });
            Engine.on('traversee:lang', function (d) {
                if (d && d.lang === 'en' && ukEnAttente) {
                    ukEnAttente = false;
                    stamp('uk');
                }
            });
            Engine.on('traversee:offline', function (d) {
                if (d && d.offline) { stamp('offline'); }
            });
        }

        // Échap réduit le tiroir (sans piéger le focus)
        document.addEventListener('keydown', function (e) {
            if ((e.key === 'Escape' || e.keyCode === 27) && ouvert) { close(); }
        });
        window.addEventListener('resize', positionner);

        // état initial visible dans le badge du cockpit
        emitJeu(null);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', amorcer);
    } else {
        amorcer();
    }
})();
