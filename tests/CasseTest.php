<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class CasseTest extends TestCase
{
    protected function setUp(): void
    {
        $_SESSION = [];
        casse_reset();
    }

    public function testEtatInitial(): void
    {
        $e = casse_etat();
        $this->assertSame(1, $e['niveau']);
        $this->assertSame(0, $e['score']);
        $this->assertSame(CASSE_VIES_DEPART, $e['vies']);
        $this->assertFalse($e['termine']);
        $this->assertFalse($e['perdu']);
        $this->assertCount(CASSE_COLONNES * CASSE_LIGNES, $e['briques']);
        $this->assertFalse($e['balle']['lancee']);
        $this->assertSame($e['paddle'], $e['balle']['x'], 'La balle repose sur la raquette');
    }

    public function testDeplacementRaquetteResteBorne(): void
    {
        $p = casse_etat()['paddle'];
        casse_action('gauche');
        $this->assertSame(max(0, $p - 1), casse_etat()['paddle']);
        for ($i = 0; $i < CASSE_COLONNES + 2; $i++) {
            casse_action('gauche');
        }
        $this->assertSame(0, casse_etat()['paddle']);
        for ($i = 0; $i < CASSE_COLONNES + 2; $i++) {
            casse_action('droite');
        }
        $this->assertSame(CASSE_COLONNES - 1, casse_etat()['paddle']);
    }

    public function testActionInconnueNeChangeRien(): void
    {
        $avant = casse_etat();
        $apres = casse_action('bidule');
        $this->assertSame($avant['score'], $apres['score']);
        $this->assertSame($avant['paddle'], $apres['paddle']);
    }

    public function testLancerDetruitUneBriqueEtScore(): void
    {
        $e = casse_etat();
        $p = $e['paddle'];
        // la balle part avec dx = 1 : elle touche la brique (p+1, ligne du haut)
        $e = casse_action('lancer');
        $this->assertTrue($e['balle']['lancee']);
        $this->assertSame(CASSE_POINTS_BRIQUE, $e['score']);
        $this->assertFalse($e['briques'][3 * CASSE_COLONNES + $p + 1], 'Brique touchée détruite');
        $this->assertSame('brique', $e['dernierEvenement']);
    }

    public function testBallePerdueCouteUneVie(): void
    {
        casse_action('lancer'); // détruit une brique, la balle redescend
        casse_action('lancer'); // descend jusqu'à la ligne raquette
        $e = casse_action('lancer'); // passe sous la raquette
        $this->assertSame(CASSE_VIES_DEPART - 1, $e['vies']);
        $this->assertSame('vie', $e['dernierEvenement']);
        $this->assertFalse($e['balle']['lancee'], 'La balle est remise sur la raquette');
        $this->assertFalse($e['termine']);
    }

    public function testPartieTermineeQuandPlusDeVies(): void
    {
        $_SESSION['casse']['vies'] = 1;
        $_SESSION['casse']['balle'] = ['x' => 0, 'y' => CASSE_LIGNES + 1, 'dx' => 1, 'dy' => 1, 'lancee' => true];
        $e = casse_action('lancer');
        $this->assertTrue($e['termine']);
        $this->assertTrue($e['perdu']);
        $this->assertSame(0, $e['vies']);
    }

    public function testNiveauTerminePasseAuNiveauSuivant(): void
    {
        // il ne reste qu'une brique, en (7, 2) ; la balle tombe dessus
        $_SESSION['casse']['briques'] = array_fill(0, CASSE_COLONNES * CASSE_LIGNES, false);
        $_SESSION['casse']['briques'][2 * CASSE_COLONNES + 7] = true;
        $_SESSION['casse']['balle'] = ['x' => 7, 'y' => 1, 'dx' => 1, 'dy' => 1, 'lancee' => true];
        $e = casse_action('lancer');
        $this->assertSame(2, $e['niveau']);
        $this->assertSame('niveau', $e['dernierEvenement']);
        $this->assertFalse($e['termine']);
        $this->assertSame(CASSE_VIES_DEPART + 1, $e['vies'], 'Niveau terminé = une vie offerte');
        $this->assertContains(true, $e['briques'], 'Nouvelles briques régénérées');
    }

    public function testVictoireAuDernierNiveau(): void
    {
        $_SESSION['casse']['niveau'] = CASSE_NIVEAUX_MAX;
        $_SESSION['casse']['briques'] = array_fill(0, CASSE_COLONNES * CASSE_LIGNES, false);
        $_SESSION['casse']['briques'][0] = true;
        $_SESSION['casse']['balle'] = ['x' => 0, 'y' => 1, 'dx' => 0, 'dy' => -1, 'lancee' => true];
        $e = casse_action('lancer');
        $this->assertTrue($e['termine']);
        $this->assertFalse($e['perdu']);
        $this->assertSame('gagne', $e['dernierEvenement']);
    }

    public function testApresFinSeulResetRelance(): void
    {
        $_SESSION['casse']['vies'] = 0;
        $_SESSION['casse']['termine'] = true;
        $_SESSION['casse']['perdu'] = true;
        $e = casse_action('gauche');
        $this->assertTrue($e['termine'], 'Une partie terminée ne bouge plus');
        $e = casse_action('reset');
        $this->assertFalse($e['termine']);
        $this->assertSame(0, $e['score']);
        $this->assertSame(1, $e['niveau']);
    }

    public function testGrilleExposeToutesLesCellules(): void
    {
        $e = casse_etat();
        $grille = casse_grille($e);
        $this->assertCount((CASSE_LIGNES + 1) * CASSE_COLONNES, $grille);
        $briques = array_filter($grille, static fn ($c) => $c['brique'] !== null);
        $this->assertCount(CASSE_COLONNES * CASSE_LIGNES, $briques);
        $raquettes = array_filter($grille, static fn ($c) => $c['raquette']);
        $this->assertCount(1, $raquettes);
        $balles = array_filter($grille, static fn ($c) => $c['balle']);
        $this->assertCount(1, $balles);
    }

    public function testSouvenirsRestentDans2006a2046(): void
    {
        foreach ([1, 2, 3] as $niveau) {
            foreach (casse_souvenirs($niveau) as $annee) {
                $this->assertGreaterThanOrEqual(2006, $annee);
                $this->assertLessThanOrEqual(2046, $annee);
            }
        }
    }
}
