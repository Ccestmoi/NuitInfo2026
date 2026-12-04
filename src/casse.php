<?php

declare(strict_types=1);

/**
 * Défi Capgemini « Casse-site » — Casse-mémoire 2046, casse-briques au tour par tour.
 *
 * 100 % PHP, zéro JavaScript : l'état de la partie vit en session, chaque clic
 * est un lien GET qui fait avancer la partie puis redirige (Post/Redirect/Get).
 * À chaque tour, PHP calcule tout le trajet de la balle (rebonds, briques
 * cassées) ; le template l'anime ensuite en CSS (keyframes générées).
 *
 * Terrain : grille de CASSE_LARGEUR × CASSE_HAUTEUR cases, (0,0) en haut à
 * gauche. Chaque rangée de briques est une salle du musée. La balle se
 * déplace en diagonale d'une case par étape. Quand elle redescend jusqu'à la
 * ligne de décision, elle s'arrête : le joueur place sa raquette (au plus
 * CASSE_DEPLACEMENT_MAX colonnes) en anticipant le point de chute.
 */

const CASSE_LARGEUR = 9;
const CASSE_HAUTEUR = 13;
/** Ligne où la balle s'arrête en descendant, le temps que le joueur décide. */
const CASSE_LIGNE_DECISION = 7;
/** Première rangée de briques (la rangée 0 reste vide : la balle peut passer au-dessus). */
const CASSE_LIGNE_BRIQUES = 1;
const CASSE_DEPLACEMENT_MAX = 3;
const CASSE_VIES = 3;
const CASSE_VIES_MAX = 5;
const CASSE_POINTS_BRIQUE = 10;
const CASSE_POINTS_RESTAURATION = 50;
/** Garde-fou : nombre maximal d'étapes simulées en un tour. */
const CASSE_ETAPES_MAX = 500;
/**
 * Tours sans brique cassée avant que les souvenirs « attirent » la balle :
 * en diagonale pure, la balle peut tourner en boucle sans jamais toucher
 * les dernières briques ; le rebond suivant sur la raquette la dirige alors
 * vers la brique restante la plus proche.
 */
const CASSE_TOURS_AIMANT = 2;

/** Ligne de la balle posée sur la raquette (juste au-dessus d'elle). */
function casse_ligne_balle(): int
{
    return CASSE_HAUTEUR - 2;
}

/** Salles du musée regroupées par niveau (3 salles = 3 rangées de briques par niveau). */
function casse_niveaux(): array
{
    return array_chunk(salles(), 3);
}

/** Briques d'un niveau : clé "y:x" => ['annee' => int, 'special' => bool]. */
function casse_briques_niveau(int $niveau): array
{
    $briques = [];
    $sallesNiveau = casse_niveaux()[$niveau - 1] ?? [];
    // Une brique « restauration de souvenir » par niveau, au milieu, colonne variable
    $ligneSpeciale = CASSE_LIGNE_BRIQUES + intdiv(count($sallesNiveau), 2);
    $colonneSpeciale = ($niveau * 2 + 1) % CASSE_LARGEUR;

    foreach ($sallesNiveau as $i => $salle) {
        $y = CASSE_LIGNE_BRIQUES + $i;
        for ($x = 0; $x < CASSE_LARGEUR; $x++) {
            $briques["$y:$x"] = [
                'annee' => $salle['annee'],
                'special' => $y === $ligneSpeciale && $x === $colonneSpeciale,
            ];
        }
    }
    return $briques;
}

/** Nouvelle partie (ou niveau suivant) : balle posée au centre de la raquette. */
function casse_nouvelle_partie(int $largeurRaquette, int $niveau = 1, int $score = 0, int $vies = CASSE_VIES): array
{
    $raquette = intdiv(CASSE_LARGEUR - $largeurRaquette, 2);
    return [
        'niveau' => $niveau,
        'briques' => casse_briques_niveau($niveau),
        'largeur' => $largeurRaquette,
        'raquette' => $raquette,
        'balle' => ['x' => $raquette + intdiv($largeurRaquette, 2), 'y' => casse_ligne_balle(), 'dx' => 0, 'dy' => 0],
        'etat' => 'lancer',
        'score' => $score,
        'vies' => $vies,
        'sans_casse' => 0,
        'trajet' => [],
        'evenements' => [],
    ];
}

/** Position de raquette (bord gauche) centrée sur une colonne, bornée au terrain. */
function casse_position_centree(int $colonne, int $largeurRaquette): int
{
    $position = $colonne - intdiv($largeurRaquette, 2);
    return max(0, min(CASSE_LARGEUR - $largeurRaquette, $position));
}

/** Positions de raquette autorisées ce tour-ci (toutes avant le lancer, ± CASSE_DEPLACEMENT_MAX ensuite). */
function casse_positions_autorisees(array $jeu): array
{
    $max = CASSE_LARGEUR - $jeu['largeur'];
    if ($jeu['etat'] === 'lancer') {
        return range(0, $max);
    }
    return range(
        max(0, $jeu['raquette'] - CASSE_DEPLACEMENT_MAX),
        min($max, $jeu['raquette'] + CASSE_DEPLACEMENT_MAX)
    );
}

/**
 * Place la raquette centrée sur une colonne.
 * Avant le lancer, la balle suit la raquette ; pendant une décision, le tour est joué.
 */
function casse_placer(array $jeu, int $colonne): array
{
    $position = casse_position_centree($colonne, $jeu['largeur']);
    if (!in_array($position, casse_positions_autorisees($jeu), true)) {
        return $jeu;
    }
    $jeu['raquette'] = $position;

    if ($jeu['etat'] === 'lancer') {
        $jeu['balle']['x'] = $position + intdiv($jeu['largeur'], 2);
        $jeu['trajet'] = [];
        $jeu['evenements'] = [];
        return $jeu;
    }
    if ($jeu['etat'] === 'decision') {
        return casse_simuler($jeu);
    }
    return $jeu;
}

/** Lance la balle depuis la raquette, vers la gauche (-1) ou la droite (+1). */
function casse_lancer(array $jeu, int $dx): array
{
    if ($jeu['etat'] !== 'lancer' || !in_array($dx, [-1, 1], true)) {
        return $jeu;
    }
    $jeu['balle']['dx'] = $dx;
    $jeu['balle']['dy'] = -1;
    $jeu['etat'] = 'vol';
    return casse_simuler($jeu);
}

/**
 * Fait voler la balle jusqu'au prochain arrêt : ligne de décision en descendant,
 * balle perdue, ou niveau terminé. Remplit 'trajet' (cases parcourues, pour
 * l'animation) et 'evenements' (briques cassées avec leur étape, vie perdue…).
 */
function casse_simuler(array $jeu): array
{
    $b = $jeu['balle'];
    $trajet = [[$b['x'], $b['y']]];
    $evenements = [];
    $jeu['etat'] = 'vol';

    for ($etape = 1; $etape <= CASSE_ETAPES_MAX; $etape++) {
        // Raquette : la balle juste au-dessus et qui descend rebondit si la raquette est dessous
        if ($b['y'] === casse_ligne_balle() && $b['dy'] === 1) {
            $gauche = $jeu['raquette'];
            $droite = $jeu['raquette'] + $jeu['largeur'] - 1;
            if ($b['x'] < $gauche || $b['x'] > $droite) {
                // Balle perdue : elle file sous la raquette
                $trajet[] = [$b['x'] + $b['dx'], CASSE_HAUTEUR];
                $evenements[] = ['type' => 'perdue', 'etape' => $etape];
                $jeu['balle'] = $b;
                return casse_perdre_vie($jeu, $trajet, $evenements);
            }
            $b['dy'] = -1;
            // Bords de la raquette : on renvoie la balle du côté touché
            if ($b['x'] === $gauche) {
                $b['dx'] = -1;
            } elseif ($b['x'] === $droite) {
                $b['dx'] = 1;
            }
            // Anti-boucle : les souvenirs restants attirent la balle
            if ($jeu['sans_casse'] >= CASSE_TOURS_AIMANT) {
                $evenements[] = ['type' => 'aimant', 'etape' => $etape];
                $jeu['sans_casse'] = 0;
                $b = casse_rebond_aimante($jeu, $b);
                if ($b['y'] !== casse_ligne_balle()) {
                    // Rebond décalé d'une case vers le haut : la balle change de « couloir » diagonal
                    $trajet[] = [$b['x'], $b['y']];
                    continue;
                }
            }
        }

        // Murs et plafond
        if ($b['x'] + $b['dx'] < 0 || $b['x'] + $b['dx'] >= CASSE_LARGEUR) {
            $b['dx'] = -$b['dx'];
        }
        if ($b['y'] + $b['dy'] < 0) {
            $b['dy'] = -$b['dy'];
        }

        // Briques : côté, dessus/dessous, puis coin en diagonale
        $nx = $b['x'] + $b['dx'];
        $ny = $b['y'] + $b['dy'];
        $touche = false;
        if (isset($jeu['briques']["{$b['y']}:$nx"])) {
            $evenements[] = casse_briser($jeu, $nx, $b['y'], $etape);
            $b['dx'] = -$b['dx'];
            $touche = true;
        }
        if (isset($jeu['briques']["$ny:{$b['x']}"])) {
            $evenements[] = casse_briser($jeu, $b['x'], $ny, $etape);
            $b['dy'] = -$b['dy'];
            $touche = true;
        }
        if (!$touche && isset($jeu['briques']["$ny:$nx"])) {
            $evenements[] = casse_briser($jeu, $nx, $ny, $etape);
            $b['dx'] = -$b['dx'];
            $b['dy'] = -$b['dy'];
            $touche = true;
        }

        // Après un choc, la balle repart de sa case ; sinon elle avance
        if (!$touche) {
            $b['x'] = $nx;
            $b['y'] = $ny;
        }
        $trajet[] = [$b['x'], $b['y']];

        if ($jeu['briques'] === []) {
            $evenements[] = ['type' => 'niveau', 'etape' => $etape];
            $jeu['balle'] = $b;
            $jeu['etat'] = $jeu['niveau'] >= count(casse_niveaux()) ? 'gagne' : 'niveau_fini';
            return casse_fin_tour($jeu, $trajet, $evenements);
        }
        if ($b['y'] === CASSE_LIGNE_DECISION && $b['dy'] === 1) {
            $jeu['balle'] = $b;
            $jeu['etat'] = 'decision';
            return casse_fin_tour($jeu, $trajet, $evenements);
        }
    }

    // Garde-fou (ne devrait jamais arriver) : on rend la main au joueur
    $jeu['balle'] = $b;
    $jeu['etat'] = 'decision';
    return casse_fin_tour($jeu, $trajet, $evenements);
}

/** Retire une brique, compte les points et la vie bonus ; renvoie l'événement. */
function casse_briser(array &$jeu, int $x, int $y, int $etape): array
{
    $brique = $jeu['briques']["$y:$x"];
    unset($jeu['briques']["$y:$x"]);

    if ($brique['special']) {
        $jeu['score'] += CASSE_POINTS_RESTAURATION;
        $jeu['vies'] = min(CASSE_VIES_MAX, $jeu['vies'] + 1);
    } else {
        $jeu['score'] += CASSE_POINTS_BRIQUE;
    }
    return ['type' => $brique['special'] ? 'restauree' : 'cassee', 'etape' => $etape, 'x' => $x, 'y' => $y, 'annee' => $brique['annee']];
}

/** Balle perdue : une vie en moins, balle reposée sur la raquette (ou fin de partie). */
function casse_perdre_vie(array $jeu, array $trajet, array $evenements): array
{
    $jeu['vies']--;
    if ($jeu['vies'] <= 0) {
        $jeu['etat'] = 'perdu';
        return casse_fin_tour($jeu, $trajet, $evenements);
    }
    $jeu['etat'] = 'lancer';
    $jeu['balle'] = ['x' => $jeu['raquette'] + intdiv($jeu['largeur'], 2), 'y' => casse_ligne_balle(), 'dx' => 0, 'dy' => 0];
    return casse_fin_tour($jeu, $trajet, $evenements);
}

/**
 * Rebond « aimanté » sur la raquette : on essaie les 4 rebonds possibles
 * (gauche/droite, avec ou sans décalage d'une case vers le haut) et on garde
 * celui qui casse une brique le plus tôt. En diagonale pure, la balle ne
 * visite qu'une case sur deux ; le décalage vertical lui fait changer de
 * couloir. Si aucun essai ne casse de brique, la balle part vers la plus proche.
 */
function casse_rebond_aimante(array $jeu, array $balle): array
{
    $meilleure = null;
    $meilleureEtape = PHP_INT_MAX;
    foreach ([0, 1] as $decalage) {
        foreach ([$balle['dx'], -$balle['dx']] as $dx) {
            $essai = ['x' => $balle['x'], 'y' => $balle['y'] - $decalage, 'dx' => $dx, 'dy' => -1];
            $simulation = casse_simuler(['balle' => $essai, 'sans_casse' => 0, 'etat' => 'vol'] + $jeu);
            foreach ($simulation['evenements'] as $evt) {
                if (in_array($evt['type'], ['cassee', 'restauree'], true) && $evt['etape'] < $meilleureEtape) {
                    $meilleure = $essai;
                    $meilleureEtape = $evt['etape'];
                }
            }
        }
    }
    if ($meilleure !== null) {
        return $meilleure;
    }
    $cible = casse_colonne_plus_proche($jeu['briques'], $balle['x']);
    return ['dx' => $cible < $balle['x'] ? -1 : 1, 'dy' => -1] + $balle;
}

/** Colonne de la brique restante la plus proche de la colonne $x (la plus à gauche en cas d'égalité). */
function casse_colonne_plus_proche(array $briques, int $x): int
{
    $meilleure = $x;
    $distance = PHP_INT_MAX;
    foreach (array_keys($briques) as $cle) {
        $colonne = (int) explode(':', (string) $cle)[1];
        $ecart = abs($colonne - $x);
        if ($ecart < $distance || ($ecart === $distance && $colonne < $meilleure)) {
            $meilleure = $colonne;
            $distance = $ecart;
        }
    }
    return $meilleure;
}

/** Enregistre le trajet et les événements du tour, et compte les tours sans brique cassée. */
function casse_fin_tour(array $jeu, array $trajet, array $evenements): array
{
    $casse = array_filter($evenements, static fn (array $e): bool => in_array($e['type'], ['cassee', 'restauree'], true));
    $jeu['sans_casse'] = $casse === [] ? $jeu['sans_casse'] + 1 : 0;
    $jeu['trajet'] = $trajet;
    $jeu['evenements'] = $evenements;
    return $jeu;
}

/** Passe au niveau suivant en gardant score et vies. */
function casse_niveau_suivant(array $jeu): array
{
    if ($jeu['etat'] !== 'niveau_fini') {
        return $jeu;
    }
    return casse_nouvelle_partie($jeu['largeur'], $jeu['niveau'] + 1, $jeu['score'], $jeu['vies']);
}

/**
 * Colonne où la balle arrivera au-dessus de la raquette (aide du mode enfant).
 * Sous la ligne de décision il n'y a plus de briques : seuls les murs comptent.
 */
function casse_point_chute(array $jeu): int
{
    $x = $jeu['balle']['x'];
    $dx = $jeu['balle']['dx'];
    for ($y = $jeu['balle']['y']; $y < casse_ligne_balle(); $y++) {
        if ($x + $dx < 0 || $x + $dx >= CASSE_LARGEUR) {
            $dx = -$dx;
        }
        $x += $dx;
    }
    return $x;
}

/**
 * Vrai si une partie lue en session a bien la forme attendue. Une partie
 * commencée avec une ancienne version du code (ou corrompue) est remplacée
 * par une nouvelle plutôt que de casser la page à chaque visite.
 */
function casse_partie_valide(mixed $jeu): bool
{
    if (!is_array($jeu)) {
        return false;
    }
    $modele = casse_nouvelle_partie(3);
    return array_diff_key($modele, $jeu) === []
        && is_array($jeu['briques'])
        && is_array($jeu['balle'])
        && array_diff_key($modele['balle'], $jeu['balle']) === []
        && in_array($jeu['etat'], ['lancer', 'decision', 'niveau_fini', 'gagne', 'perdu'], true);
}

/** Partie lue en session si elle est valide, sinon une nouvelle partie. */
function casse_partie_session(mixed $jeu, int $largeurRaquette): array
{
    return casse_partie_valide($jeu) ? $jeu : casse_nouvelle_partie($largeurRaquette);
}

/**
 * Messages du tour (FR/EN) à partir des événements, sans doublons.
 * Un type d'événement inconnu est ignoré : un message manquant ne doit
 * jamais casser la page.
 */
function casse_messages(array $evenements): array
{
    $messages = [];
    foreach ($evenements as $evt) {
        $messages[] = match ($evt['type'] ?? null) {
            'cassee' => '💥 ' . t('casse_efface') . ' ' . champ(salle($evt['annee']), 'titre') . ' (' . $evt['annee'] . ')',
            'restauree' => '💎 ' . t('casse_restaure'),
            'perdue' => '💨 ' . t('casse_perdue'),
            'niveau' => '🏁 ' . t('casse_niveau_fini'),
            'aimant' => '🧲 ' . t('casse_aimant'),
            default => null,
        };
    }
    return array_values(array_unique(array_filter($messages)));
}

/**
 * Applique une action du joueur (paramètres GET) à la partie en session.
 * Actions : placer&col=N, lancer&dir=-1|1, suivant, recommencer.
 */
function casse_action(array $jeu, array $params, int $largeurRaquette): array
{
    return match ($params['action'] ?? '') {
        'placer' => casse_placer($jeu, (int) ($params['col'] ?? -1)),
        'lancer' => casse_lancer($jeu, (int) ($params['dir'] ?? 0)),
        'suivant' => casse_niveau_suivant($jeu),
        'recommencer' => casse_nouvelle_partie($largeurRaquette),
        default => $jeu,
    };
}
