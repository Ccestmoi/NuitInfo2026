<?php

declare(strict_types=1);

/**
 * Amorçage du site : configuration, session, i18n, données et helpers.
 * Aucun autoloader Composer requis à l'exécution : le site doit tourner
 * tel quel sur l'hébergement mutualisé (vendor/ n'est pas déployé).
 */

error_reporting(E_ALL);
ini_set('display_errors', '0');
ini_set('session.cookie_httponly', '1');

// Cookie de session « Secure » UNIQUEMENT en HTTPS : sinon un navigateur
// sur http:// (test local du jury) refuse de renvoyer le cookie et la
// session — donc le Défi Famille — semble « cassée » d'une page à l'autre.
$https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
ini_set('session.cookie_secure', $https ? '1' : '0');
session_set_cookie_params(0, '/', '', $https, true);
session_start();

// config.local.php (ignoré par git) prioritaire sur l'exemple committé
$configFile = is_file(dirname(__DIR__) . '/config.local.php')
    ? dirname(__DIR__) . '/config.local.php'
    : dirname(__DIR__) . '/config.example.php';
$GLOBALS['CONFIG'] = require $configFile;

$GLOBALS['I18N'] = require __DIR__ . '/i18n.php';
require __DIR__ . '/data.php';
require __DIR__ . '/audioguide.php';
require __DIR__ . '/traversee.php';
require __DIR__ . '/jeu.php';
require __DIR__ . '/quiz.php';
require __DIR__ . '/casse.php';
require __DIR__ . '/navigation.php';

/** Échappe une chaîne pour le HTML (XSS). */
function e(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

/**
 * Langue d'affichage de la requête : celle forcée par la traversée Eurotunnel
 * (définie dans index.php) sinon le choix du visiteur en session.
 */
function langue(): string
{
    return $GLOBALS['LANGUE'] ?? $_SESSION['lang'] ?? 'fr';
}

/** Traduit une clé dans la langue courante, repli sur le français. */
function t(string $key): string
{
    $lang = langue();
    return $GLOBALS['I18N'][$lang][$key] ?? $GLOBALS['I18N']['fr'][$key] ?? $key;
}

/**
 * Préférence visiteur lue dans ?$cle= (liste blanche), gardée en session.
 * La première valeur de $valeurs est la valeur par défaut.
 */
function preference(string $cle, array $valeurs): string
{
    if (isset($_GET[$cle]) && in_array($_GET[$cle], $valeurs, true)) {
        $_SESSION[$cle] = $_GET[$cle];
    }
    return $_SESSION[$cle] ?? $valeurs[0];
}

/** Lit un champ traduit d'une salle/artefact (ex. 'titre' → titre_fr), repli sur le français. */
function champ(array $item, string $cle): string
{
    $lang = langue();
    return $item[$cle . '_' . $lang] ?? $item[$cle . '_fr'] ?? '';
}

/** Rend un template dans le layout. */
function render(string $template, array $vars = []): void
{
    $vars['template'] = $vars['template'] ?? $template;
    extract($vars, EXTR_SKIP);
    require dirname(__DIR__) . '/templates/layout.php';
}

/** Token CSRF de la session (créé à la volée). */
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

/** Vérifie le token CSRF d'une requête POST. */
function csrf_verifier(): bool
{
    return isset($_POST['csrf']) && hash_equals(csrf_token(), (string) $_POST['csrf']);
}
