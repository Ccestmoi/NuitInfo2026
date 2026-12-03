<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class DonneesTest extends TestCase
{
    public function testSallesContientSixArtefacts(): void
    {
        $this->assertCount(6, salles());
    }

    public function testSallesSontChronologiquesDe2007a2046(): void
    {
        $annees = array_column(salles(), 'annee');
        $this->assertSame([2007, 2010, 2016, 2020, 2030, 2046], $annees);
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

    public function testSalleRetourneLaBonneSalle(): void
    {
        $salle = salle(0);
        $this->assertNotNull($salle);
        $this->assertSame(2007, $salle['annee']);
        $this->assertSame(2046, salle(5)['annee']);
    }

    public function testSalleHorsLimitesRetourneNull(): void
    {
        $this->assertNull(salle(6));
        $this->assertNull(salle(-1));
    }
}
