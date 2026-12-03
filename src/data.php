<?php

declare(strict_types=1);

/**
 * Données du musée (statiques pour l’instant, FR/EN).
 * Une base de données pourra être branchée plus tard via PDO.
 */

function salles(): array
{
    return [
        [
            'annee' => 2007,
            'titre_fr' => 'Le smartphone dans la poche',
            'titre_en' => 'The smartphone in your pocket',
            'desc_fr' => 'L’iPhone et ses successeurs mettent internet, la photo et la musique dans toutes les poches.',
            'desc_en' => 'The iPhone and its successors put the internet, photos and music in every pocket.',
        ],
        [
            'annee' => 2010,
            'titre_fr' => 'Les réseaux sociaux relient le monde',
            'titre_en' => 'Social networks connect the world',
            'desc_fr' => 'Des milliards de personnes partagent, débattent et se mobilisent en quelques clics.',
            'desc_en' => 'Billions of people share, debate and mobilize in a few clicks.',
        ],
        [
            'annee' => 2016,
            'titre_fr' => 'L’intelligence artificielle bat le champion de Go',
            'titre_en' => 'AI beats the Go champion',
            'desc_fr' => 'AlphaGo bat Lee Sedol : l’IA dépasse l’intuition humaine sur un jeu millénaire.',
            'desc_en' => 'AlphaGo defeats Lee Sedol: AI surpasses human intuition at a millennia-old game.',
        ],
        [
            'annee' => 2020,
            'titre_fr' => 'La science en temps de crise',
            'titre_en' => 'Science in times of crisis',
            'desc_fr' => 'Des vaccins mis au point en moins d’un an, grâce à la coopération scientifique mondiale.',
            'desc_en' => 'Vaccines developed in under a year, thanks to global scientific cooperation.',
        ],
        [
            'annee' => 2030,
            'titre_fr' => 'Les énergies renouvelables dépassent les fossiles',
            'titre_en' => 'Renewables overtake fossil fuels',
            'desc_fr' => 'Solaire et éolien deviennent les premières sources d’électricité de la planète.',
            'desc_en' => 'Solar and wind become the planet’s leading sources of electricity.',
        ],
        [
            'annee' => 2046,
            'titre_fr' => 'L’effacement mémoriel',
            'titre_en' => 'The memory wipe',
            'desc_fr' => 'Dernier artefact, encore flou : et si les souvenirs de 2046 commençaient à s’effacer ?',
            'desc_en' => 'Last artifact, still blurry: what if the memories of 2046 started fading away?',
        ],
    ];
}

/**
 * Retourne une salle par son index (0-based), ou null si hors limites.
 */
function salle(int $index): ?array
{
    $salles = salles();
    return $salles[$index] ?? null;
}
