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
// Défi Eurotunnel : mode dégradé « signal tunnel / bas débit » (?degrade=normal|faible)
$degrade = preference('degrade', ['normal', 'faible']);

// Défi Eurotunnel : ?traversee=start|stop|reset|<étape> (état 100 % en session)
if (isset($_GET['traversee'])) {
    $actionTraversee = (string) $_GET['traversee'];
    if ($actionTraversee === 'start') {
        traversee_start();
    } elseif ($actionTraversee === 'stop' || $actionTraversee === 'reset') {
        traversee_stop();
    } elseif (in_array($actionTraversee, TRAVERSEE_ETAPES, true)) {
        traversee_declencher($actionTraversee);
    }
}
$traversee = traversee_etat();
$langForcee = traversee_langue_forcee($traversee);
if ($langForcee !== null) {
    $lang = $langForcee;
}
// Langue utilisée par t() et champ() pour cette requête (sans toucher au choix en session)
$GLOBALS['LANGUE'] = $lang;

// Routage minimal : ?page=accueil|musee|salle|quiz|casse (liste blanche anti-injection)
$page = $_GET['page'] ?? 'accueil';
$pages = ['accueil', 'musee', 'salle', 'quiz', 'casse'];
if (!in_array($page, $pages, true)) {
    $page = '404';
}

// Salle demandée : ?page=salle&id=2016 (id = année, entier uniquement)
$salle = null;
if ($page === 'salle') {
    $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
    $salle = is_int($id) ? salle($id) : null;
    if ($salle === null) {
        $page = '404';
    }
}

if ($page === '404') {
    http_response_code(404);
}

// Défi Eurotunnel — « Défi Famille sous la Manche » : liens GET whitelistés,
// état 100 % en session. ?jeu_rep=0|1|2 répond ; ?jeu=reset rejoue.
if (isset($_GET['jeu']) && $_GET['jeu'] === 'reset') {
    jeu_reset();
}
if (isset($_GET['jeu_rep'])) {
    $jeuRep = filter_var($_GET['jeu_rep'], FILTER_VALIDATE_INT);
    if (is_int($jeuRep)) {
        jeu_repondre($jeuRep);
    }
}

// Quiz hors connexion (défi Eurotunnel) : POST protégé par CSRF,
// navigation GET ?quiz=suite (question suivante / résultats) et ?quiz=reset
$quizResultat = null;
if ($page === 'quiz') {
    $quizAction = $_GET['quiz'] ?? null;
    if ($quizAction === 'reset') {
        quiz_reset();
    } elseif ($quizAction === 'suite') {
        quiz_suite();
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

// Casse-mémoire 2046 (défi Capgemini) : partie en session, chaque action
// redirige vers ?page=casse (Post/Redirect/Get : F5 ne rejoue pas le tour)
$casse = null;
if ($page === 'casse') {
    $largeurRaquette = $profil === 'enfant' ? 5 : 3;
    $casse = $_SESSION['casse'] ?? casse_nouvelle_partie($largeurRaquette);
    if (isset($_GET['action'])) {
        $_SESSION['casse'] = casse_action($casse, $_GET, $largeurRaquette);
        header('Location: ?page=casse', true, 303);
        exit;
    }
    // Le trajet n'est animé qu'une fois : un rechargement affiche la position finale
    $_SESSION['casse'] = ['trajet' => []] + $casse;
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
    'traversee' => $traversee,
    'degrade' => $degrade,
    'jeu' => jeu_etat(),
    'quizEtat' => quiz_etat(),
    'quizQuestions' => quiz_questions(),
    'quizResultat' => $quizResultat,
    'casse' => $casse,
    'annee' => (int) date('Y'),
]);
