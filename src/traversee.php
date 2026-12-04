<?php

declare(strict_types=1);

/**
 * Défi Getlink Eurotunnel — « Traversée sous la Manche ».
 *
 * 100 % PHP + session (zéro JavaScript, conformément à AGENTS.md) :
 * - mode automatique : la traversée démarre (?traversee=start), dure
 *   TRAVERSEE_DUREE secondes (simulation accélérée de ~35 min) et enchaîne
 *   5 événements : remous, tunnel, contrôle britannique, retour côté
 *   français, pause en famille (quiz hors connexion) ;
 * - mode manuel (démonstration jury) : ?traversee=<cle> force l'événement
 *   demandé ; ?traversee=reset / stop termine la traversée.
 *
 * Le mini-jeu familial « Défi Famille sous la Manche » vit dans src/jeu.php,
 * lui aussi 100 % en session.
 */

/** Durée simulée de la traversée en secondes. */
const TRAVERSEE_DUREE = 100;

/** Durée d'un palier d'événement en secondes. */
const TRAVERSEE_PALIER = 20;

/** Liste ordonnée des étapes de la traversée. */
const TRAVERSEE_ETAPES = ['remous', 'tunnel', 'controle', 'retour', 'pause'];

/** Libellés courts des étapes (pastilles de la barre de traversée). */
const TRAVERSEE_NOMS = [
    'remous' => 'bar_pill_remous',
    'tunnel' => 'bar_pill_tunnel',
    'controle' => 'bar_pill_controle',
    'retour' => 'bar_pill_retour',
    'pause' => 'bar_pill_pause',
];

/**
 * Applique le paramètre GET ?traversee=start|stop|reset|<étape> à la session
 * (appelé par index.php à chaque requête) et retourne l'état courant.
 */
function traversee_appliquer_get(): ?array
{
    if (isset($_GET['traversee'])) {
        $action = (string) $_GET['traversee'];
        if ($action === 'start') {
            traversee_start();
        } elseif ($action === 'stop' || $action === 'reset') {
            traversee_stop();
        } elseif (in_array($action, TRAVERSEE_ETAPES, true)) {
            traversee_declencher($action);
        }
    }
    return traversee_etat();
}

/** Démarre une nouvelle traversée (mode automatique). */
function traversee_start(): void
{
    $_SESSION['traversee'] = ['debut' => time()];
}

/** Termine la traversée en cours (et efface un éventuel événement manuel). */
function traversee_stop(): void
{
    unset($_SESSION['traversee']);
}

/** Déclenche manuellement un événement de la traversée (démonstration). */
function traversee_declencher(string $cle): void
{
    if (!in_array($cle, TRAVERSEE_ETAPES, true)) {
        return;
    }
    if (!isset($_SESSION['traversee']['debut'])) {
        $_SESSION['traversee'] = ['debut' => time()];
    }
    $_SESSION['traversee']['manuel'] = $cle;
}

/**
 * État courant de la traversée : null si aucune, sinon
 * ['debut' => int, 'etape' => int, 'cle' => string, 'terminee' => bool].
 * Un événement manuel forcé a priorité sur le chrono automatique.
 */
function traversee_etat(): ?array
{
    if (!isset($_SESSION['traversee']['debut'])) {
        return null;
    }
    if (isset($_SESSION['traversee']['manuel'])) {
        $cle = (string) $_SESSION['traversee']['manuel'];
        return [
            'debut' => (int) $_SESSION['traversee']['debut'],
            'etape' => (int) array_search($cle, TRAVERSEE_ETAPES, true),
            'cle' => $cle,
            'terminee' => false,
        ];
    }
    $ecoule = time() - (int) $_SESSION['traversee']['debut'];
    if ($ecoule >= TRAVERSEE_DUREE) {
        traversee_stop();
        return ['debut' => 0, 'etape' => -1, 'cle' => 'fin', 'terminee' => true];
    }
    $etape = intdiv($ecoule, TRAVERSEE_PALIER);
    $cle = TRAVERSEE_ETAPES[$etape] ?? 'pause';
    return [
        'debut' => (int) $_SESSION['traversee']['debut'],
        'etape' => $etape,
        'cle' => $cle,
        'terminee' => false,
    ];
}

/**
 * Langue forcée par la traversée (contrôle britannique = anglais,
 * retour côté français = français), null si l'étape ne force rien.
 */
function traversee_langue_forcee(?array $traversee): ?string
{
    if ($traversee === null || $traversee['terminee']) {
        return null;
    }
    return match ($traversee['cle']) {
        'controle' => 'en',
        'retour' => 'fr',
        default => null,
    };
}
