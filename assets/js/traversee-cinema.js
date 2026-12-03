/* ============================================================
   Défi Getlink Eurotunnel — Cinématiques modernistes (étape 2)
   assets/js/traversee-cinema.js — vanilla JS, zéro dépendance.

   S'accroche au bus de window.TraverseeEngine (étape 1) :
     - 'tunnel'      -> mini-film poster : jour -> nuit, le train
                        LeShuttle plonge dans le portail du tunnel (~4,2 s, Échap/Passer)
     - 'remous'      -> overlay de vagues géométriques en bas du viewport (~3,5 s)
     - 'uk-control'  -> grande tuile « Contrôle britannique » FR -> EN,
                        tampon passeport animé, bascule de langue orchestrée ici
     - 'fr-return'   -> tuile miroir « Retour en France » EN -> FR

   Réclame (claims) les événements uk-control / fr-return : le changement
   de langue n'est plus instantané dans traversee.js quand ce module est
   présent (repli instantané sinon). Expose window.TraverseeCinema.
   Animations : uniquement transform / opacity / stroke-dashoffset / clip-path.
   ============================================================ */
(function () {
    'use strict';

    var Engine = window.TraverseeEngine;
    if (!Engine) { return; } // sans moteur, rien à faire (le site reste fonctionnel)

    var I18N = window.TRAVERSEE_I18N || { fr: {}, en: {} };
    var BOOT = window.TRAVERSEE_BOOT || {};
    var RAPIDE = !!window.TRAVERSEE_CINEMA_RAPIDE; // harnais de test
    var REDUIT = !!(window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches);

    // Durées des séquences (ms). En mouvement réduit : transitions instantanées,
    // le mini-film affiche une affiche statique nette. En RAPIDE (tests) : tout est court.
    var DUREES = REDUIT
        ? { film: 1200, nuit: 0, decalTrain: 0, decalTunnel: 0, vague: 1500, auto: 3500, flash: 0, fermeture: 0, accueil: 800 }
        : { film: 4200, nuit: 1000, decalTrain: 900, decalTunnel: 2600, vague: 3500, auto: 3500, flash: 450, fermeture: 550, accueil: 1100 };
    if (RAPIDE) {
        // durées de test courtes, mais en conservant l'ordre des phases du film
        Object.keys(DUREES).forEach(function (k) {
            if (k !== 'film' && k !== 'auto') { DUREES[k] = Math.min(DUREES[k], 120); }
        });
        DUREES.auto = 150;
        DUREES.film = DUREES.nuit + DUREES.decalTunnel + 150;
    }

    function t(cle) {
        var lang = Engine.getState().lang;
        return (I18N[lang] && I18N[lang][cle]) || (I18N.fr && I18N.fr[cle]) || cle;
    }

    function detruire(el) {
        if (!el) { return; }
        if (typeof el.remove === 'function') { el.remove(); }
        else if (el.parentNode) { el.parentNode.removeChild(el); }
    }

    /* ---------- région aria-live pour les annonces ---------- */
    var live = null;
    function announce(msg) {
        if (!live) {
            live = document.createElement('div');
            live.className = 'visuellement-cache';
            live.setAttribute('aria-live', 'polite');
            live.setAttribute('role', 'status');
            document.body.appendChild(live);
        }
        live.textContent = msg;
    }

    /* ============================================================
       A. Mini-film du tunnel (événement « tunnel »)
       ============================================================ */
    var SVG_FILM = '' +
'<svg viewBox="0 0 1200 675" preserveAspectRatio="xMidYMid slice" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">' +
  '<defs>' +
    '<linearGradient id="cielJour" x1="0" y1="0" x2="0" y2="1">' +
      '<stop offset="0" stop-color="#ffe3ae"/><stop offset="0.55" stop-color="#f6e7c8"/><stop offset="1" stop-color="#f6f1e6"/>' +
    '</linearGradient>' +
    '<linearGradient id="cielNuit" x1="0" y1="0" x2="0" y2="1">' +
      '<stop offset="0" stop-color="#0b1220"/><stop offset="0.6" stop-color="#14213a"/><stop offset="1" stop-color="#1d2c47"/>' +
    '</linearGradient>' +
    '<clipPath id="clipPortail"><path d="M 952 560 V 392 A 108 108 0 0 1 1168 392 V 560 Z"/></clipPath>' +
  '</defs>' +
  '<rect class="ciel ciel-jour" x="0" y="0" width="1200" height="675" fill="url(#cielJour)"/>' +
  '<rect class="ciel ciel-nuit" x="0" y="0" width="1200" height="675" fill="url(#cielNuit)"/>' +
  // soleil géométrique à rayons
  '<g class="soleil">' +
    '<circle cx="920" cy="150" r="52" fill="#e8a13c"/>' +
    '<g fill="#e8a13c">' +
      '<rect x="914" y="66" width="12" height="26" rx="4"/>' +
      '<rect x="914" y="208" width="12" height="26" rx="4"/>' +
      '<rect x="836" y="144" width="26" height="12" rx="4"/>' +
      '<rect x="978" y="144" width="26" height="12" rx="4"/>' +
      '<rect x="860" y="90" width="11" height="24" rx="4" transform="rotate(-45 865 102)"/>' +
      '<rect x="969" y="90" width="11" height="24" rx="4" transform="rotate(45 974 102)"/>' +
      '<rect x="860" y="186" width="11" height="24" rx="4" transform="rotate(45 865 198)"/>' +
      '<rect x="969" y="186" width="11" height="24" rx="4" transform="rotate(-45 974 198)"/>' +
    '</g>' +
  '</g>' +
  // croissant de lune
  '<g class="lune">' +
    '<path d="M 948 96 A 56 56 0 1 0 948 204 A 44 44 0 1 1 948 96 Z" fill="#f0e9d8"/>' +
    '<circle cx="920" cy="150" r="70" fill="none" stroke="#f0e9d8" stroke-width="1.5" stroke-dasharray="3 9" opacity="0.6"/>' +
  '</g>' +
  // étoiles géométriques
  '<g class="etoiles" fill="#f0e9d8">' +
    '<circle cx="120" cy="80" r="3"/><circle cx="240" cy="140" r="2.4"/><circle cx="360" cy="60" r="2.8"/>' +
    '<circle cx="480" cy="110" r="2.2"/><circle cx="600" cy="50" r="3"/><circle cx="720" cy="120" r="2.4"/>' +
    '<circle cx="820" cy="60" r="2.2"/><circle cx="1080" cy="90" r="2.8"/><circle cx="1140" cy="170" r="2.2"/>' +
    '<path d="M 300 200 l 5 10 l -10 0 Z"/><path d="M 660 170 l 5 10 l -10 0 Z"/><path d="M 1010 200 l 4 8 l -8 0 Z"/>' +
  '</g>' +
  // mer et horizon
  '<rect class="mer" x="0" y="428" width="1200" height="52"/>' +
  '<line class="horizon" x1="0" y1="428" x2="1200" y2="428"/>' +
  '<g class="vagues-mer" fill="none" stroke-linecap="round">' +
    '<path d="M 20 452 q 20 -9 40 0 t 40 0 t 40 0 t 40 0 t 40 0 t 40 0 t 40 0 t 40 0 t 40 0 t 40 0 t 40 0 t 40 0 t 40 0 t 40 0 t 40 0 t 40 0 t 40 0 t 40 0 t 40 0 t 40 0 t 40 0 t 40 0 t 40 0 t 40 0"/>' +
    '<path d="M 40 466 q 20 -8 40 0 t 40 0 t 40 0 t 40 0 t 40 0 t 40 0 t 40 0 t 40 0 t 40 0 t 40 0 t 40 0 t 40 0 t 40 0 t 40 0 t 40 0 t 40 0 t 40 0 t 40 0 t 40 0 t 40 0 t 40 0 t 40 0 t 40 0 t 40 0 t 40 0" opacity="0.55"/>' +
  '</g>' +
  // phare / silhouette de port
  '<g class="phare">' +
    '<path d="M 60 428 L 74 300 L 96 300 L 110 428 Z"/>' +
    '<rect x="70" y="278" width="30" height="24" rx="4"/>' +
    '<circle class="phare-luz" cx="85" cy="290" r="7"/>' +
    '<path class="phare-faisceau" d="M 96 290 L 190 268 L 190 312 Z"/>' +
  '</g>' +
  // ville moderniste à gradins
  '<g class="ville">' +
    '<rect class="batiment b1" x="150" y="306" width="110" height="122"/>' +
    '<path class="batiment b2" d="M 272 428 V 262 h 140 v 166 Z"/>' +
    '<rect class="batiment b2b" x="300" y="236" width="84" height="26"/>' +
    '<path class="batiment b3" d="M 424 428 V 288 a 26 26 0 0 1 26 -26 h 62 a 26 26 0 0 1 26 26 V 428 Z"/>' +
    '<rect class="batiment b4" x="540" y="238" width="150" height="190"/>' +
    '<rect class="batiment b4b" x="572" y="206" width="86" height="32"/>' +
    '<path class="batiment b5" d="M 704 428 V 306 q 0 -44 44 -44 h 56 q 44 0 44 44 V 428 Z"/>' +
    '<rect class="batiment b6" x="856" y="318" width="110" height="110"/>' +
  '</g>' +
  // fenêtres en bandeaux + hublots (s'allument en ambre la nuit)
  '<g class="fenetres">' +
    '<rect class="fen" x="166" y="322" width="78" height="7" rx="3"/><rect class="fen" x="166" y="346" width="78" height="7" rx="3"/><rect class="fen" x="166" y="370" width="78" height="7" rx="3"/><rect class="fen" x="166" y="394" width="78" height="7" rx="3"/>' +
    '<rect class="fen" x="288" y="280" width="108" height="7" rx="3"/><rect class="fen" x="288" y="304" width="108" height="7" rx="3"/><rect class="fen" x="288" y="328" width="108" height="7" rx="3"/><rect class="fen" x="288" y="352" width="108" height="7" rx="3"/><rect class="fen" x="288" y="376" width="108" height="7" rx="3"/><rect class="fen" x="288" y="400" width="108" height="7" rx="3"/>' +
    '<rect class="fen" x="440" y="286" width="90" height="7" rx="3"/><rect class="fen" x="440" y="310" width="90" height="7" rx="3"/><rect class="fen" x="440" y="334" width="90" height="7" rx="3"/><rect class="fen" x="440" y="358" width="90" height="7" rx="3"/><rect class="fen" x="440" y="382" width="90" height="7" rx="3"/>' +
    '<rect class="fen" x="556" y="256" width="118" height="7" rx="3"/><rect class="fen" x="556" y="280" width="118" height="7" rx="3"/><rect class="fen" x="556" y="304" width="118" height="7" rx="3"/><rect class="fen" x="556" y="328" width="118" height="7" rx="3"/><rect class="fen" x="556" y="352" width="118" height="7" rx="3"/><rect class="fen" x="556" y="376" width="118" height="7" rx="3"/><rect class="fen" x="556" y="400" width="118" height="7" rx="3"/>' +
    '<circle class="hublot-fen" cx="748" cy="300" r="9"/><circle class="hublot-fen" cx="792" cy="300" r="9"/><circle class="hublot-fen" cx="748" cy="336" r="9"/><circle class="hublot-fen" cx="792" cy="336" r="9"/><circle class="hublot-fen" cx="748" cy="372" r="9"/><circle class="hublot-fen" cx="792" cy="372" r="9"/><circle class="hublot-fen" cx="770" cy="404" r="9"/>' +
    '<rect class="fen" x="872" y="334" width="78" height="7" rx="3"/><rect class="fen" x="872" y="358" width="78" height="7" rx="3"/><rect class="fen" x="872" y="382" width="78" height="7" rx="3"/>' +
  '</g>' +
  // sol / tablier + rails
  '<rect class="tablier" x="0" y="480" width="1200" height="195"/>' +
  '<line class="rail" x1="0" y1="524" x2="1200" y2="524"/>' +
  '<line class="rail" x1="0" y1="544" x2="1200" y2="544"/>' +
  '<g class="traverses">' +
    '<rect x="30" y="520" width="10" height="28"/><rect x="110" y="520" width="10" height="28"/><rect x="190" y="520" width="10" height="28"/><rect x="270" y="520" width="10" height="28"/><rect x="350" y="520" width="10" height="28"/><rect x="430" y="520" width="10" height="28"/><rect x="510" y="520" width="10" height="28"/><rect x="590" y="520" width="10" height="28"/><rect x="670" y="520" width="10" height="28"/><rect x="750" y="520" width="10" height="28"/><rect x="830" y="520" width="10" height="28"/><rect x="910" y="520" width="10" height="28"/><rect x="990" y="520" width="10" height="28"/><rect x="1070" y="520" width="10" height="28"/><rect x="1150" y="520" width="10" height="28"/>' +
  '</g>' +
  // portail du tunnel (grande arche moderniste à droite)
  '<g class="portail">' +
    '<path class="portail-corps" d="M 940 560 V 392 A 120 120 0 0 1 1180 392 V 560 Z"/>' +
    '<path class="portail-ombre" d="M 952 560 V 392 A 108 108 0 0 1 1168 392 V 560 Z"/>' +
    '<g class="traits-tunnel" clip-path="url(#clipPortail)">' +
      '<rect x="960" y="420" width="120" height="7" rx="3.5"/><rect x="990" y="452" width="150" height="7" rx="3.5"/><rect x="950" y="484" width="100" height="7" rx="3.5"/><rect x="1000" y="516" width="130" height="7" rx="3.5"/>' +
    '</g>' +
  '</g>' +
  // train LeShuttle streamline (positionné à gauche, hors champ au départ)
  '<g class="g-train">' +
    '<path class="faisceau" d="M 300 470 L 560 430 L 560 510 Z"/>' +
    '<path class="train-corps" d="M 20 500 q 0 -34 34 -34 h 176 q 60 0 96 22 q 14 8 14 22 v 12 h -320 Z"/>' +
    '<rect class="train-wagon" x="330" y="452" width="120" height="48" rx="10"/>' +
    '<rect class="train-cabine" x="52" y="476" width="46" height="18" rx="6"/>' +
    '<circle class="train-roue" cx="70" cy="512" r="12"/><circle class="train-roue" cx="150" cy="512" r="12"/><circle class="train-roue" cx="230" cy="512" r="12"/><circle class="train-roue" cx="370" cy="512" r="12"/>' +
    '<circle class="train-nez" cx="296" cy="474" r="8"/>' +
    '<rect class="train-bandeau" x="20" y="496" width="430" height="6"/>' +
  '</g>' +
'</svg>';

    var film = null; // { el, stage, skip, precedent, timers: [] }

    function jouerFilm() {
        if (film) { return; }
        var precedent = document.activeElement;
        var el = document.createElement('div');
        el.className = 'cinema-film' + (REDUIT ? ' reduit' : '');
        el.setAttribute('role', 'dialog');
        el.setAttribute('aria-modal', 'true');
        el.setAttribute('aria-label', t('cinema_aria_film'));

        var stage = document.createElement('div');
        stage.className = 'cinema-stage';
        stage.innerHTML = SVG_FILM;

        var barre = document.createElement('div');
        barre.className = 'cinema-barre';
        var titre = document.createElement('span');
        titre.className = 'cinema-titre';
        titre.textContent = t('cinema_titre');
        var skip = document.createElement('button');
        skip.type = 'button';
        skip.className = 'cinema-passer';
        skip.textContent = t('cinema_passer');
        skip.addEventListener('click', fermerFilm);
        barre.appendChild(titre);
        barre.appendChild(skip);

        el.appendChild(stage);
        el.appendChild(barre);
        document.body.appendChild(el);

        film = { el: el, stage: stage, skip: skip, precedent: precedent, timers: [] };
        announce(t('cinema_annonce_tunnel'));
        if (skip.focus) { skip.focus(); }

        // phases du film : nuit -> train -> entrée dans le tunnel -> fin
        film.timers.push(setTimeout(function () { stage.classList.add('phase-nuit'); }, DUREES.nuit));
        film.timers.push(setTimeout(function () { stage.classList.add('phase-train'); }, DUREES.nuit + DUREES.decalTrain));
        film.timers.push(setTimeout(function () { stage.classList.add('phase-tunnel'); }, DUREES.nuit + DUREES.decalTunnel));
        film.timers.push(setTimeout(fermerFilm, DUREES.film));
    }

    function fermerFilm() {
        if (!film) { return; }
        var f = film;
        film = null;
        f.timers.forEach(clearTimeout);
        f.el.classList.add('ferme');
        setTimeout(function () {
            detruire(f.el);
            if (f.precedent && f.precedent.focus) { f.precedent.focus(); }
        }, DUREES.fermeture);
    }

    /* ============================================================
       B. Overlay de remous (événement « remous »)
       ============================================================ */
    var SVG_VAGUES = '' +
'<svg viewBox="0 0 1200 110" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">' +
  '<g class="vague vague-1"><path d="M -60 70 q 30 -26 60 0 t 60 0 t 60 0 t 60 0 t 60 0 t 60 0 t 60 0 t 60 0 t 60 0 t 60 0 t 60 0 t 60 0 t 60 0 t 60 0 t 60 0 t 60 0 t 60 0 t 60 0 t 60 0 t 60 0 t 60 0 t 60 0 t 60 0 t 60 0 t 60 0 t 60 0 T 1260 70 V 110 H -60 Z"/></g>' +
  '<g class="vague vague-2"><path d="M -60 84 q 30 -22 60 0 t 60 0 t 60 0 t 60 0 t 60 0 t 60 0 t 60 0 t 60 0 t 60 0 t 60 0 t 60 0 t 60 0 t 60 0 t 60 0 t 60 0 t 60 0 t 60 0 t 60 0 t 60 0 t 60 0 t 60 0 t 60 0 t 60 0 t 60 0 t 60 0 t 60 0 t 60 0 T 1260 84 V 110 H -60 Z"/></g>' +
  '<circle class="sonar" cx="600" cy="96" r="18"/>' +
'</svg>';

    var vaguesEl = null;
    var vaguesTimer = null;

    function montrerVagues() {
        if (!vaguesEl) {
            vaguesEl = document.createElement('div');
            vaguesEl.className = 'cinema-vagues';
            vaguesEl.setAttribute('aria-hidden', 'true');
            vaguesEl.innerHTML = SVG_VAGUES;
            document.body.appendChild(vaguesEl);
        }
        vaguesEl.classList.add('visible');
        announce(t('cinema_annonce_remous'));
        if (vaguesTimer) { clearTimeout(vaguesTimer); }
        vaguesTimer = setTimeout(cacherVagues, DUREES.vague);
    }

    function cacherVagues() {
        if (vaguesTimer) { clearTimeout(vaguesTimer); vaguesTimer = null; }
        if (vaguesEl) { vaguesEl.classList.remove('visible'); }
    }

    /* ============================================================
       C/D. Tuiles de contrôle aux frontières (uk-control / fr-return)
       ============================================================ */
    var tile = null; // { el, cta, tampon, fermeture, precedent, estUk, auto, confirme, timers, autoBar }

    function ouvrirTile(which) {
        if (tile) { return; }
        var estUk = which === 'uk';
        var auto = Engine.getState().status === 'running'; // auto-confirmation seulement en mode Auto
        var precedent = document.activeElement;

        var el = document.createElement('div');
        el.className = 'cinema-backdrop tile-' + which + (REDUIT ? ' reduit' : '');

        var box = document.createElement('div');
        box.className = 'tile-controle';
        box.setAttribute('role', 'dialog');
        box.setAttribute('aria-modal', 'true');
        box.setAttribute('aria-label', t(estUk ? 'border_titre_uk' : 'border_titre_fr'));

        var bandeau = document.createElement('div');
        bandeau.className = 'tile-bandeau ' + (estUk ? 'uk' : 'fr');
        bandeau.setAttribute('aria-hidden', 'true');
        box.appendChild(bandeau);

        var hublot = document.createElement('span');
        hublot.className = 'tile-hublot';
        hublot.setAttribute('aria-hidden', 'true');
        hublot.innerHTML = '<svg viewBox="0 0 32 32" width="30" height="30"><circle cx="16" cy="16" r="11" fill="none" stroke="currentColor" stroke-width="2.5"/><circle cx="16" cy="16" r="4.5" fill="currentColor"/></svg>';
        box.appendChild(hublot);

        var h2 = document.createElement('h2');
        h2.className = 'tile-titre';
        h2.textContent = t(estUk ? 'border_titre_uk' : 'border_titre_fr');
        box.appendChild(h2);

        var sous = document.createElement('p');
        sous.className = 'tile-sous';
        sous.textContent = t(estUk ? 'border_sous_titre_uk' : 'border_sous_titre_fr');
        box.appendChild(sous);

        var texte = document.createElement('p');
        texte.className = 'tile-texte';
        texte.textContent = t(estUk ? 'border_texte_uk' : 'border_texte_fr');
        box.appendChild(texte);

        var autoBar = null;
        if (auto) {
            var wrap = document.createElement('div');
            wrap.className = 'tile-auto';
            autoBar = document.createElement('span');
            autoBar.className = 'tile-auto-bar';
            var autoLabel = document.createElement('span');
            autoLabel.className = 'tile-auto-label';
            autoLabel.textContent = t('border_auto');
            wrap.appendChild(autoBar);
            wrap.appendChild(autoLabel);
            box.appendChild(wrap);
            // progression : scaleX piloté en CSS (transform uniquement), durée = DUREES.auto
            autoBar.style.transitionDuration = DUREES.auto + 'ms';
        }

        var cta = document.createElement('button');
        cta.type = 'button';
        cta.className = 'btn tile-cta';
        cta.textContent = t(estUk ? 'border_cta_uk' : 'border_cta_fr');
        box.appendChild(cta);

        var fermeture = document.createElement('p');
        fermeture.className = 'tile-fermeture';
        fermeture.hidden = true;
        box.appendChild(fermeture);

        var tampon = document.createElement('span');
        tampon.className = 'tile-tampon';
        tampon.textContent = t(estUk ? 'border_stamp_uk' : 'border_stamp_fr');
        tampon.setAttribute('aria-hidden', 'true');
        box.appendChild(tampon);

        el.appendChild(box);
        document.body.appendChild(el);

        tile = {
            el: el, cta: cta, tampon: tampon, fermeture: fermeture,
            precedent: precedent, estUk: estUk, auto: auto, autoBar: autoBar,
            confirme: false, timers: []
        };

        cta.addEventListener('click', confirmerTile);
        announce(t(estUk ? 'cinema_annonce_controle' : 'cinema_annonce_retour'));
        if (cta.focus) { cta.focus(); }

        if (auto) {
            // déclenche la barre de progression puis l'auto-confirmation
            setTimeout(function () { if (tile && tile.autoBar) { tile.autoBar.classList.add('en-cours'); } }, 30);
            tile.timers.push(setTimeout(confirmerTile, DUREES.auto));
        }
    }

    function confirmerTile() {
        if (!tile || tile.confirme) { return; }
        tile.confirme = true;
        tile.timers.forEach(clearTimeout);
        var estUk = tile.estUk;

        // tampon circulaire qui s'abat
        tile.tampon.classList.add('tamponne');
        announce(t('cinema_annonce_tampon'));
        // flash balayant le viewport
        flash();
        // bascule de langue orchestrée par la tuile
        Engine.setLangue(estUk ? 'en' : 'fr');
        announce(t('cinema_annonce_langue'));
        // message de bienvenue dans la NOUVELLE langue
        tile.fermeture.textContent = t(estUk ? 'border_accueil_uk' : 'border_accueil_fr');
        tile.fermeture.hidden = false;
        tile.cta.disabled = true;

        if (!estUk) {
            // retour côté français : lève le mode sombre s'il venait du tunnel
            var st = Engine.getState();
            if (st.darkEngine && BOOT.theme !== 'sombre') {
                document.body.classList.remove('dark');
            }
        }
        tile.timers.push(setTimeout(fermerTile, DUREES.accueil));
    }

    function fermerTile() {
        if (!tile) { return; }
        var t2 = tile;
        tile = null;
        t2.timers.forEach(clearTimeout);
        t2.el.classList.add('ferme');
        setTimeout(function () {
            detruire(t2.el);
            if (t2.precedent && t2.precedent.focus) { t2.precedent.focus(); }
        }, DUREES.fermeture);
    }

    /* flash horizontal balayant tout le viewport (transform uniquement) */
    function flash() {
        var f = document.createElement('div');
        f.className = 'cinema-flash';
        f.setAttribute('aria-hidden', 'true');
        document.body.appendChild(f);
        setTimeout(function () { f.classList.add('balaye'); }, 20);
        setTimeout(function () { detruire(f); }, DUREES.flash + 500);
    }

    function fermerTout() {
        fermerFilm();
        fermerTile();
        cacherVagues();
    }

    /* ---------- événements du moteur ---------- */
    function claims(id) {
        // la cinématique orchestre elle-même le moment du changement de langue
        return id === 'uk-control' || id === 'fr-return';
    }

    Engine.on('traversee:event', function (d) {
        var type = d && d.type;
        if (type === 'remous') { montrerVagues(); }
        else if (type === 'tunnel') { jouerFilm(); }
        else if (type === 'uk-control') { ouvrirTile('uk'); }
        else if (type === 'fr-return') { ouvrirTile('fr'); }
        else if (type === 'fin' || type === null || type === undefined) { fermerTout(); }
        if (type !== 'remous') { cacherVagues(); }
        if (type !== 'tunnel' && film) { fermerFilm(); }
        if ((type !== 'uk-control' && type !== 'fr-return') && tile) { fermerTile(); }
    });

    // Échap : ferme le film (skip) ou confirme la tuile (ne piège jamais l'utilisateur)
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' || e.keyCode === 27) {
            if (tile) { confirmerTile(); }
            else if (film) { fermerFilm(); }
        }
    });

    /* ---------- API publique ---------- */
    window.TraverseeCinema = {
        version: '1.0.0',
        claims: claims,
        jouerFilm: jouerFilm,
        fermerFilm: fermerFilm,
        montrerVagues: montrerVagues,
        cacherVagues: cacherVagues,
        ouvrirTile: ouvrirTile,
        confirmerTile: confirmerTile,
        fermerTile: fermerTile,
        fermerTout: fermerTout
    };
})();
