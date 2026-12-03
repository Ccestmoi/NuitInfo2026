<?php

declare(strict_types=1);

/**
 * Point d'entrée unique du site (front controller).
 * 100 % PHP, zéro JavaScript : les interactions passent par des liens
 * et des paramètres GET, l'état est conservé en session.
 */

require __DIR__ . '/src/bootstrap.php';

// Préférences du visiteur, gardées en session (valeur par défaut en premier)
// Langue (?lang=fr|en) — prépare le défi Eurotunnel (interface FR/EN)
$lang = preference('lang', ['fr', 'en']);
// Thème (?theme=clair|sombre) — prépare le mode sombre du défi Eurotunnel
$theme = preference('theme', ['clair', 'sombre']);
// Public (?profil=enfant|adulte) — textes simples + grandes icônes, ou plus de détails
$profil = preference('profil', ['adulte', 'enfant']);
// Accessibilité : texte agrandi (?texte=grand) et contraste élevé (?contraste=fort)
$texte = preference('texte', ['normal', 'grand']);
$contraste = preference('contraste', ['normal', 'fort']);

// Routage minimal : ?page=accueil|musee|salle (liste blanche anti-injection)
$page = $_GET['page'] ?? 'accueil';
$pages = ['accueil', 'musee', 'salle'];
if (!in_array($page, $pages, true)) {
    $page = '404';
}

// Salle demandée : ?page=salle&id=2016 (id = année, entier uniquement)
$salle = null;
if ($page === 'salle') {
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    $salle = is_int($id) ? salle($id) : null;
    if ($salle === null) {
        $page = '404';
    }
}

if ($page === '404') {
    http_response_code(404);
}

render($page, [
    'template' => $page,
    'page' => $page,
    'lang' => $lang,
    'theme' => $theme,
    'profil' => $profil,
    'texte' => $texte,
    'contraste' => $contraste,
    'salles' => salles(),
    'salle' => $salle,
    'annee' => (int) date('Y'),
]);
