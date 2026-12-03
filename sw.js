/* ============================================================
   sw.js — Service Worker auto-hébergé (défi Getlink Eurotunnel)
   Mode hors connexion / dégradé :
   - pre-cache léger de l'app shell + routes clés (FR et EN) ;
   - pages HTML en network-first avec repli sur le cache
     (y compris les pages ?page=salle&id=... visitées) ;
   - audio assets/audio/*.m4a JAMAIS pre-caché : cache paresseux
     à la première demande uniquement ;
   - autres assets statiques en stale-while-revalidate.
   Zéro ressource externe : tout est servi depuis ce domaine.
   ============================================================ */
'use strict';

var CACHE = 'musee-manche-v3';

/* App shell + routes clés, en FR et en EN (pont bilingue hors connexion).
   PAS de assets/audio/*.m4a ici : trop lourd, mis en cache à la demande. */
var SHELL = [
    '/',
    '/?page=accueil',
    '/?page=accueil&lang=en',
    '/?page=musee',
    '/?page=musee&lang=en',
    '/?page=quiz',
    '/?page=quiz&lang=en',
    '/?page=casse',
    '/?page=casse&lang=en',
    '/assets/css/style.css',
    '/assets/js/traversee.js',
    '/assets/js/traversee-cinema.js',
    '/assets/js/traversee-jeu.js'
];

self.addEventListener('install', function (event) {
    event.waitUntil(
        caches.open(CACHE)
            .then(function (cache) {
                // Chaque entrée est ajoutée individuellement : une URL en
                // échec ne doit pas faire échouer toute l'installation.
                return Promise.all(SHELL.map(function (url) {
                    return cache.add(url).catch(function () { /* ignoré */ });
                }));
            })
            .then(function () { return self.skipWaiting(); })
    );
});

self.addEventListener('activate', function (event) {
    event.waitUntil(
        caches.keys()
            .then(function (cles) {
                return Promise.all(cles.map(function (cle) {
                    if (cle !== CACHE) { return caches.delete(cle); }
                }));
            })
            .then(function () { return self.clients.claim(); })
    );
});

self.addEventListener('message', function (event) {
    if (event.data && event.data.type === 'SKIP_WAITING') { self.skipWaiting(); }
});

self.addEventListener('fetch', function (event) {
    var req = event.request;
    if (req.method !== 'GET') { return; } // POST (quiz, CSRF) : réseau uniquement
    var url = new URL(req.url);
    if (url.origin !== location.origin) { return; } // aucune requête externe

    // --- Audio (audioguide .m4a) : cache d'abord, remplissage paresseux ---
    if (/\.m4a($|\?)/.test(url.pathname + url.search) || url.pathname.indexOf('/assets/audio/') === 0) {
        event.respondWith(
            caches.match(req).then(function (hit) {
                if (hit) { return hit; }
                return fetch(req).then(function (rep) {
                    if (rep && rep.ok) {
                        var clone = rep.clone();
                        caches.open(CACHE).then(function (cache) { cache.put(req, clone); });
                    }
                    return rep;
                }).catch(function () {
                    return caches.match(req).then(function (hit2) {
                        if (hit2) { return hit2; }
                        throw new Error('Audio hors connexion indisponible');
                    });
                });
            })
        );
        return;
    }

    // --- Pages HTML : network-first, repli sur le cache (shell + salles visitées) ---
    if (req.mode === 'navigate') {
        event.respondWith(
            fetch(req).then(function (rep) {
                if (rep && rep.ok) {
                    var clone = rep.clone();
                    caches.open(CACHE).then(function (cache) { cache.put(req, clone); });
                }
                return rep;
            }).catch(function () {
                return caches.match(req).then(function (hit) {
                    return hit || caches.match('/') || caches.match('/?page=accueil');
                });
            })
        );
        return;
    }

    // --- Autres assets statiques (css, js, images) : stale-while-revalidate ---
    event.respondWith(
        caches.match(req).then(function (hit) {
            var reseau = fetch(req).then(function (rep) {
                if (rep && rep.ok) {
                    var clone = rep.clone();
                    caches.open(CACHE).then(function (cache) { cache.put(req, clone); });
                }
                return rep;
            }).catch(function () { return hit; });
            return hit || reseau;
        })
    );
});
