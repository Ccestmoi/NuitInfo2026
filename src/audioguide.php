<?php

declare(strict_types=1);

/**
 * Audioguide : texte lu pour chaque salle + chemin du fichier audio.
 * Les fichiers sont pré-générés hors ligne (scripts/audioguide.php, voix
 * macOS `say`) : zéro JS et zéro API côté site, lecture via <audio>.
 * Le texte lu reprend exactement celui de la page (transcription).
 */

/** Chemin (relatif au docroot) du fichier audio d'une salle. */
function fichier_audioguide(int $annee, string $lang, string $profil): string
{
    return sprintf('assets/audio/salle-%d-%s-%s.m4a', $annee, $lang, $profil);
}

/** Texte de l'audioguide d'une salle, dans la langue et pour le public demandés. */
function texte_audioguide(array $salle, string $lang, string $profil): string
{
    $phrases = [
        'fr' => ['intro' => 'Bienvenue dans la salle %d : %s.', 'artefacts' => 'Voici ses artefacts.', 'fin' => 'Fin de la visite de cette salle.'],
        'en' => ['intro' => 'Welcome to room %d: %s.', 'artefacts' => 'Here are its artifacts.', 'fin' => 'This is the end of the room tour.'],
    ][$lang];
    // Même règle que l'affichage : phrase simple pour les enfants, description + détails pour les adultes
    $texte = $profil === 'enfant' ? 'enfant' : 'desc';

    $lignes = [
        sprintf($phrases['intro'], $salle['annee'], $salle['titre_' . $lang]),
        $salle[$texte . '_' . $lang],
        $phrases['artefacts'],
    ];
    foreach ($salle['artefacts'] as $artefact) {
        $lignes[] = $artefact['annee'] . '. ' . $artefact['titre_' . $lang] . '.';
        $lignes[] = $artefact[$texte . '_' . $lang];
        if ($profil === 'adulte') {
            $lignes[] = $artefact['detail_' . $lang];
        }
    }
    $lignes[] = $phrases['fin'];

    return implode("\n", $lignes);
}
