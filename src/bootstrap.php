<?php

declare(strict_types=1);

/**
 * Amorçage du site : configuration, session, i18n, données et helpers.
 * Aucun autoloader Composer requis à l'exécution : le site doit tourner
 * tel quel sur l'hébergement mutualisé (vendor/ n'est pas déployé).
 */

error_reporting(E_ALL);
ini_set('display_errors', '0');

session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();

// config.local.php (ignoré par git) prioritaire sur l'exemple committé
$configFile = is_file(dirname(__DIR__) . '/config.local.php')
    ? dirname(__DIR__) . '/config.local.php'
    : dirname(__DIR__) . '/config.example.php';
$GLOBALS['CONFIG'] = require $configFile;

$GLOBALS['I18N'] = require __DIR__ . '/i18n.php';
require __DIR__ . '/data.php';
require __DIR__ . '/audioguide.php';

/** Échappe une chaîne pour le HTML (XSS). */
function e(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

/** Traduit une clé dans la langue courante (session), repli sur le français. */
function t(string $key): string
{
    $lang = $_SESSION['lang'] ?? 'fr';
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
    $lang = $_SESSION['lang'] ?? 'fr';
    return $item[$cle . '_' . $lang] ?? $item[$cle . '_fr'] ?? '';
}

/** Rend un template dans le layout. */
function render(string $template, array $vars = []): void
{
    $vars['template'] = $vars['template'] ?? $template;
    extract($vars, EXTR_SKIP);
    require dirname(__DIR__) . '/templates/layout.php';
}
