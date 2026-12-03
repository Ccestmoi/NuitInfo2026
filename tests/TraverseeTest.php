<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class TraverseeTest extends TestCase
{
    protected function setUp(): void
    {
        $_SESSION = [];
    }

    public function testAucuneTraverseeParDefaut(): void
    {
        $this->assertNull(traversee_etat());
        $this->assertNull(traversee_langue_forcee(null));
    }

    public function testDemarragePasseEnRemous(): void
    {
        traversee_start();
        $etat = traversee_etat();
        $this->assertNotNull($etat);
        $this->assertSame(0, $etat['etape']);
        $this->assertSame('remous', $etat['cle']);
        $this->assertFalse($etat['terminee']);
        $this->assertNull(traversee_langue_forcee($etat));
    }

    public function testEtapeControleForceAnglais(): void
    {
        $_SESSION['traversee'] = ['debut' => time() - (2 * TRAVERSEE_PALIER + 5)];
        $etat = traversee_etat();
        $this->assertSame(2, $etat['etape']);
        $this->assertSame('controle', $etat['cle']);
        $this->assertSame('en', traversee_langue_forcee($etat));
    }

    public function testEtapeRetourForceFrancais(): void
    {
        $_SESSION['traversee'] = ['debut' => time() - (3 * TRAVERSEE_PALIER + 5)];
        $etat = traversee_etat();
        $this->assertSame(3, $etat['etape']);
        $this->assertSame('retour', $etat['cle']);
        $this->assertSame('fr', traversee_langue_forcee($etat));
    }

    public function testFinDeTraversee(): void
    {
        $_SESSION['traversee'] = ['debut' => time() - TRAVERSEE_DUREE];
        $etat = traversee_etat();
        $this->assertNotNull($etat);
        $this->assertTrue($etat['terminee']);
        $this->assertSame('fin', $etat['cle']);
        $this->assertNull(traversee_langue_forcee($etat));
        $this->assertNull(traversee_etat(), 'La session est nettoyée après la fin');
    }

    public function testArretNettoieLaSession(): void
    {
        traversee_start();
        traversee_stop();
        $this->assertNull(traversee_etat());
    }

    public function testCinqEtapesDansLOrdre(): void
    {
        $this->assertSame(['remous', 'tunnel', 'controle', 'retour', 'pause'], TRAVERSEE_ETAPES);
        $this->assertSame(5 * TRAVERSEE_PALIER, TRAVERSEE_DUREE);
    }
}
