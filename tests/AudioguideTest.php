<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class AudioguideTest extends TestCase
{
    public function testFichierAudioguide(): void
    {
        $this->assertSame(
            'assets/audio/salle-2016-fr-adulte.m4a',
            fichier_audioguide(2016, 'fr', 'adulte')
        );
        $this->assertSame(
            'assets/audio/salle-2046-en-enfant.m4a',
            fichier_audioguide(2046, 'en', 'enfant')
        );
    }

    public function testTexteAudioguideAdulteEtEnfant(): void
    {
        $salle = salle(2016);
        $this->assertNotNull($salle);

        $frAdulte = texte_audioguide($salle, 'fr', 'adulte');
        $this->assertStringContainsString('Bienvenue dans la salle 2016', $frAdulte);
        $this->assertStringContainsString($salle['desc_fr'], $frAdulte);
        $this->assertStringContainsString($salle['artefacts'][0]['detail_fr'], $frAdulte);
        $this->assertStringContainsString('Fin de la visite de cette salle.', $frAdulte);

        $enEnfant = texte_audioguide($salle, 'en', 'enfant');
        $this->assertStringContainsString('Welcome to room 2016', $enEnfant);
        $this->assertStringContainsString($salle['enfant_en'], $enEnfant);
        $this->assertStringNotContainsString($salle['artefacts'][0]['detail_en'], $enEnfant);
        $this->assertStringContainsString('This is the end of the room tour.', $enEnfant);
    }
}
