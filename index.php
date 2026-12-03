<?php

declare(strict_types=1);

/**
 * Point d'entrée unique du site (front controller).
 * 100 % PHP, zéro JavaScript : les interactions passent par des liens
 * et des paramètres GET, l'état est conservé en session.
 */

require __DIR__ . '/src/bootstrap.php';

// Langue (?lang=fr|en) — prépare le défi Eurotunnel (interface FR/EN)
if (isset($_GET['lang']) && in_array($_GET['lang'], ['fr', 'en'], true)) {
    $_SESSION['lang'] = $_GET['lang'];
}
$lang = $_SESSION['lang'] ?? 'fr';

// Thème (?theme=clair|sombre) — prépare le mode sombre du défi Eurotunnel
if (isset($_GET['theme']) && in_array($_GET['theme'], ['clair', 'sombre'], true)) {
    $_SESSION['theme'] = $_GET['theme'];
}
$theme = $_SESSION['theme'] ?? 'clair';

// Public (?profil=enfant|adulte) — textes simples + grandes icônes, ou plus de détails
if (isset($_GET['profil']) && in_array($_GET['profil'], ['enfant', 'adulte'], true)) {
    $_SESSION['profil'] = $_GET['profil'];
}
$profil = $_SESSION['profil'] ?? 'adulte';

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
    'salles' => salles(),
    'salle' => $salle,
    'annee' => (int) date('Y'),
]);
