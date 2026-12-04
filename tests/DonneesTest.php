<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class DonneesTest extends TestCase
{
    public function testSallesContientOnzeSalles(): void
    {
        $this->assertCount(11, salles());
    }

    public function testSallesSontChronologiquesDe2007a2046(): void
    {
        $annees = array_column(salles(), 'annee');
        $this->assertSame([2007, 2010, 2016, 2020, 2027, 2030, 2034, 2038, 2041, 2044, 2046], $annees);
        $triees = $annees;
        sort($triees);
        $this->assertSame($triees, $annees);
    }

    public function testChaqueSalleEstBilingue(): void
    {
        foreach (salles() as $salle) {
            foreach (['annee', 'titre_fr', 'titre_en', 'desc_fr', 'desc_en'] as $cle) {
                $this->assertArrayHasKey($cle, $salle);
                $this->assertNotSame('', trim((string) $salle[$cle]));
            }
        }
    }

    /** Le mode enfant affiche l'icône et la phrase simple de chaque salle. */
    public function testChaqueSalleAUneIconeEtUnTexteEnfant(): void
    {
        foreach (salles() as $salle) {
            foreach (['icone', 'enfant_fr', 'enfant_en'] as $cle) {
                $this->assertNotSame('', trim((string) ($salle[$cle] ?? '')), "salle {$salle['annee']} : $cle manquant");
            }
            $this->assertNotEmpty($salle['artefacts'], "salle {$salle['annee']} sans artefact");
        }
    }

    /** Chaque artefact est complet (adulte, enfant, détails, FR/EN) et daté entre 2006 et 2046. */
    public function testChaqueArtefactEstCompletEtDansLaPeriode(): void
    {
        $champs = ['icone', 'titre_fr', 'titre_en', 'desc_fr', 'desc_en', 'enfant_fr', 'enfant_en', 'detail_fr', 'detail_en'];
        foreach (salles() as $salle) {
            foreach ($salle['artefacts'] as $artefact) {
                $nom = "{$salle['annee']} / " . ($artefact['titre_fr'] ?? '?');
                foreach ($champs as $cle) {
                    $this->assertNotSame('', trim((string) ($artefact[$cle] ?? '')), "$nom : $cle manquant");
                }
                $this->assertGreaterThanOrEqual(2006, $artefact['annee'], $nom);
                $this->assertLessThanOrEqual(2046, $artefact['annee'], $nom);
            }
        }
    }

    public function testSalleRetourneLaBonneSalle(): void
    {
        $salle = salle(2007);
        $this->assertNotNull($salle);
        $this->assertSame(2007, $salle['annee']);
        $this->assertSame(2046, salle(2046)['annee']);
    }

    public function testSalleAnneeInconnueRetourneNull(): void
    {
        $this->assertNull(salle(2005));
        $this->assertNull(salle(-1));
    }
}
