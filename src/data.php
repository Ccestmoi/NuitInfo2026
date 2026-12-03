<?php

declare(strict_types=1);

/**
 * Données du musée (statiques pour l’instant, FR/EN).
 * Une base de données pourra être branchée plus tard via PDO.
 * Chaque salle est identifiée par son année (unique) : ?page=salle&id=2016.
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
            'artefacts' => [
                [
                    'annee' => 2007,
                    'titre_fr' => 'Le premier iPhone',
                    'titre_en' => 'The first iPhone',
                    'desc_fr' => 'Un écran tactile, pas de clavier : le téléphone devient un ordinateur de poche.',
                    'desc_en' => 'A touchscreen, no keyboard: the phone becomes a pocket computer.',
                ],
                [
                    'annee' => 2008,
                    'titre_fr' => 'Les magasins d’applications',
                    'titre_en' => 'App stores',
                    'desc_fr' => 'N’importe quel développeur peut publier une application et toucher le monde entier.',
                    'desc_en' => 'Any developer can publish an app and reach the whole world.',
                ],
            ],
        ],
        [
            'annee' => 2010,
            'titre_fr' => 'Les réseaux sociaux relient le monde',
            'titre_en' => 'Social networks connect the world',
            'desc_fr' => 'Des milliards de personnes partagent, débattent et se mobilisent en quelques clics.',
            'desc_en' => 'Billions of people share, debate and mobilize in a few clicks.',
            'artefacts' => [
                [
                    'annee' => 2009,
                    'titre_fr' => 'La messagerie gratuite',
                    'titre_en' => 'Free messaging',
                    'desc_fr' => 'Écrire à sa famille à l’autre bout du monde ne coûte plus rien.',
                    'desc_en' => 'Texting your family on the other side of the world costs nothing anymore.',
                ],
                [
                    'annee' => 2010,
                    'titre_fr' => 'La photo partagée',
                    'titre_en' => 'The shared photo',
                    'desc_fr' => 'Chaque moment de vie peut être photographié et partagé instantanément.',
                    'desc_en' => 'Every moment of life can be photographed and shared instantly.',
                ],
            ],
        ],
        [
            'annee' => 2016,
            'titre_fr' => 'L’intelligence artificielle bat le champion de Go',
            'titre_en' => 'AI beats the Go champion',
            'desc_fr' => 'AlphaGo bat Lee Sedol : l’IA dépasse l’intuition humaine sur un jeu millénaire.',
            'desc_en' => 'AlphaGo defeats Lee Sedol: AI surpasses human intuition at a millennia-old game.',
            'artefacts' => [
                [
                    'annee' => 2016,
                    'titre_fr' => 'Le coup 37',
                    'titre_en' => 'Move 37',
                    'desc_fr' => 'Un coup qu’aucun humain n’aurait joué, devenu le symbole de la créativité des machines.',
                    'desc_en' => 'A move no human would have played, now a symbol of machine creativity.',
                ],
                [
                    'annee' => 2020,
                    'titre_fr' => 'Le repliement des protéines',
                    'titre_en' => 'Protein folding',
                    'desc_fr' => 'L’IA prédit la forme des protéines et accélère la recherche en biologie.',
                    'desc_en' => 'AI predicts the shape of proteins and speeds up biology research.',
                ],
            ],
        ],
        [
            'annee' => 2020,
            'titre_fr' => 'La science en temps de crise',
            'titre_en' => 'Science in times of crisis',
            'desc_fr' => 'Des vaccins mis au point en moins d’un an, grâce à la coopération scientifique mondiale.',
            'desc_en' => 'Vaccines developed in under a year, thanks to global scientific cooperation.',
            'artefacts' => [
                [
                    'annee' => 2020,
                    'titre_fr' => 'Les vaccins à ARN messager',
                    'titre_en' => 'mRNA vaccines',
                    'desc_fr' => 'Une technologie étudiée pendant des décennies, prête au moment où le monde en a besoin.',
                    'desc_en' => 'A technology studied for decades, ready when the world needed it.',
                ],
                [
                    'annee' => 2020,
                    'titre_fr' => 'Le génome partagé',
                    'titre_en' => 'The shared genome',
                    'desc_fr' => 'La séquence du virus est publiée en libre accès en quelques jours.',
                    'desc_en' => 'The virus sequence is published in open access within days.',
                ],
            ],
        ],
        [
            'annee' => 2030,
            'titre_fr' => 'Les énergies renouvelables dépassent les fossiles',
            'titre_en' => 'Renewables overtake fossil fuels',
            'desc_fr' => 'Solaire et éolien deviennent les premières sources d’électricité de la planète.',
            'desc_en' => 'Solar and wind become the planet’s leading sources of electricity.',
            'artefacts' => [
                [
                    'annee' => 2030,
                    'titre_fr' => 'Le panneau solaire à bas prix',
                    'titre_en' => 'The low-cost solar panel',
                    'desc_fr' => 'Produire son électricité sur son toit devient moins cher que de l’acheter.',
                    'desc_en' => 'Producing electricity on your roof becomes cheaper than buying it.',
                ],
                [
                    'annee' => 2032,
                    'titre_fr' => 'La batterie de quartier',
                    'titre_en' => 'The neighbourhood battery',
                    'desc_fr' => 'Les quartiers stockent le soleil de midi pour éclairer leurs soirées.',
                    'desc_en' => 'Neighbourhoods store the midday sun to light up their evenings.',
                ],
            ],
        ],
        [
            'annee' => 2046,
            'titre_fr' => 'L’effacement mémoriel',
            'titre_en' => 'The memory wipe',
            'desc_fr' => 'Dernier artefact, encore flou : et si les souvenirs de 2046 commençaient à s’effacer ?',
            'desc_en' => 'Last artifact, still blurry: what if the memories of 2046 started fading away?',
            'artefacts' => [
                [
                    'annee' => 2046,
                    'titre_fr' => 'Le souvenir fissuré',
                    'titre_en' => 'The cracked memory',
                    'desc_fr' => 'Un fragment de mémoire dont il ne reste que des morceaux… à protéger avant qu’il ne disparaisse.',
                    'desc_en' => 'A fragment of memory with only pieces left… to protect before it disappears.',
                ],
            ],
        ],
    ];
}

/** Retourne la salle de l’année demandée, ou null si elle n’existe pas. */
function salle(int $annee): ?array
{
    foreach (salles() as $salle) {
        if ($salle['annee'] === $annee) {
            return $salle;
        }
    }
    return null;
}
