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

// Défi Eurotunnel : ?traversee=start|stop (état 100 % en session)
if (isset($_GET['traversee'])) {
    if ($_GET['traversee'] === 'start') {
        traversee_start();
    } elseif ($_GET['traversee'] === 'stop') {
        traversee_stop();
    }
}
$traversee = traversee_etat();
$langForcee = traversee_langue_forcee($traversee);
if ($langForcee !== null) {
    $lang = $langForcee;
}

// Routage minimal : ?page=accueil|musee|salle|quiz (liste blanche anti-injection)
$page = $_GET['page'] ?? 'accueil';
$pages = ['accueil', 'musee', 'salle', 'quiz'];
if (!in_array($page, $pages, true)) {
    http_response_code(404);
    $page = '404';
}

// Index de la salle (?page=salle&i=N) : entier borné, jamais trusté tel quel
$salleIndex = isset($_GET['i']) ? (int) $_GET['i'] : 0;
$salle = salle($salleIndex);
if ($page === 'salle' && $salle === null) {
    http_response_code(404);
    $page = '404';
}

// Quiz hors connexion (défi Eurotunnel) : POST protégé par CSRF
$quizResultat = null;
if ($page === 'quiz') {
    if (isset($_GET['quiz']) && $_GET['quiz'] === 'reset') {
        quiz_reset();
    }
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!csrf_verifier()) {
            http_response_code(403);
            exit('CSRF invalide');
        }
        if (isset($_POST['reponse'])) {
            $quizResultat = quiz_repondre((int) $_POST['reponse']);
        }
    }
}

render($page, [
    'template' => $page,
    'page' => $page,
    'lang' => $lang,
    'theme' => $theme,
    'salles' => salles(),
    'salle' => $salle,
    'salleIndex' => $salleIndex,
    'traversee' => $traversee,
    'quizEtat' => quiz_etat(),
    'quizQuestions' => quiz_questions(),
    'quizResultat' => $quizResultat,
    'annee' => (int) date('Y'),
]);
