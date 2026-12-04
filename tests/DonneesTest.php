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
