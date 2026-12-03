<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class NavigationTest extends TestCase
{
    public function testCinqLiensDontLaPageCouranteActive(): void
    {
        $liens = liens_navigation('casse');
        $this->assertCount(5, $liens);
        $this->assertSame(['?page=casse'], array_column(array_filter($liens, static fn (array $l): bool => $l['actif']), 'href'));
        $this->assertSame('Casse-mémoire', $liens[4]['texte']);
    }

    public function testUneSalleActiveLeLienDuMusee(): void
    {
        $actifs = array_filter(liens_navigation('salle'), static fn (array $l): bool => $l['actif']);
        $this->assertSame(['?page=musee'], array_column($actifs, 'href'));
        $this->assertSame([], array_filter(liens_navigation('404'), static fn (array $l): bool => $l['actif']));
    }

    public function testReglagesBasculentChaquePreference(): void
    {
        $prefs = ['profil' => 'adulte', 'texte' => 'normal', 'contraste' => 'normal', 'lang' => 'fr', 'theme' => 'clair'];
        $this->assertSame([
            '?page=salle&id=2016&profil=enfant',
            '?page=salle&id=2016&texte=grand',
            '?page=salle&id=2016&contraste=fort',
            '?page=salle&id=2016&lang=en',
            '?page=salle&id=2016&theme=sombre',
        ], array_column(liens_reglages('?page=salle&id=2016', $prefs), 'href'));

        $inverse = ['profil' => 'enfant', 'texte' => 'grand', 'contraste' => 'fort', 'lang' => 'en', 'theme' => 'sombre'];
        $liens = liens_reglages('?page=musee', $inverse);
        $this->assertSame([
            '?page=musee&profil=adulte',
            '?page=musee&texte=normal',
            '?page=musee&contraste=normal',
            '?page=musee&lang=fr',
            '?page=musee&theme=clair',
        ], array_column($liens, 'href'));
        $this->assertSame('fr', $liens[3]['lang']);
    }

    public function testHtmlDesLiensEchappeEtMarqueLaPageCourante(): void
    {
        $html = liens_html([
            ['href' => '?page=salle&id=1', 'texte' => 'A & <b>', 'actif' => true],
            ['href' => '?page=x', 'texte' => 'English', 'lang' => 'en'],
        ], 'tool');
        $this->assertSame(
            '<a href="?page=salle&amp;id=1" class="tool active" aria-current="page">A &amp; &lt;b&gt;</a>'
            . '<a href="?page=x" class="tool" lang="en">English</a>',
            $html
        );
        $this->assertSame('<a href="?a">B</a>', liens_html([['href' => '?a', 'texte' => 'B']]));
        $this->assertSame('', liens_html([]));
    }

    public function testFichierStatiqueVersionne(): void
    {
        $this->assertMatchesRegularExpression('#^assets/css/style\.css\?v=\d+$#', asset_versionne('assets/css/style.css'));
        $this->assertSame('assets/inexistant.css', asset_versionne('assets/inexistant.css'));
    }
}
