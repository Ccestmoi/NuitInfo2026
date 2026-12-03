<?php

declare(strict_types=1);

/**
 * Données du musée (statiques pour l’instant, FR/EN).
 * Une base de données pourra être branchée plus tard via PDO.
 * Chaque salle est identifiée par son année (unique) : ?page=salle&id=2016.
 *
 * Champs par public (mode enfant / adulte) :
 * - icone      : emoji affiché en grand en mode enfant
 * - enfant_*   : phrase courte et simple pour les enfants
 * - desc_*     : description de base (les deux modes)
 * - detail_*   : précisions supplémentaires pour les adultes (artefacts)
 */

function salles(): array
{
    return [
        [
            'annee' => 2007,
            'icone' => '📱',
            'titre_fr' => 'Le smartphone dans la poche',
            'titre_en' => 'The smartphone in your pocket',
            'desc_fr' => 'L’iPhone et ses successeurs mettent internet, la photo et la musique dans toutes les poches.',
            'desc_en' => 'The iPhone and its successors put the internet, photos and music in every pocket.',
            'enfant_fr' => 'Le téléphone devient un petit ordinateur qu’on touche avec le doigt !',
            'enfant_en' => 'The phone becomes a tiny computer you touch with your finger!',
            'artefacts' => [
                [
                    'annee' => 2007,
                    'icone' => '👆',
                    'titre_fr' => 'Le premier iPhone',
                    'titre_en' => 'The first iPhone',
                    'desc_fr' => 'Un écran tactile, pas de clavier : le téléphone devient un ordinateur de poche.',
                    'desc_en' => 'A touchscreen, no keyboard: the phone becomes a pocket computer.',
                    'enfant_fr' => 'Plus de boutons : on glisse le doigt sur l’écran pour tout faire.',
                    'enfant_en' => 'No more buttons: you slide your finger on the screen to do everything.',
                    'detail_fr' => 'Présenté en janvier 2007, il réunit un téléphone, un baladeur et un navigateur internet. Son écran multitouch inspire presque tous les téléphones qui suivront.',
                    'detail_en' => 'Unveiled in January 2007, it combines a phone, a music player and a web browser. Its multitouch screen inspired almost every phone that followed.',
                ],
                [
                    'annee' => 2008,
                    'icone' => '🧩',
                    'titre_fr' => 'Les magasins d’applications',
                    'titre_en' => 'App stores',
                    'desc_fr' => 'N’importe quel développeur peut publier une application et toucher le monde entier.',
                    'desc_en' => 'Any developer can publish an app and reach the whole world.',
                    'enfant_fr' => 'Des milliers de jeux et d’outils à installer en un clic.',
                    'enfant_en' => 'Thousands of games and tools to install in one tap.',
                    'detail_fr' => 'L’App Store ouvre en juillet 2008 avec environ 500 applications. Un développeur seul peut désormais distribuer son logiciel sur des millions de téléphones.',
                    'detail_en' => 'The App Store opened in July 2008 with around 500 apps. A single developer could now ship software to millions of phones.',
                ],
            ],
        ],
        [
            'annee' => 2010,
            'icone' => '🌐',
            'titre_fr' => 'Les réseaux sociaux relient le monde',
            'titre_en' => 'Social networks connect the world',
            'desc_fr' => 'Des milliards de personnes partagent, débattent et se mobilisent en quelques clics.',
            'desc_en' => 'Billions of people share, debate and mobilize in a few clicks.',
            'enfant_fr' => 'On peut parler avec ses amis partout dans le monde.',
            'enfant_en' => 'You can talk with friends all around the world.',
            'artefacts' => [
                [
                    'annee' => 2009,
                    'icone' => '💬',
                    'titre_fr' => 'La messagerie gratuite',
                    'titre_en' => 'Free messaging',
                    'desc_fr' => 'Écrire à sa famille à l’autre bout du monde ne coûte plus rien.',
                    'desc_en' => 'Texting your family on the other side of the world costs nothing anymore.',
                    'enfant_fr' => 'Envoyer un message à mamie, même très loin, c’est gratuit !',
                    'enfant_en' => 'Sending a message to grandma, even far away, is free!',
                    'detail_fr' => 'Des applications comme WhatsApp (2009) passent par internet au lieu du réseau SMS, et rapprochent les familles séparées par les frontières.',
                    'detail_en' => 'Apps like WhatsApp (2009) use the internet instead of the SMS network, bringing families separated by borders closer.',
                ],
                [
                    'annee' => 2010,
                    'icone' => '📸',
                    'titre_fr' => 'La photo partagée',
                    'titre_en' => 'The shared photo',
                    'desc_fr' => 'Chaque moment de vie peut être photographié et partagé instantanément.',
                    'desc_en' => 'Every moment of life can be photographed and shared instantly.',
                    'enfant_fr' => 'Clic ! La photo est envoyée à tout le monde tout de suite.',
                    'enfant_en' => 'Click! The photo is sent to everyone right away.',
                    'detail_fr' => 'Instagram, lancé en octobre 2010, dépasse le million d’utilisateurs en deux mois. La photo devient un langage du quotidien.',
                    'detail_en' => 'Instagram, launched in October 2010, passed one million users in two months. Photos became an everyday language.',
                ],
            ],
        ],
        [
            'annee' => 2016,
            'icone' => '🤖',
            'titre_fr' => 'L’intelligence artificielle bat le champion de Go',
            'titre_en' => 'AI beats the Go champion',
            'desc_fr' => 'AlphaGo bat Lee Sedol : l’IA dépasse l’intuition humaine sur un jeu millénaire.',
            'desc_en' => 'AlphaGo defeats Lee Sedol: AI surpasses human intuition at a millennia-old game.',
            'enfant_fr' => 'Un ordinateur apprend à jouer et gagne contre le meilleur joueur !',
            'enfant_en' => 'A computer learns to play and beats the best player!',
            'artefacts' => [
                [
                    'annee' => 2016,
                    'icone' => '⚫',
                    'titre_fr' => 'Le coup 37',
                    'titre_en' => 'Move 37',
                    'desc_fr' => 'Un coup qu’aucun humain n’aurait joué, devenu le symbole de la créativité des machines.',
                    'desc_en' => 'A move no human would have played, now a symbol of machine creativity.',
                    'enfant_fr' => 'L’ordinateur invente un coup surprise que personne n’avait jamais imaginé.',
                    'enfant_en' => 'The computer invents a surprise move nobody had ever imagined.',
                    'detail_fr' => 'Joué lors de la 2e partie du match de Séoul en mars 2016, que AlphaGo remporte 4 à 1. Les experts l’ont d’abord cru erroné avant d’en comprendre la profondeur.',
                    'detail_en' => 'Played in game 2 of the Seoul match in March 2016, which AlphaGo won 4–1. Experts first thought it was a mistake before grasping its depth.',
                ],
                [
                    'annee' => 2020,
                    'icone' => '🧬',
                    'titre_fr' => 'Le repliement des protéines',
                    'titre_en' => 'Protein folding',
                    'desc_fr' => 'L’IA prédit la forme des protéines et accélère la recherche en biologie.',
                    'desc_en' => 'AI predicts the shape of proteins and speeds up biology research.',
                    'enfant_fr' => 'L’ordinateur devine la forme des minuscules briques de notre corps.',
                    'enfant_en' => 'The computer guesses the shape of the tiny building blocks of our body.',
                    'detail_fr' => 'AlphaFold résout en 2020 un problème vieux de 50 ans. Ses créateurs reçoivent le prix Nobel de chimie 2024.',
                    'detail_en' => 'AlphaFold solved a 50-year-old problem in 2020. Its creators received the 2024 Nobel Prize in Chemistry.',
                ],
            ],
        ],
        [
            'annee' => 2020,
            'icone' => '🔬',
            'titre_fr' => 'La science en temps de crise',
            'titre_en' => 'Science in times of crisis',
            'desc_fr' => 'Des vaccins mis au point en moins d’un an, grâce à la coopération scientifique mondiale.',
            'desc_en' => 'Vaccines developed in under a year, thanks to global scientific cooperation.',
            'enfant_fr' => 'Les savants du monde entier travaillent ensemble pour nous protéger.',
            'enfant_en' => 'Scientists from all over the world work together to protect us.',
            'artefacts' => [
                [
                    'annee' => 2020,
                    'icone' => '💉',
                    'titre_fr' => 'Les vaccins à ARN messager',
                    'titre_en' => 'mRNA vaccines',
                    'desc_fr' => 'Une technologie étudiée pendant des décennies, prête au moment où le monde en a besoin.',
                    'desc_en' => 'A technology studied for decades, ready when the world needed it.',
                    'enfant_fr' => 'Un nouveau vaccin qui apprend au corps à se défendre.',
                    'enfant_en' => 'A new vaccine that teaches the body how to defend itself.',
                    'detail_fr' => 'Fruit des travaux de Katalin Karikó et Drew Weissman, récompensés par le prix Nobel de médecine 2023. Les premiers vaccins sont autorisés fin 2020.',
                    'detail_en' => 'Built on the work of Katalin Karikó and Drew Weissman, awarded the 2023 Nobel Prize in Medicine. The first vaccines were authorised at the end of 2020.',
                ],
                [
                    'annee' => 2020,
                    'icone' => '📖',
                    'titre_fr' => 'Le génome partagé',
                    'titre_en' => 'The shared genome',
                    'desc_fr' => 'La séquence du virus est publiée en libre accès en quelques jours.',
                    'desc_en' => 'The virus sequence is published in open access within days.',
                    'enfant_fr' => 'La « carte d’identité » du virus est donnée à tous les savants.',
                    'enfant_en' => 'The virus’s “ID card” is shared with every scientist.',
                    'detail_fr' => 'Publiée en janvier 2020, la séquence permet aux laboratoires du monde entier de lancer tests et vaccins sans attendre.',
                    'detail_en' => 'Published in January 2020, the sequence let labs worldwide start on tests and vaccines right away.',
                ],
            ],
        ],
        [
            'annee' => 2030,
            'icone' => '☀️',
            'titre_fr' => 'Les énergies renouvelables dépassent les fossiles',
            'titre_en' => 'Renewables overtake fossil fuels',
            'desc_fr' => 'Solaire et éolien deviennent les premières sources d’électricité de la planète.',
            'desc_en' => 'Solar and wind become the planet’s leading sources of electricity.',
            'enfant_fr' => 'Le soleil et le vent fabriquent la plus grande partie de notre électricité.',
            'enfant_en' => 'The sun and the wind make most of our electricity.',
            'artefacts' => [
                [
                    'annee' => 2030,
                    'icone' => '🏠',
                    'titre_fr' => 'Le panneau solaire à bas prix',
                    'titre_en' => 'The low-cost solar panel',
                    'desc_fr' => 'Produire son électricité sur son toit devient moins cher que de l’acheter.',
                    'desc_en' => 'Producing electricity on your roof becomes cheaper than buying it.',
                    'enfant_fr' => 'Chaque maison a son toit qui attrape le soleil.',
                    'enfant_en' => 'Every house has a roof that catches the sun.',
                    'detail_fr' => 'Souvenir du futur : la baisse continue du prix des panneaux rend l’autoconsommation rentable presque partout, même dans les régions peu ensoleillées.',
                    'detail_en' => 'Memory from the future: the steady fall in panel prices makes self-consumption profitable almost everywhere, even in less sunny regions.',
                ],
                [
                    'annee' => 2032,
                    'icone' => '🔋',
                    'titre_fr' => 'La batterie de quartier',
                    'titre_en' => 'The neighbourhood battery',
                    'desc_fr' => 'Les quartiers stockent le soleil de midi pour éclairer leurs soirées.',
                    'desc_en' => 'Neighbourhoods store the midday sun to light up their evenings.',
                    'enfant_fr' => 'Une grosse pile garde le soleil du midi pour allumer les lumières le soir.',
                    'enfant_en' => 'A big battery keeps the midday sun to turn on the lights at night.',
                    'detail_fr' => 'Souvenir du futur : des batteries partagées entre voisins lissent la production solaire et réduisent la dépendance au réseau aux heures de pointe.',
                    'detail_en' => 'Memory from the future: batteries shared between neighbours smooth out solar output and reduce reliance on the grid at peak times.',
                ],
            ],
        ],
        [
            'annee' => 2046,
            'icone' => '🌫️',
            'titre_fr' => 'L’effacement mémoriel',
            'titre_en' => 'The memory wipe',
            'desc_fr' => 'Dernier artefact, encore flou : et si les souvenirs de 2046 commençaient à s’effacer ?',
            'desc_en' => 'Last artifact, still blurry: what if the memories of 2046 started fading away?',
            'enfant_fr' => 'Oh non ! Les souvenirs du futur deviennent tout flous…',
            'enfant_en' => 'Oh no! The memories from the future are getting all blurry…',
            'artefacts' => [
                [
                    'annee' => 2046,
                    'icone' => '🧠',
                    'titre_fr' => 'Le souvenir fissuré',
                    'titre_en' => 'The cracked memory',
                    'desc_fr' => 'Un fragment de mémoire dont il ne reste que des morceaux… à protéger avant qu’il ne disparaisse.',
                    'desc_en' => 'A fragment of memory with only pieces left… to protect before it disappears.',
                    'enfant_fr' => 'Un souvenir cassé en morceaux. Aide-nous à le garder !',
                    'enfant_en' => 'A memory broken into pieces. Help us keep it!',
                    'detail_fr' => 'Souvenir du futur : c’est ce qu’il reste de notre voyage en 2046. Plus le temps passe, plus il s’efface — d’où l’urgence de construire ce musée.',
                    'detail_en' => 'Memory from the future: this is what remains of our trip to 2046. The more time passes, the more it fades — hence the urgency of building this museum.',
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
