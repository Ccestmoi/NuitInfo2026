<?php

declare(strict_types=1);

/**
 * Quiz bilingue FR/EN de la « pause en famille » (défi Eurotunnel).
 * 100 % en session : chaque réponse est un POST vers index.php?page=quiz.
 */

/** Questions du quiz : bonne = index de la bonne réponse (0-based). */
function quiz_questions(): array
{
    return [
        [
            'q_fr' => 'En quelle année le premier iPhone est-il sorti ?',
            'q_en' => 'In which year was the first iPhone released?',
            'r_fr' => ['2005', '2007', '2010', '2012'],
            'r_en' => ['2005', '2007', '2010', '2012'],
            'bonne' => 1,
        ],
        [
            'q_fr' => 'Combien de temps dure la traversée Eurotunnel sous la Manche ?',
            'q_en' => 'How long does the Eurotunnel crossing under the Channel take?',
            'r_fr' => ['15 min', '25 min', '35 min', '60 min'],
            'r_en' => ['15 min', '25 min', '35 min', '60 min'],
            'bonne' => 2,
        ],
        [
            'q_fr' => 'Quel bras de mer sépare la France de l’Angleterre ?',
            'q_en' => 'Which stretch of water separates France from England?',
            'r_fr' => ['La Seine', 'La Manche', 'Le Rhin', 'Le Danube'],
            'r_en' => ['The Seine', 'The Channel', 'The Rhine', 'The Danube'],
            'bonne' => 1,
        ],
        [
            'q_fr' => 'Quelle entreprise exploite l’Eurotunnel ?',
            'q_en' => 'Which company operates the Eurotunnel?',
            'r_fr' => ['SNCF', 'Getlink', 'Eurostar', 'RATP'],
            'r_en' => ['SNCF', 'Getlink', 'Eurostar', 'RATP'],
            'bonne' => 1,
        ],
    ];
}

/** État du quiz : ['index' => int, 'score' => int, 'dernier' => bool|null]. */
function quiz_etat(): array
{
    return [
        'index' => (int) ($_SESSION['quiz']['index'] ?? 0),
        'score' => (int) ($_SESSION['quiz']['score'] ?? 0),
        'dernier' => $_SESSION['quiz']['dernier'] ?? null,
    ];
}

/** Réinitialise le quiz. */
function quiz_reset(): void
{
    unset($_SESSION['quiz']);
}

/**
 * Enregistre la réponse à la question courante.
 * Retourne ['bonne' => bool, 'termine' => bool, 'score' => int, 'index' => int].
 */
function quiz_repondre(int $reponse): array
{
    $questions = quiz_questions();
    $etat = quiz_etat();
    $index = min($etat['index'], count($questions) - 1);
    $bonne = $reponse === $questions[$index]['bonne'];
    if ($bonne) {
        $_SESSION['quiz']['score'] = $etat['score'] + 1;
    }
    $termine = $index >= count($questions) - 1;
    if (!$termine) {
        $_SESSION['quiz']['index'] = $index + 1;
    }
    $_SESSION['quiz']['dernier'] = $bonne;
    return [
        'bonne' => $bonne,
        'termine' => $termine,
        'score' => (int) ($_SESSION['quiz']['score'] ?? 0),
        'index' => $index,
    ];
}
