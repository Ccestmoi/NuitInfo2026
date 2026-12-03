<?php

declare(strict_types=1);

/**
 * Quiz bilingue FR/EN de la « pause en famille » (défi Eurotunnel).
 * 100 % en session, zéro JavaScript :
 *   - POST reponse  -> enregistre la réponse et affiche le feedback
 *     (bonne/mauvaise, bonne réponse révélée, micro-anecdote) ;
 *   - GET ?quiz=suite -> passe à la question suivante (ou aux résultats) ;
 *   - GET ?quiz=reset -> recommence.
 * Un double POST sur la même question est ignoré (pas de score infini).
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
            'fait_fr' => 'En 2007, l’iPhone met internet, la musique et la photo dans toutes les poches : c’est le début de l’informatique vraiment personnelle.',
            'fait_en' => 'In 2007, the iPhone put the internet, music and photos in every pocket: the start of truly personal computing.',
        ],
        [
            'q_fr' => 'Combien de temps dure la traversée Eurotunnel sous la Manche ?',
            'q_en' => 'How long does the Eurotunnel crossing under the Channel take?',
            'r_fr' => ['15 min', '25 min', '35 min', '60 min'],
            'r_en' => ['15 min', '25 min', '35 min', '60 min'],
            'bonne' => 2,
            'fait_fr' => 'Environ 35 minutes : inauguré en 1994, le tunnel relie Coquelles à Folkestone sur 50 km, dont 38 km sous la mer.',
            'fait_en' => 'About 35 minutes: opened in 1994, the tunnel links Coquelles to Folkestone over 50 km, 38 of them under the sea.',
        ],
        [
            'q_fr' => 'Quel bras de mer sépare la France de l’Angleterre ?',
            'q_en' => 'Which stretch of water separates France from England?',
            'r_fr' => ['La Seine', 'La Manche', 'Le Rhin', 'Le Danube'],
            'r_en' => ['The Seine', 'The Channel', 'The Rhine', 'The Danube'],
            'bonne' => 1,
            'fait_fr' => 'La Manche ne fait que 34 km de large au pas de Calais, son point le plus étroit : la plus courte traversée entre les deux pays.',
            'fait_en' => 'The Channel is only 34 km wide at the Strait of Dover, its narrowest point: the shortest crossing between the two countries.',
        ],
        [
            'q_fr' => 'Quelle entreprise exploite l’Eurotunnel ?',
            'q_en' => 'Which company operates the Eurotunnel?',
            'r_fr' => ['SNCF', 'Getlink', 'Eurostar', 'RATP'],
            'r_en' => ['SNCF', 'Getlink', 'Eurostar', 'RATP'],
            'bonne' => 1,
            'fait_fr' => 'Getlink (ex-Eurotunnel) exploite le tunnel depuis 1986 ; Eurostar n’est que l’un de ses clients ferroviaires.',
            'fait_en' => 'Getlink (formerly Eurotunnel) has operated the tunnel since 1986; Eurostar is only one of its rail customers.',
        ],
    ];
}

/**
 * État du quiz : index de la question courante, réponses enregistrées,
 * score (recalculé depuis les réponses), feedback en attente, terminé.
 */
function quiz_etat(): array
{
    $reponses = $_SESSION['quiz']['reponses'] ?? [];
    return [
        'index' => (int) ($_SESSION['quiz']['index'] ?? 0),
        'score' => count(array_filter($reponses, static fn ($r) => $r['bonne'])),
        'reponses' => $reponses,
        'en_attente' => (bool) ($_SESSION['quiz']['en_attente'] ?? false),
        'dernier' => $_SESSION['quiz']['dernier'] ?? null,
        'termine' => (bool) ($_SESSION['quiz']['termine'] ?? false),
    ];
}

/** Réinitialise le quiz. */
function quiz_reset(): void
{
    unset($_SESSION['quiz']);
}

/**
 * Enregistre la réponse à la question courante et passe en mode feedback.
 * Ignorée si le quiz est terminé ou si un feedback est déjà en attente
 * (double clic / rafraîchissement du POST : aucun point compté deux fois).
 */
function quiz_repondre(int $reponse): ?array
{
    $etat = quiz_etat();
    if ($etat['termine'] || $etat['en_attente']) {
        return $etat['dernier'];
    }
    $questions = quiz_questions();
    $index = min($etat['index'], count($questions) - 1);
    $bonne = $reponse === $questions[$index]['bonne'];
    $_SESSION['quiz']['reponses'][$index] = ['choix' => $reponse, 'bonne' => $bonne];
    $_SESSION['quiz']['score'] = count(array_filter($_SESSION['quiz']['reponses'], static fn ($r) => $r['bonne']));
    $_SESSION['quiz']['dernier'] = ['q' => $index, 'choix' => $reponse, 'bonne' => $bonne];
    $_SESSION['quiz']['en_attente'] = true;
    return $_SESSION['quiz']['dernier'];
}

/**
 * Valide le feedback courant : passe à la question suivante,
 * ou termine le quiz si c’était la dernière question.
 */
function quiz_suite(): void
{
    $etat = quiz_etat();
    if (!$etat['en_attente'] || $etat['dernier'] === null) {
        return;
    }
    if ($etat['dernier']['q'] >= count(quiz_questions()) - 1) {
        $_SESSION['quiz']['termine'] = true;
    } else {
        $_SESSION['quiz']['index'] = $etat['dernier']['q'] + 1;
    }
    $_SESSION['quiz']['en_attente'] = false;
    $_SESSION['quiz']['dernier'] = null;
}

/**
 * Rang « musée » selon le score : 1 = sans faute, 2 ≥ 75 %, 3 ≥ 50 %, 4 sinon.
 */
function quiz_rang(int $score, int $total): int
{
    if ($total <= 0 || $score <= 0) {
        return 4;
    }
    if ($score >= $total) {
        return 1;
    }
    if ($score >= (int) ceil($total * 0.75)) {
        return 2;
    }
    if ($score >= (int) ceil($total * 0.5)) {
        return 3;
    }
    return 4;
}
