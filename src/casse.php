<?php

declare(strict_types=1);

/**
 * Défi Casse-site (Capgemini) — « Casse-mémoire 2046 ».
 *
 * Casse-briques 100 % PHP, zéro JavaScript : tout l’état du jeu vit en
 * $_SESSION, chaque action (gauche / droite / lancer / reset) est un lien
 * GET vers index.php?page=casse, et la grille est réaffichée en HTML/CSS
 * (divs colorées). Les briques sont des souvenirs-années du musée de 2046 ;
 * une brique bonus « restauration de souvenir » rend une vie.
 */

/** Nombre de colonnes du plateau. */
const CASSE_COLONNES = 8;

/** Nombre de lignes de briques (la ligne suivante est celle de la raquette). */
const CASSE_LIGNES = 4;

/** Vies au départ d’une partie. */
const CASSE_VIES_DEPART = 3;

/** Nombre de niveaux avant la victoire. */
const CASSE_NIVEAUX_MAX = 3;

/** Points par brique détruite. */
const CASSE_POINTS_BRIQUE = 10;

/** Points bonus quand un niveau est terminé. */
const CASSE_POINTS_NIVEAU = 50;

/**
 * Années-souvenirs affichées sur les briques d’un niveau (2006–2046).
 */
function casse_souvenirs(int $niveau): array
{
    $n = CASSE_COLONNES * CASSE_LIGNES;
    $souvenirs = [];
    for ($i = 0; $i < $n; $i++) {
        $souvenirs[] = min(2046, 2006 + intdiv($i * 40 + ($niveau - 1) * 7, $n));
    }
    return $souvenirs;
}

/** État normalisé du jeu (l’initialise à la première visite). */
function casse_etat(): array
{
    if (!isset($_SESSION['casse']['briques'])) {
        casse_init();
    }
    $e = $_SESSION['casse'];
    return [
        'niveau' => (int) $e['niveau'],
        'score' => (int) $e['score'],
        'vies' => (int) $e['vies'],
        'paddle' => (int) $e['paddle'],
        'balle' => $e['balle'],
        'briques' => $e['briques'],
        'termine' => (bool) $e['termine'],
        'perdu' => (bool) $e['perdu'],
        'dernierEvenement' => $e['dernierEvenement'] ?? null,
    ];
}

/** Nouvelle partie. */
function casse_init(): void
{
    $paddle = intdiv(CASSE_COLONNES, 2);
    $_SESSION['casse'] = [
        'niveau' => 1,
        'score' => 0,
        'vies' => CASSE_VIES_DEPART,
        'paddle' => $paddle,
        'balle' => ['x' => $paddle, 'y' => CASSE_LIGNES, 'dx' => 1, 'dy' => -1, 'lancee' => false],
        'briques' => array_fill(0, CASSE_COLONNES * CASSE_LIGNES, true),
        'termine' => false,
        'perdu' => false,
        'dernierEvenement' => null,
    ];
}

/** Remet une partie à zéro. */
function casse_reset(): void
{
    casse_init();
}

/**
 * Joue une action : 'gauche' | 'droite' | 'lancer' | 'reset'.
 * Chaque clic déplace la raquette (et la balle si elle est lancée) ;
 * 'lancer' démarre la balle puis fait avancer le jeu d’un cran.
 */
function casse_action(string $action): array
{
    if ($action === 'reset') {
        casse_reset();
        return casse_etat();
    }
    $etat = casse_etat();
    if ($etat['termine']) {
        return $etat;
    }
    switch ($action) {
        case 'gauche':
            $_SESSION['casse']['paddle'] = max(0, $etat['paddle'] - 1);
            break;
        case 'droite':
            $_SESSION['casse']['paddle'] = min(CASSE_COLONNES - 1, $etat['paddle'] + 1);
            break;
        case 'lancer':
            if (!$etat['balle']['lancee']) {
                $_SESSION['casse']['balle']['lancee'] = true;
            }
            break;
        default:
            return $etat; // action inconnue : rien ne change
    }
    // la balle posée sur la raquette suit la raquette
    if (!$_SESSION['casse']['balle']['lancee']) {
        $_SESSION['casse']['balle']['x'] = $_SESSION['casse']['paddle'];
    }
    casse_tick();
    return casse_etat();
}

/** Fait avancer la balle d’une case et gère les collisions. */
function casse_tick(): void
{
    $b = &$_SESSION['casse']['balle'];
    if (!$b['lancee']) {
        return;
    }
    $nx = $b['x'] + $b['dx'];
    if ($nx < 0) {
        $nx = 0;
        $b['dx'] = 1;
    } elseif ($nx >= CASSE_COLONNES) {
        $nx = CASSE_COLONNES - 1;
        $b['dx'] = -1;
    }
    $ny = $b['y'] + $b['dy'];
    if ($ny < 0) {
        $ny = 0;
        $b['dy'] = 1;
    }

    // collision avec une brique ?
    if ($ny < CASSE_LIGNES) {
        $i = $ny * CASSE_COLONNES + $nx;
        if ($_SESSION['casse']['briques'][$i]) {
            $_SESSION['casse']['briques'][$i] = false;
            $_SESSION['casse']['score'] += CASSE_POINTS_BRIQUE * $_SESSION['casse']['niveau'];
            $_SESSION['casse']['dernierEvenement'] = ($i % 8 === 4) ? 'bonus' : 'brique';
            if ($i % 8 === 4) {
                $_SESSION['casse']['vies'] = min(5, $_SESSION['casse']['vies'] + 1);
            }
            $b['x'] = $nx;
            $b['y'] = $ny;
            $b['dy'] = -$b['dy'];
            casse_niveau_termine();
            return;
        }
    }

    $b['x'] = $nx;
    $b['y'] = $ny;

    // la raquette rattrape la balle ?
    if ($b['y'] === CASSE_LIGNES && $b['x'] === $_SESSION['casse']['paddle']) {
        $b['dy'] = -1;
        $b['y'] = CASSE_LIGNES - 1;
        $b['dx'] = ($_SESSION['casse']['paddle'] % 2 === 0) ? 1 : -1;
        $_SESSION['casse']['dernierEvenement'] = null;
        return;
    }

    // la balle est perdue en bas du plateau
    if ($b['y'] > CASSE_LIGNES) {
        $_SESSION['casse']['vies']--;
        if ($_SESSION['casse']['vies'] <= 0) {
            $_SESSION['casse']['termine'] = true;
            $_SESSION['casse']['perdu'] = true;
            $_SESSION['casse']['dernierEvenement'] = 'perdu';
            return;
        }
        $_SESSION['casse']['dernierEvenement'] = 'vie';
        $b = ['x' => $_SESSION['casse']['paddle'], 'y' => CASSE_LIGNES, 'dx' => 1, 'dy' => -1, 'lancee' => false];
    }
}

/** Niveau terminé quand il n’y a plus de briques : niveau suivant ou victoire. */
function casse_niveau_termine(): void
{
    if (in_array(true, $_SESSION['casse']['briques'], true)) {
        return;
    }
    $_SESSION['casse']['score'] += CASSE_POINTS_NIVEAU;
    if ($_SESSION['casse']['niveau'] >= CASSE_NIVEAUX_MAX) {
        $_SESSION['casse']['termine'] = true;
        $_SESSION['casse']['perdu'] = false;
        $_SESSION['casse']['dernierEvenement'] = 'gagne';
        return;
    }
    $_SESSION['casse']['niveau']++;
    $_SESSION['casse']['vies'] = min(5, $_SESSION['casse']['vies'] + 1);
    $_SESSION['casse']['briques'] = array_fill(0, CASSE_COLONNES * CASSE_LIGNES, true);
    $_SESSION['casse']['balle'] = [
        'x' => $_SESSION['casse']['paddle'],
        'y' => CASSE_LIGNES,
        'dx' => 1,
        'dy' => -1,
        'lancee' => false,
    ];
    $_SESSION['casse']['dernierEvenement'] = 'niveau';
}

/**
 * Grille rendue pour la template : une cellule par case, avec brique,
 * balle et raquette aux bons endroits.
 */
function casse_grille(array $etat): array
{
    $souvenirs = casse_souvenirs($etat['niveau']);
    $grille = [];
    for ($y = 0; $y <= CASSE_LIGNES; $y++) {
        for ($x = 0; $x < CASSE_COLONNES; $x++) {
            $cellule = ['x' => $x, 'y' => $y, 'brique' => null, 'balle' => false, 'raquette' => false];
            if ($y < CASSE_LIGNES) {
                $i = $y * CASSE_COLONNES + $x;
                if ($etat['briques'][$i]) {
                    $cellule['brique'] = ['annee' => $souvenirs[$i], 'bonus' => $i % 8 === 4];
                }
            } elseif ($x === $etat['paddle']) {
                $cellule['raquette'] = true;
            }
            if ($etat['balle']['x'] === $x && $etat['balle']['y'] === $y) {
                $cellule['balle'] = true;
            }
            $grille[] = $cellule;
        }
    }
    return $grille;
}
