<?php

declare(strict_types=1);

/**
 * Défi Getlink Eurotunnel — « Défi Famille sous la Manche ».
 * 3 questions rapides, 1 par 1, 100 % $_SESSION, zéro JavaScript.
 * Liens GET whitelistés dans index.php : ?jeu_rep=0|1|2, ?jeu=reset.
 */

/** Les 3 questions (bonne = index de la bonne réponse). */
const JEU_QUESTIONS = [
    [
        'q_fr' => 'Comment dit-on « La Manche » en anglais ?',
        'q_en' => 'How do you say “La Manche” in English?',
        'r_fr' => ['English Channel', 'Blue Sea', 'North River'],
        'r_en' => ['English Channel', 'Blue Sea', 'North River'],
        'bonne' => 0,
    ],
    [
        'q_fr' => 'Combien de temps dure la traversée LeShuttle sous la Manche ?',
        'q_en' => 'How long does the LeShuttle crossing under the Channel take?',
        'r_fr' => ['35 min', '2 h', '5 min'],
        'r_en' => ['35 min', '2 h', '5 min'],
        'bonne' => 0,
    ],
    [
        'q_fr' => 'Quelles deux villes le tunnel sous la Manche relie-t-il ?',
        'q_en' => 'Which two cities does the Channel Tunnel link?',
        'r_fr' => ['Calais ↔ Folkestone', 'Paris ↔ Londres', 'Brest ↔ Douvres'],
        'r_en' => ['Calais ↔ Folkestone', 'Paris ↔ London', 'Brest ↔ Dover'],
        'bonne' => 0,
    ],
];

/**
 * Applique les paramètres GET du défi à la session (appelé par index.php
 * à chaque requête) : ?jeu=reset recommence, ?jeu_rep=0|1|2 répond.
 */
function jeu_appliquer_get(): void
{
    if (isset($_GET['jeu']) && $_GET['jeu'] === 'reset') {
        jeu_reset();
    }
    if (isset($_GET['jeu_rep'])) {
        $rep = filter_var($_GET['jeu_rep'], FILTER_VALIDATE_INT);
        if (is_int($rep)) {
            jeu_repondre($rep);
        }
    }
}

/** État du défi en session : ['index' => 0..3, 'score' => int, 'dernier' => array|null]. */
function jeu_etat(): array
{
    if (!isset($_SESSION['jeu']) || !is_array($_SESSION['jeu'])) {
        $_SESSION['jeu'] = ['index' => 0, 'score' => 0, 'dernier' => null];
    }
    return $_SESSION['jeu'];
}

/**
 * Répond à la question courante (choix 0|1|2) : enregistre le feedback,
 * crédite le score et avance. Retourne ['termine' => bool, 'bonne' => bool, ...].
 */
function jeu_repondre(int $choix): array
{
    $jeu = jeu_etat();
    if ($jeu['index'] >= count(JEU_QUESTIONS)) {
        return ['termine' => true, 'bonne' => false, 'choix' => -1, 'q' => -1];
    }
    if ($choix < 0 || $choix > 2) {
        return ['termine' => false, 'bonne' => false, 'choix' => -1, 'q' => $jeu['index']];
    }
    $q = JEU_QUESTIONS[$jeu['index']];
    $bonne = $choix === $q['bonne'];
    $jeu['dernier'] = ['q' => $jeu['index'], 'choix' => $choix, 'bonne' => $bonne];
    if ($bonne) {
        $jeu['score']++;
    }
    $jeu['index']++;
    $_SESSION['jeu'] = $jeu;
    return ['termine' => $jeu['index'] >= count(JEU_QUESTIONS), 'bonne' => $bonne, 'choix' => $choix, 'q' => $jeu['index'] - 1];
}

/** Le défi est-il terminé (3 questions répondues) ? */
function jeu_termine(?array $jeu = null): bool
{
    $jeu = $jeu ?? jeu_etat();
    return $jeu['index'] >= count(JEU_QUESTIONS);
}

/** « Rejouer » : efface la session. */
function jeu_reset(): void
{
    unset($_SESSION['jeu']);
}
