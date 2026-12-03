<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class I18nTest extends TestCase
{
    protected function setUp(): void
    {
        $_SESSION = [];
    }

    public function testPariteDesClesFrEtEn(): void
    {
        $i18n = $GLOBALS['I18N'];
        $this->assertArrayHasKey('fr', $i18n);
        $this->assertArrayHasKey('en', $i18n);
        $clesFr = array_keys($i18n['fr']);
        $clesEn = array_keys($i18n['en']);
        sort($clesFr);
        sort($clesEn);
        $this->assertSame($clesFr, $clesEn, 'Chaque clé FR doit exister en EN et inversement');
    }

    public function testAucuneChaineVide(): void
    {
        foreach ($GLOBALS['I18N'] as $lang => $chaines) {
            foreach ($chaines as $cle => $valeur) {
                $this->assertNotSame('', trim($valeur), "Chaîne vide : $lang.$cle");
            }
        }
    }

    public function testClesDeLaTraverseePresentes(): void
    {
        foreach (['remous', 'tunnel', 'controle', 'retour', 'pause', 'fin'] as $etape) {
            $this->assertArrayHasKey("evt_$etape", $GLOBALS['I18N']['fr']);
            $this->assertArrayHasKey("evt_$etape", $GLOBALS['I18N']['en']);
        }
    }
}
