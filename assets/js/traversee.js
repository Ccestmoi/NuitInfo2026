/* ============================================================
   Défi Getlink Eurotunnel — « Mission sous la Manche »
   Moteur de traversée + Cockpit LeShuttle (vanilla JS, zéro dépendance).

   API publique : window.TraverseeEngine
     - start() / pause() / resume() / reset() : timeline auto « 35 min en 60 s »
     - triggerEvent(id) : déclenche un événement instantané (démo jury)
     - setOffline(bool, simule) : mode hors connexion réel ou simulé
     - setLangue('fr'|'en') : pont de traduction FR/EN hors connexion
     - getState() : { status, progress, phase, event, lang, offline }
     - on(nom, cb) / off(nom, cb) : bus d'événements

   Événements DOM dépêchés sur window (hooks pour les étapes 2 et 3) :
     - 'traversee:event'  detail { type, cle, state, phase, lang, offline, progress }
     - 'traversee:state'  detail { status, progress, phase, event, lang, offline }
     - 'traversee:offline' detail { offline, simule }
     - 'traversee:lang'   detail { lang }

   Événements de traversée (ids) : remous, tunnel, uk-control, family-pause, fr-return
   (family-pause est un crochet placeholder pour le mini-jeu familial de l'étape 3).
   ============================================================ */
(function () {
    'use strict';

    var BOOT = window.TRAVERSEE_BOOT || {};
    var I18N = window.TRAVERSEE_I18N || { fr: {}, en: {} };
    var LS_CLE = 'traversee:etat:v1';
    var DUREE_MS = BOOT.dureeMs || 60000; // « 35 min en 60 s »
    var EVENTS = Array.isArray(BOOT.evenements) && BOOT.evenements.length
        ? BOOT.evenements
        : [
            { id: 'remous', cle: 'remous', lang: null, at: 0.0 },
            { id: 'tunnel', cle: 'tunnel', lang: null, at: 0.2 },
            { id: 'uk-control', cle: 'controle', lang: 'en', at: 0.4 },
            { id: 'family-pause', cle: 'pause', lang: null, at: 0.6 },
            { id: 'fr-return', cle: 'retour', lang: 'fr', at: 0.8 }
        ];

    /* ---------- état ---------- */
    var state = {
        status: 'idle',        // idle | running | paused | done
        progress: 0,           // 0..1
        phase: 'calais',       // calais | manche | folkestone | retour | fin
        event: null,           // id d'événement courant (ou 'fin')
        lang: BOOT.lang === 'en' ? 'en' : 'fr',
        offline: false,
        offlineSimule: false,
        collapsed: false,
        startTs: 0,
        ecoule: 0
    };
    var engineDark = false;    // mode sombre imposé par l'événement « tunnel »
    var abos = {};             // bus interne : nom -> [callbacks]

    /* ---------- traduction (pont FR/EN hors connexion) ---------- */
    function traduire(cle) {
        var lang = state.lang;
        return (I18N[lang] && I18N[lang][cle]) || (I18N.fr && I18N.fr[cle]) || cle;
    }

    function cleDynamique(el) {
        var dyn = el.getAttribute('data-i18n-dyn');
        var prefs = BOOT;
        switch (dyn) {
            case 'profil': return 'profil_' + (prefs.profil === 'enfant' ? 'adulte' : 'enfant');
            case 'texte': return 'texte_' + (prefs.texte === 'grand' ? 'normal' : 'grand');
            case 'contraste': return 'contraste_' + (prefs.contraste === 'fort' ? 'normal' : 'fort');
            case 'theme': return 'theme_' + (document.body.classList.contains('dark') ? 'clair' : 'sombre');
            case 'evt': {
                if (state.event && state.event !== 'fin') {
                    var ev = trouverEvenement(state.event);
                    return 'evt_' + (ev ? ev.cle : state.event);
                }
                return 'evt_fin';
            }
            default: return null;
        }
    }

    function appliquerTraductions() {
        var lang = state.lang;
        document.documentElement.setAttribute('lang', lang);
        var statiques = document.querySelectorAll('[data-i18n]');
        for (var i = 0; i < statiques.length; i++) {
            var cle = statiques[i].getAttribute('data-i18n');
            if (cle) { statiques[i].textContent = traduire(cle); }
        }
        var dyns = document.querySelectorAll('[data-i18n-dyn]');
        for (var j = 0; j < dyns.length; j++) {
            var cleDyn = cleDynamique(dyns[j]);
            if (cleDyn) { dyns[j].textContent = traduire(cleDyn); }
        }
    }

    /* ---------- bus d'événements ---------- */
    function emit(nom, detail) {
        try {
            window.dispatchEvent(new CustomEvent(nom, { detail: detail }));
        } catch (e) { /* CustomEvent indisponible : le bus interne suffit */ }
        var liste = abos[nom] || [];
        for (var i = 0; i < liste.length; i++) {
            try { liste[i](detail); } catch (e) { /* un abonné ne bloque pas les autres */ }
        }
    }

    function trouverEvenement(id) {
        for (var i = 0; i < EVENTS.length; i++) {
            if (EVENTS[i].id === id) { return EVENTS[i]; }
        }
        return null;
    }

    function phaseDepuisProgress(p) {
        if (p >= 1) { return 'fin'; }
        if (p >= 0.8) { return 'retour'; }
        if (p >= 0.4) { return 'folkestone'; }
        if (p >= 0.2) { return 'manche'; }
        return 'calais';
    }

    function detailEvent(type) {
        var ev = type && type !== 'fin' ? trouverEvenement(type) : null;
        return {
            type: type,
            cle: ev ? ev.cle : (type === 'fin' ? 'fin' : null),
            state: state.status,
            phase: state.phase,
            lang: state.lang,
            offline: state.offline,
            progress: state.progress
        };
    }

    function emitEvent(type) {
        state.phase = phaseDepuisProgress(state.progress);
        emit('traversee:event', detailEvent(type));
    }

    function emitState() {
        state.phase = phaseDepuisProgress(state.progress);
        emit('traversee:state', {
            status: state.status,
            progress: state.progress,
            phase: state.phase,
            event: state.event,
            lang: state.lang,
            offline: state.offline
        });
    }

    /* ---------- effets visuels des 5 événements ---------- */
    // Le module cinématique (traversee-cinema.js) peut réclamer un événement :
    // il orchestrera alors lui-même le changement de langue (bascule théâtrale).
    // Sans le module, le repli est immédiat (setLangue direct).
    function cinemaPrendEnCharge(id) {
        return !!(window.TraverseeCinema && typeof window.TraverseeCinema.claims === 'function' && window.TraverseeCinema.claims(id));
    }

    function appliquerEffet(id) {
        var body = document.body;
        if (id === 'remous') { body.classList.add('remous'); }
        if (id === 'tunnel') { engineDark = true; body.classList.add('dark'); }
        var ev = trouverEvenement(id);
        if (ev && ev.lang && !cinemaPrendEnCharge(id)) { setLangue(ev.lang); }
        // family-pause : crochet placeholder pour l'étape 3 (mini-jeu familial),
        // seules la notification et l'émission d'événement ont lieu ici.
    }

    function retirerEffet(id) {
        var body = document.body;
        if (id === 'remous') { body.classList.remove('remous'); }
        if (id === 'tunnel') {
            engineDark = false;
            if (BOOT.theme !== 'sombre') { body.classList.remove('dark'); }
        }
        // uk-control / fr-return : la langue reste jusqu'à l'événement contraire
    }

    /* ---------- toasts (notifications dans la langue active) ---------- */
    var zoneToast = null;

    function toast(cle) {
        if (!zoneToast) { return; }
        var item = document.createElement('div');
        item.className = 'cockpit-toast-item';
        item.textContent = traduire(cle);
        zoneToast.appendChild(item);
        while (zoneToast.children.length > 3) { zoneToast.removeChild(zoneToast.firstChild); }
        setTimeout(function () {
            if (item.parentNode) { item.parentNode.removeChild(item); }
        }, 4500);
    }

    function toastEvenement(id) {
        var ev = trouverEvenement(id);
        if (id === 'fin') { toast('evt_fin'); return; }
        if (ev) { toast('evt_' + ev.cle); }
    }

    /* ---------- langue ---------- */
    function setLangue(lang) {
        if (lang !== 'fr' && lang !== 'en') { return; }
        state.lang = lang;
        appliquerTraductions();
        majCockpit();
        emit('traversee:lang', { lang: lang });
        sauver();
    }

    /* ---------- hors connexion ---------- */
    var bandeauHorsConnexion = null;

    function setOffline(horsLigne, simule) {
        state.offline = !!horsLigne;
        state.offlineSimule = !!simule;
        document.body.classList.toggle('hors-connexion', state.offline);
        if (state.offline && !bandeauHorsConnexion) {
            bandeauHorsConnexion = document.createElement('div');
            bandeauHorsConnexion.className = 'bandeau-hors-connexion';
            bandeauHorsConnexion.setAttribute('role', 'status');
            bandeauHorsConnexion.setAttribute('data-i18n', 'bandeau_hors_connexion');
            bandeauHorsConnexion.textContent = traduire('bandeau_hors_connexion');
            document.body.appendChild(bandeauHorsConnexion);
        }
        if (!state.offline && bandeauHorsConnexion) {
            bandeauHorsConnexion.parentNode.removeChild(bandeauHorsConnexion);
            bandeauHorsConnexion = null;
        }
        majCockpit();
        emit('traversee:offline', { offline: state.offline, simule: state.offlineSimule });
        emitState();
        sauver();
    }

    /* ---------- persistance (localStorage) ---------- */
    function sauver() {
        try {
            localStorage.setItem(LS_CLE, JSON.stringify({
                status: state.status,
                ecoule: state.status === 'running' ? Date.now() - state.startTs : state.ecoule,
                event: state.event,
                lang: state.lang,
                offline: state.offline,
                collapsed: state.collapsed
            }));
        } catch (e) { /* stockage indisponible : la traversée reste utilisable en mémoire */ }
    }

    function restaurer() {
        var brut;
        try { brut = localStorage.getItem(LS_CLE); } catch (e) { return; }
        if (!brut) { return; }
        try {
            var s = JSON.parse(brut);
            if (s.lang === 'en' || s.lang === 'fr') { state.lang = s.lang; }
            state.offline = !!s.offline;
            state.offlineSimule = !!s.offline;
            state.collapsed = !!s.collapsed;
            if (s.status === 'running' || s.status === 'paused') {
                state.status = s.status === 'paused' ? 'paused' : 'running';
                state.ecoule = Math.min(Number(s.ecoule) || 0, DUREE_MS);
                state.progress = state.ecoule / DUREE_MS;
                state.startTs = Date.now() - state.ecoule;
                if (s.event && s.event !== 'fin') {
                    state.event = s.event;
                    appliquerEffet(s.event);
                }
            } else if (s.status === 'done') {
                state.status = 'done';
                state.progress = 1;
                state.event = 'fin';
            }
        } catch (e) { /* JSON invalide : on repart à zéro */ }
    }

    /* ---------- timeline « 35 min en 60 s » ---------- */
    function tick() {
        if (state.status !== 'running') { return; }
        state.ecoule = Date.now() - state.startTs;
        state.progress = Math.min(1, state.ecoule / DUREE_MS);
        var courant = null;
        for (var i = 0; i < EVENTS.length; i++) {
            if (EVENTS[i].at <= state.progress) { courant = EVENTS[i].id; }
        }
        if (courant !== state.event) {
            if (state.event && state.event !== 'fin') { retirerEffet(state.event); }
            state.event = courant;
            if (courant) {
                appliquerEffet(courant);
                toastEvenement(courant);
            }
            emitEvent(courant);
        }
        state.phase = phaseDepuisProgress(state.progress);
        majCockpit();
        if (state.progress >= 1) { terminer(); }
    }

    function terminer() {
        if (state.event && state.event !== 'fin') { retirerEffet(state.event); }
        state.status = 'done';
        state.progress = 1;
        state.phase = 'fin';
        state.event = 'fin';
        majCockpit();
        toast('evt_fin');
        emitEvent('fin');
        emitState();
        sauver();
    }

    function start() {
        if (state.status === 'running') { return; }
        if (state.status === 'paused') { resume(); return; }
        if (state.status === 'done') { reinitialiser(true); }
        state.status = 'running';
        state.startTs = Date.now() - state.ecoule;
        state.event = null;
        // réapplique l'effet correspondant à la position courante (reprise)
        var courant = null;
        for (var i = 0; i < EVENTS.length; i++) {
            if (EVENTS[i].at <= state.progress) { courant = EVENTS[i].id; }
        }
        if (courant) {
            state.event = courant;
            appliquerEffet(courant);
            emitEvent(courant);
        }
        toast('toast_demarrage');
        emitState();
        majCockpit();
        sauver();
    }

    function pause() {
        if (state.status !== 'running') { return; }
        state.ecoule = Date.now() - state.startTs;
        state.status = 'paused';
        toast('toast_pause');
        emitState();
        majCockpit();
        sauver();
    }

    function resume() {
        if (state.status !== 'paused') { return; }
        state.status = 'running';
        state.startTs = Date.now() - state.ecoule;
        toast('toast_reprise');
        emitState();
        majCockpit();
        sauver();
    }

    function reinitialiser(silencieux) {
        if (state.event && state.event !== 'fin') { retirerEffet(state.event); }
        state.status = 'idle';
        state.progress = 0;
        state.ecoule = 0;
        state.phase = 'calais';
        state.event = null;
        if (!silencieux) { toast('toast_reset'); }
        emitEvent(null);
        emitState();
        majCockpit();
        sauver();
    }

    /* ---------- événements instantanés (démo jury) ---------- */
    function triggerEvent(id) {
        var ev = trouverEvenement(id);
        if (!ev) { return; }
        if (state.event && state.event !== 'fin' && state.event !== id) { retirerEffet(state.event); }
        state.event = id;
        appliquerEffet(id);
        toastEvenement(id);
        emitEvent(id);
        majCockpit();
        sauver();
    }

    /* ---------- cockpit ---------- */
    var cockpit = null;
    var elRemplissage = null;
    var elNavette = null;
    var elEtapes = null;
    var elReseau = null;
    var elReplier = null;
    var elBoutons = {};
    var elBoutonJeu = null;
    var elBadgeJeu = null;

    function construireCockpit() {
        cockpit = document.createElement('aside');
        cockpit.className = 'cockpit' + (state.collapsed ? ' replie' : '');
        cockpit.id = 'cockpit';
        cockpit.setAttribute('aria-label', traduire('cockpit_titre'));

        var corps = document.createElement('div');
        corps.className = 'cockpit-corps';

        // tête : hublot + titre + statut réseau
        var tete = document.createElement('div');
        tete.className = 'cockpit-tete';
        tete.innerHTML =
            '<span class="cockpit-hublot" aria-hidden="true"></span>' +
            '<strong data-i18n="cockpit_titre"></strong>' +
            '<span class="cockpit-reseau"><span class="pastille" aria-hidden="true"></span>' +
            '<span data-i18n="cockpit_en_ligne" class="cockpit-reseau-texte"></span></span>';
        elReseau = tete.querySelector('.cockpit-reseau-texte');
        corps.appendChild(tete);

        // progression : rail + waypoints + navette
        var progression = document.createElement('div');
        progression.className = 'cockpit-progression';
        progression.setAttribute('aria-label', traduire('cockpit_progression'));
        progression.innerHTML =
            '<div class="cockpit-rail">' +
                '<span class="cockpit-remplissage"></span>' +
                '<span class="cockpit-navette" aria-hidden="true"></span>' +
                '<span class="wp wp-calais" style="left:0%" data-i18n="wp_calais"></span>' +
                '<span class="wp wp-manche" style="left:30%" data-i18n="wp_manche"></span>' +
                '<span class="wp wp-folkestone" style="left:55%" data-i18n="wp_folkestone"></span>' +
                '<span class="wp wp-retour" style="left:100%" data-i18n="wp_retour"></span>' +
            '</div>' +
            '<ol class="cockpit-etapes"></ol>';
        elRemplissage = progression.querySelector('.cockpit-remplissage');
        elNavette = progression.querySelector('.cockpit-navette');
        elEtapes = progression.querySelector('.cockpit-etapes');
        EVENTS.forEach(function (ev) {
            var li = document.createElement('li');
            li.setAttribute('data-evt', ev.id);
            li.textContent = traduire('evt_nom_' + nomCourt(ev.id));
            li.setAttribute('data-i18n', 'evt_nom_' + nomCourt(ev.id));
            elEtapes.appendChild(li);
        });
        corps.appendChild(progression);

        // commandes : start / pause / reset
        var commandes = document.createElement('div');
        commandes.className = 'cockpit-commandes';
        elBoutons.start = bouton('cockpit_start', start, 'primaire');
        elBoutons.pause = bouton('cockpit_pause', function () { if (state.status === 'paused') { resume(); } else { pause(); } }, '');
        elBoutons.reset = bouton('cockpit_reset', function () { reinitialiser(false); }, '');
        commandes.appendChild(elBoutons.start);
        commandes.appendChild(elBoutons.pause);
        commandes.appendChild(elBoutons.reset);

        // Passeport famille (étape 3) : bouton compact avec badge de progression live.
        // Le module traversee-jeu.js s'y branche s'il est présent.
        elBoutonJeu = document.createElement('button');
        elBoutonJeu.type = 'button';
        elBoutonJeu.className = 'cockpit-bouton jeu';
        elBoutonJeu.id = 'cockpit-jeu';
        var spanLabelJeu = document.createElement('span');
        spanLabelJeu.setAttribute('data-i18n', 'jeu_badge');
        spanLabelJeu.textContent = traduire('jeu_badge');
        elBadgeJeu = document.createElement('span');
        elBadgeJeu.className = 'cockpit-jeu-badge';
        elBadgeJeu.textContent = '🎲 0/6';
        elBoutonJeu.appendChild(spanLabelJeu);
        elBoutonJeu.appendChild(elBadgeJeu);
        elBoutonJeu.addEventListener('click', function () {
            if (window.TraverseeJeu && typeof window.TraverseeJeu.toggle === 'function') {
                window.TraverseeJeu.toggle();
            }
        });
        commandes.appendChild(elBoutonJeu);
        corps.appendChild(commandes);

        // démo jury : 5 événements instantanés + bascule hors connexion
        var demo = document.createElement('details');
        demo.className = 'cockpit-demo';
        var resumeDetail = document.createElement('summary');
        resumeDetail.setAttribute('data-i18n', 'cockpit_demo');
        demo.appendChild(resumeDetail);
        var boutons = document.createElement('div');
        boutons.className = 'cockpit-boutons';
        EVENTS.forEach(function (ev) {
            var b = bouton('evt_nom_' + nomCourt(ev.id), function () { triggerEvent(ev.id); }, 'evt');
            b.setAttribute('data-evt', ev.id);
            boutons.appendChild(b);
        });
        var bOffline = bouton('cockpit_hors_connexion', function () {
            setOffline(!state.offline, !state.offline);
            toast(state.offline ? 'toast_hors_ligne_simule' : 'toast_en_ligne');
        }, 'evt cockpit-offline');
        bOffline.setAttribute('aria-pressed', 'false');
        boutons.appendChild(bOffline);
        elBoutons.offline = bOffline;
        demo.appendChild(boutons);
        corps.appendChild(demo);

        // toasts
        zoneToast = document.createElement('div');
        zoneToast.className = 'cockpit-toast';
        zoneToast.setAttribute('role', 'status');
        zoneToast.setAttribute('aria-live', 'polite');
        corps.appendChild(zoneToast);

        // bouton replier (dans la tête, à droite)
        elReplier = document.createElement('button');
        elReplier.type = 'button';
        elReplier.className = 'cockpit-replier';
        elReplier.setAttribute('aria-expanded', state.collapsed ? 'false' : 'true');
        elReplier.setAttribute('data-i18n', state.collapsed ? 'cockpit_deplier' : 'cockpit_replier');
        elReplier.addEventListener('click', function () {
            state.collapsed = !state.collapsed;
            cockpit.classList.toggle('replie', state.collapsed);
            elReplier.setAttribute('aria-expanded', state.collapsed ? 'false' : 'true');
            elReplier.textContent = traduire(state.collapsed ? 'cockpit_deplier' : 'cockpit_replier');
            ajusterMargeBas();
            sauver();
        });
        tete.appendChild(elReplier);

        cockpit.appendChild(corps);
        document.body.appendChild(cockpit);
        document.body.classList.add('has-cockpit');
        ajusterMargeBas();
    }

    function nomCourt(id) {
        return { 'remous': 'remous', 'tunnel': 'tunnel', 'uk-control': 'uk', 'family-pause': 'pause', 'fr-return': 'retour' }[id] || id;
    }

    function bouton(cle, action, classe) {
        var b = document.createElement('button');
        b.type = 'button';
        b.className = 'cockpit-bouton ' + (classe || '');
        b.setAttribute('data-i18n', cle);
        b.textContent = traduire(cle);
        b.addEventListener('click', action);
        return b;
    }

    function ajusterMargeBas() {
        if (!cockpit) { return; }
        document.body.style.paddingBottom = (cockpit.offsetHeight + 8) + 'px';
    }

    function majCockpit() {
        if (!cockpit) { return; }
        if (elRemplissage) { elRemplissage.style.transform = 'scaleX(' + state.progress + ')'; }
        if (elNavette) { elNavette.style.left = (state.progress * 100) + '%'; }
        if (elEtapes) {
            var lis = elEtapes.querySelectorAll('li');
            for (var i = 0; i < lis.length; i++) {
                lis[i].classList.toggle('active', lis[i].getAttribute('data-evt') === state.event);
            }
        }
        if (elReseau) {
            elReseau.textContent = traduire(state.offline ? 'cockpit_hors_ligne' : 'cockpit_en_ligne');
            elReseau.setAttribute('data-i18n', state.offline ? 'cockpit_hors_ligne' : 'cockpit_en_ligne');
        }
        if (elBoutons.offline) {
            elBoutons.offline.setAttribute('aria-pressed', state.offline ? 'true' : 'false');
            elBoutons.offline.classList.toggle('actif', state.offline);
        }
        if (elBoutons.start) { elBoutons.start.disabled = state.status === 'running'; }
        if (elBoutons.pause) {
            elBoutons.pause.disabled = state.status !== 'running' && state.status !== 'paused';
            elBoutons.pause.textContent = traduire(state.status === 'paused' ? 'cockpit_reprendre' : 'cockpit_pause');
            elBoutons.pause.setAttribute('data-i18n', state.status === 'paused' ? 'cockpit_reprendre' : 'cockpit_pause');
        }
        ajusterMargeBas();
    }

    /* ---------- API publique ---------- */
    window.TraverseeEngine = {
        version: '1.0.0',
        EVENTS: EVENTS,
        DUREE_MS: DUREE_MS,
        start: start,
        pause: pause,
        resume: resume,
        reset: function () { reinitialiser(false); },
        triggerEvent: triggerEvent,
        setOffline: function (horsLigne, simule) { setOffline(horsLigne, simule); },
        setLangue: setLangue,
        getState: function () {
            return {
                status: state.status,
                progress: state.progress,
                phase: phaseDepuisProgress(state.progress),
                event: state.event,
                lang: state.lang,
                offline: state.offline,
                darkEngine: engineDark
            };
        },
        on: function (nom, cb) {
            (abos[nom] = abos[nom] || []).push(cb);
        },
        off: function (nom, cb) {
            var liste = abos[nom] || [];
            var idx = liste.indexOf(cb);
            if (idx !== -1) { liste.splice(idx, 1); }
        }
    };

    /* ---------- amorçage ---------- */
    function amorcer() {
        restaurer();
        construireCockpit();

        // synchronise l'effet avec l'état de traversée géré en session côté serveur
        if (BOOT.traversee && !BOOT.traversee.terminee && BOOT.traversee.cle) {
            var idServeur = null;
            for (var i = 0; i < EVENTS.length; i++) {
                if (EVENTS[i].cle === BOOT.traversee.cle) { idServeur = EVENTS[i].id; break; }
            }
            if (idServeur) {
                state.event = idServeur;
                appliquerEffet(idServeur);
            }
        }

        appliquerTraductions();
        if (state.offline) { setOffline(true, state.offlineSimule); }
        if (typeof navigator !== 'undefined' && navigator.onLine === false) { setOffline(true, false); }

        // badge « passeport famille » : mis à jour par les événements 'traversee:jeu' du module jeu
        window.addEventListener('traversee:jeu', function (e) {
            if (!elBadgeJeu) { return; }
            var d = e.detail || {};
            var total = d.total || 6;
            elBadgeJeu.textContent = '🎲 ' + (d.count != null ? d.count : 0) + '/' + total;
            if (d.id && elBoutonJeu) {
                elBoutonJeu.classList.remove('pulse');
                void elBoutonJeu.offsetWidth; // reflow : relance l'animation
                elBoutonJeu.classList.add('pulse');
            }
        });
        window.addEventListener('online', function () {
            setOffline(false, false);
            toast('toast_en_ligne');
        });
        window.addEventListener('offline', function () {
            setOffline(true, false);
            toast('toast_hors_ligne');
        });
        window.addEventListener('resize', ajusterMargeBas);
        window.addEventListener('beforeunload', sauver);

        setInterval(tick, 100);
        majCockpit();
        emitState();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', amorcer);
    } else {
        amorcer();
    }
})();
