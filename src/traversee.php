<?php

declare(strict_types=1);

/**
 * Défi Getlink Eurotunnel — « Traversée sous la Manche ».
 *
 * Toute la logique est en PHP + session (zéro JavaScript) :
 * la traversée dure TRAVERSEE_DUREE secondes (simulation accélérée de
 * ~35 min) et enchaîne 5 événements : remous, tunnel, contrôle britannique,
 * retour côté français, pause en famille (quiz hors connexion).
 */

/** Durée simulée de la traversée en secondes. */
const TRAVERSEE_DUREE = 100;

/** Durée d'un palier d'événement en secondes. */
const TRAVERSEE_PALIER = 20;

/** Liste ordonnée des étapes de la traversée. */
const TRAVERSEE_ETAPES = ['remous', 'tunnel', 'controle', 'retour', 'pause'];

/** Démarre une nouvelle traversée. */
function traversee_start(): void
{
    $_SESSION['traversee'] = ['debut' => time()];
}

/** Termine la traversée en cours. */
function traversee_stop(): void
{
    unset($_SESSION['traversee']);
}

/**
 * État courant de la traversée : null si aucune, sinon
 * ['debut' => int, 'etape' => int, 'cle' => string, 'terminee' => bool].
 */
function traversee_etat(): ?array
{
    if (!isset($_SESSION['traversee']['debut'])) {
        return null;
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
