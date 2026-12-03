<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class CasseTest extends TestCase
{
    /** Partie de test : une seule brique (ou aucune) et la balle placée à la main. */
    private function partie(array $briques, array $balle, int $raquette = 3, int $largeur = 3): array
    {
        return ['briques' => $briques, 'balle' => $balle, 'raquette' => $raquette, 'etat' => 'vol']
            + casse_nouvelle_partie($largeur);
    }

    public function testQuatreNiveauxDeTroisSallesMaximum(): void
    {
        $niveaux = casse_niveaux();
        $this->assertCount(4, $niveaux);
        $this->assertSame([3, 3, 3, 2], array_map('count', $niveaux));
    }

    public function testNiveauUnUneRangeeParSalleAvecUneBriqueSpeciale(): void
    {
        $briques = casse_briques_niveau(1);
        $this->assertCount(3 * CASSE_LARGEUR, $briques);
        $this->assertSame(2007, $briques['1:0']['annee']);
        $this->assertSame(2016, $briques['3:8']['annee']);
        $this->assertCount(1, array_filter($briques, static fn (array $b): bool => $b['special']));
    }

    public function testNouvellePartieBalleAuCentreDeLaRaquette(): void
    {
        $jeu = casse_nouvelle_partie(3);
        $this->assertSame('lancer', $jeu['etat']);
        $this->assertSame(3, $jeu['raquette']);
        $this->assertSame(4, $jeu['balle']['x']);
        $this->assertSame(casse_ligne_balle(), $jeu['balle']['y']);
        $this->assertSame(CASSE_VIES, $jeu['vies']);

        $enfant = casse_nouvelle_partie(5);
        $this->assertSame(2, $enfant['raquette']);
        $this->assertSame(4, $enfant['balle']['x']);
    }

    public function testAvantLeLancerLaBalleSuitLaRaquette(): void
    {
        $jeu = casse_placer(casse_nouvelle_partie(3), 0);
        $this->assertSame(0, $jeu['raquette']);
        $this->assertSame(1, $jeu['balle']['x']);
        $this->assertSame('lancer', $jeu['etat']);
    }

    public function testLancerCasseUneBriqueEtSArreteALaLigneDeDecision(): void
    {
        $jeu = casse_lancer(casse_nouvelle_partie(3), 1);

        $this->assertSame('decision', $jeu['etat']);
        $this->assertSame(['x' => 2, 'y' => CASSE_LIGNE_DECISION, 'dx' => -1, 'dy' => 1], $jeu['balle']);
        $this->assertCount(26, $jeu['briques']);
        $this->assertSame(CASSE_POINTS_BRIQUE, $jeu['score']);
        $this->assertSame([[4, 11], [5, 10], [6, 9]], array_slice($jeu['trajet'], 0, 3));
        $this->assertSame(['type' => 'cassee', 'etape' => 8, 'x' => 5, 'y' => 3, 'annee' => 2016], $jeu['evenements'][0]);
    }

    public function testLancerInvalideNeChangeRien(): void
    {
        $jeu = casse_nouvelle_partie(3);
        $this->assertSame($jeu, casse_lancer($jeu, 0));
        $decision = casse_lancer($jeu, 1);
        $this->assertSame($decision, casse_lancer($decision, 1));
    }

    public function testPointDeChuteAvecRebondSurLeMur(): void
    {
        $jeu = casse_lancer(casse_nouvelle_partie(3), 1);
        // (2,7) vers la gauche : (1,8), (0,9), rebond, (1,10), (2,11)
        $this->assertSame(2, casse_point_chute($jeu));
    }

    public function testDeplacementLimiteATroisColonnesParTour(): void
    {
        $jeu = ['etat' => 'decision', 'raquette' => 0] + casse_nouvelle_partie(3);
        $this->assertSame([0, 1, 2, 3], casse_positions_autorisees($jeu));
        // Colonne 8 = raquette en 6 : trop loin, rien ne bouge
        $this->assertSame($jeu, casse_placer($jeu, 8));
    }

    public function testBalleRattrapeeRepartVersLeHaut(): void
    {
        $jeu = casse_placer(casse_lancer(casse_nouvelle_partie(3), 1), 2);
        $this->assertSame(1, $jeu['raquette']);
        $this->assertSame(CASSE_VIES, $jeu['vies']);
        $this->assertContains([2, 11], $jeu['trajet']);
        $this->assertContains([3, 10], $jeu['trajet']);
    }

    public function testBalleRateePerdUneVieEtRevientSurLaRaquette(): void
    {
        $jeu = casse_placer(casse_lancer(casse_nouvelle_partie(3), 1), 6);
        $this->assertSame(CASSE_VIES - 1, $jeu['vies']);
        $this->assertSame('lancer', $jeu['etat']);
        $this->assertSame(['x' => 6, 'y' => casse_ligne_balle(), 'dx' => 0, 'dy' => 0], $jeu['balle']);
        $this->assertSame([3, CASSE_HAUTEUR], end($jeu['trajet']));
        $this->assertSame('perdue', end($jeu['evenements'])['type']);
    }

    public function testDerniereVieRateeFinDePartie(): void
    {
        $jeu = casse_placer(['vies' => 1] + casse_lancer(casse_nouvelle_partie(3), 1), 6);
        $this->assertSame('perdu', $jeu['etat']);
        $this->assertSame(0, $jeu['vies']);
    }

    public function testBordGaucheDeLaRaquetteRenvoieAGauche(): void
    {
        $jeu = casse_simuler($this->partie(['1:0' => ['annee' => 2007, 'special' => false]], ['x' => 3, 'y' => 11, 'dx' => 1, 'dy' => 1]));
        $this->assertSame([2, 10], $jeu['trajet'][1]);
    }

    public function testBordDroitDeLaRaquetteRenvoieADroite(): void
    {
        $jeu = casse_simuler($this->partie(['1:0' => ['annee' => 2007, 'special' => false]], ['x' => 5, 'y' => 11, 'dx' => -1, 'dy' => 1]));
        $this->assertSame([6, 10], $jeu['trajet'][1]);
    }

    public function testBriqueSpecialeRendUneVieDansLaLimite(): void
    {
        $speciale = ['1:4' => ['annee' => 2007, 'special' => true], '1:0' => ['annee' => 2007, 'special' => false]];
        $jeu = casse_simuler($this->partie($speciale, ['x' => 4, 'y' => 2, 'dx' => 1, 'dy' => -1]));
        $this->assertSame(CASSE_VIES + 1, $jeu['vies']);
        $this->assertSame(CASSE_POINTS_RESTAURATION, $jeu['score']);
        $this->assertSame('restauree', $jeu['evenements'][0]['type']);

        $plein = casse_simuler(['vies' => CASSE_VIES_MAX] + $this->partie($speciale, ['x' => 4, 'y' => 2, 'dx' => 1, 'dy' => -1]));
        $this->assertSame(CASSE_VIES_MAX, $plein['vies']);
    }

    public function testDerniereBriqueTermineLeNiveauPuisNiveauSuivant(): void
    {
        $jeu = casse_simuler($this->partie(['1:4' => ['annee' => 2007, 'special' => false]], ['x' => 4, 'y' => 2, 'dx' => 1, 'dy' => -1]));
        $this->assertSame('niveau_fini', $jeu['etat']);

        $suivant = casse_niveau_suivant($jeu);
        $this->assertSame(2, $suivant['niveau']);
        $this->assertSame($jeu['score'], $suivant['score']);
        $this->assertSame('lancer', $suivant['etat']);
        $this->assertSame(2020, $suivant['briques']['1:0']['annee']);
    }

    public function testDernierNiveauTermineGagne(): void
    {
        $jeu = casse_simuler(['niveau' => 4] + $this->partie(['1:4' => ['annee' => 2044, 'special' => false]], ['x' => 4, 'y' => 2, 'dx' => 1, 'dy' => -1]));
        $this->assertSame('gagne', $jeu['etat']);
        $this->assertSame($jeu, casse_niveau_suivant($jeu));
    }

    public function testColonnePlusProche(): void
    {
        $briques = ['1:0' => [], '2:6' => [], '3:8' => []];
        $this->assertSame(6, casse_colonne_plus_proche($briques, 5));
        $this->assertSame(0, casse_colonne_plus_proche($briques, 2));
        // Égalité (0 et 6 à distance 3 de 3) : la plus à gauche
        $this->assertSame(0, casse_colonne_plus_proche($briques, 3));
    }

    public function testCompteurDeToursSansCasse(): void
    {
        $jeu = casse_placer(casse_lancer(casse_nouvelle_partie(3), 1), 2);
        $this->assertSame(0, casse_fin_tour(['sans_casse' => 5] + $jeu, [], [['type' => 'cassee']])['sans_casse']);
        $this->assertSame(6, casse_fin_tour(['sans_casse' => 5] + $jeu, [], [])['sans_casse']);
    }

    public function testAimantDirigeLaBalleVersUneBriqueAtteignable(): void
    {
        $jeu = ['sans_casse' => CASSE_TOURS_AIMANT] + $this->partie(['1:8' => ['annee' => 2007, 'special' => false]], ['x' => 4, 'y' => 11, 'dx' => -1, 'dy' => 1]);
        $resultat = casse_simuler($jeu);
        $types = array_column($resultat['evenements'], 'type');
        $this->assertContains('aimant', $types);
        $this->assertContains('cassee', $types);
        $this->assertSame('niveau_fini', $resultat['etat']);
    }

    /** Joueur automatique : quelle que soit la stratégie, une partie se termine toujours. */
    public function testUnePartieAutomatiqueSeTermineToujours(): void
    {
        foreach ([3, 5] as $largeur) {
            foreach ([-1, 0, 1] as $visee) {
                $jeu = casse_nouvelle_partie($largeur);
                for ($tour = 0; $tour < 500 && !in_array($jeu['etat'], ['gagne', 'perdu'], true); $tour++) {
                    $jeu = match ($jeu['etat']) {
                        'lancer' => casse_lancer($jeu, 1),
                        'niveau_fini' => casse_niveau_suivant($jeu),
                        default => $this->jouerVers($jeu, casse_point_chute($jeu) - $visee * intdiv($largeur, 2)),
                    };
                }
                $this->assertContains($jeu['etat'], ['gagne', 'perdu'], "largeur $largeur, visée $visee");
            }
        }
    }

    /** Place la raquette au plus près de la colonne voulue, dans la limite autorisée. */
    private function jouerVers(array $jeu, int $colonne): array
    {
        $voulue = casse_position_centree($colonne, $jeu['largeur']);
        $autorisees = casse_positions_autorisees($jeu);
        usort($autorisees, static fn (int $a, int $b): int => abs($a - $voulue) <=> abs($b - $voulue));
        return casse_placer($jeu, $autorisees[0] + intdiv($jeu['largeur'], 2));
    }

    /** Rend le vrai template de la page avec une partie donnée. */
    private function rendre(array $casse, string $profil = 'adulte'): string
    {
        ob_start();
        try {
            require dirname(__DIR__) . '/templates/casse.php';
        } finally {
            $html = (string) ob_get_clean();
        }
        return $html;
    }

    /** Régression : un événement « aimant » faisait planter la page (UnhandledMatchError). */
    public function testLaPageSAfficheAvecChaqueTypeDEvenement(): void
    {
        $evenements = [
            ['type' => 'cassee', 'etape' => 1, 'x' => 0, 'y' => 1, 'annee' => 2007],
            ['type' => 'restauree', 'etape' => 2, 'x' => 1, 'y' => 1, 'annee' => 2007],
            ['type' => 'aimant', 'etape' => 3],
            ['type' => 'perdue', 'etape' => 4],
            ['type' => 'niveau', 'etape' => 5],
            ['type' => 'type-inconnu', 'etape' => 6],
        ];
        foreach (['lancer', 'decision', 'niveau_fini', 'gagne', 'perdu'] as $etat) {
            foreach (['adulte', 'enfant'] as $profil) {
                $casse = ['etat' => $etat, 'evenements' => $evenements, 'trajet' => [[4, 11], [5, 10]]] + casse_nouvelle_partie(3);
                $html = $this->rendre($casse, $profil);
                $this->assertStringContainsString('casse-terrain', $html, "$etat / $profil");
                $this->assertStringContainsString('🧲', $html);
                $this->assertStringContainsString('Nouvelle partie', $html);
            }
        }
    }

    public function testLaPageSAfficheApresUnRebondAimante(): void
    {
        $jeu = ['sans_casse' => CASSE_TOURS_AIMANT] + $this->partie(['1:8' => ['annee' => 2007, 'special' => false], '1:0' => ['annee' => 2007, 'special' => false]], ['x' => 4, 'y' => 11, 'dx' => -1, 'dy' => 1]);
        $html = $this->rendre(casse_simuler($jeu));
        $this->assertStringContainsString('@keyframes casse-trajet', $html);
    }

    public function testMessagesDeChaqueEvenement(): void
    {
        $messages = casse_messages([
            ['type' => 'cassee', 'annee' => 2016],
            ['type' => 'cassee', 'annee' => 2016],
            ['type' => 'restauree', 'annee' => 2007],
            ['type' => 'aimant'],
            ['type' => 'perdue'],
            ['type' => 'niveau'],
            ['type' => 'type-inconnu'],
            ['sans-type' => true],
        ]);
        $this->assertSame([
            '💥 Souvenir effacé : L’intelligence artificielle bat le champion de Go (2016)',
            '💎 Souvenir restauré ! +1 vie',
            '🧲 Les souvenirs restants attirent la balle…',
            '💨 La balle est tombée… −1 vie',
            '🏁 Niveau terminé ! Les souvenirs de cette époque sont effacés.',
        ], $messages);
        $this->assertSame([], casse_messages([]));
    }

    public function testPartieSession(): void
    {
        $enCours = casse_lancer(casse_nouvelle_partie(3), 1);
        $this->assertSame($enCours, casse_partie_session($enCours, 5));
        $this->assertSame(casse_nouvelle_partie(5), casse_partie_session(null, 5));
        $this->assertSame(casse_nouvelle_partie(3), casse_partie_session(['etat' => 'vol'], 3));
    }

    public function testPartieValide(): void
    {
        $this->assertTrue(casse_partie_valide(casse_nouvelle_partie(3)));
        $this->assertTrue(casse_partie_valide(casse_lancer(casse_nouvelle_partie(5), -1)));
        $this->assertFalse(casse_partie_valide(null));
        $this->assertFalse(casse_partie_valide('casse'));
        // Ancienne version sans compteur anti-boucle
        $ancienne = casse_nouvelle_partie(3);
        unset($ancienne['sans_casse']);
        $this->assertFalse(casse_partie_valide($ancienne));
        $this->assertFalse(casse_partie_valide(['etat' => 'vol'] + casse_nouvelle_partie(3)));
        $this->assertFalse(casse_partie_valide(['balle' => ['x' => 1]] + casse_nouvelle_partie(3)));
    }

    public function testActionsDuJoueur(): void
    {
        $jeu = casse_nouvelle_partie(3);
        $this->assertSame($jeu, casse_action($jeu, ['action' => 'inconnue'], 3));
        $this->assertSame($jeu, casse_action($jeu, [], 3));
        $this->assertSame('decision', casse_action($jeu, ['action' => 'lancer', 'dir' => '1'], 3)['etat']);
        $this->assertSame(0, casse_action($jeu, ['action' => 'placer', 'col' => '0'], 3)['raquette']);
        $this->assertSame(5, casse_action($jeu, ['action' => 'recommencer'], 5)['largeur']);
        $this->assertSame($jeu, casse_action($jeu, ['action' => 'suivant'], 3));
    }
}
