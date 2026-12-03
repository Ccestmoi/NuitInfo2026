<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require_once dirname(__DIR__) . '/src/couverture.php';

final class CouvertureTest extends TestCase
{
    private array $temporaires = [];

    protected function tearDown(): void
    {
        array_map('unlink', array_filter($this->temporaires, 'is_file'));
    }

    /** Rapport Clover minimal : ['fichier' => [ligne => nombre de passages]]. */
    private function clover(array $fichiers, int $date = 1): string
    {
        $xml = "<?xml version=\"1.0\"?>\n<coverage generated=\"$date\"><project timestamp=\"$date\">";
        foreach ($fichiers as $nom => $lignes) {
            $xml .= "<file name=\"$nom\">";
            foreach ($lignes as $num => $count) {
                $xml .= "<line num=\"$num\" type=\"stmt\" count=\"$count\"/>";
            }
            $xml .= '</file>';
        }
        return $xml . '</project></coverage>';
    }

    private function fichier(string $contenu): string
    {
        $chemin = (string) tempnam(sys_get_temp_dir(), 'clover');
        file_put_contents($chemin, $contenu);
        return $this->temporaires[] = $chemin;
    }

    /** Lance la vérification et renvoie [code de sortie, texte affiché]. */
    private function verifier(string $versionne, string $frais): array
    {
        $sortie = fopen('php://memory', 'w+');
        $code = couverture_verifier($versionne, $frais, $sortie);
        rewind($sortie);
        return [$code, (string) stream_get_contents($sortie)];
    }

    public function testLignesCouvertesOuNonParFichier(): void
    {
        $lignes = couverture_lignes($this->clover(['src/b.php' => [9 => 0, 3 => 5], 'src/a.php' => [1 => 1]]));
        $this->assertSame(['src/a.php' => [1 => true], 'src/b.php' => [3 => true, 9 => false]], $lignes);
    }

    public function testRapportIllisible(): void
    {
        $this->expectException(InvalidArgumentException::class);
        couverture_lignes('<pas-un-rapport/>');
    }

    public function testRapportPasDuToutXml(): void
    {
        $this->expectException(InvalidArgumentException::class);
        couverture_lignes('ceci n’est pas du XML');
    }

    public function testDateEtNombreDePassagesIgnores(): void
    {
        $versionne = couverture_lignes($this->clover(['src/a.php' => [1 => 1, 2 => 0]], 100));
        $frais = couverture_lignes($this->clover(['src/a.php' => [1 => 42, 2 => 0]], 999));
        $this->assertSame([], couverture_differences($versionne, $frais));
    }

    public function testDifferencesLigneParLigne(): void
    {
        $versionne = couverture_lignes($this->clover([
            'src/a.php' => [1 => 1, 2 => 0],
            'src/ancien.php' => [5 => 1],
        ]));
        $frais = couverture_lignes($this->clover([
            'src/a.php' => [1 => 0, 2 => 0, 3 => 1],   // ligne 1 plus couverte + ligne 3 nouvelle
            'src/nouveau.php' => [1 => 1, 2 => 1],     // fichier absent du rapport versionné
        ]));
        $this->assertSame(
            ['src/a.php' => 2, 'src/ancien.php' => 1, 'src/nouveau.php' => 2],
            couverture_differences($versionne, $frais)
        );
    }

    public function testVerificationRapportAJour(): void
    {
        [$code, $texte] = $this->verifier(
            $this->fichier($this->clover(['src/a.php' => [1 => 1]], 1)),
            $this->fichier($this->clover(['src/a.php' => [1 => 7]], 2))
        );
        $this->assertSame(0, $code);
        $this->assertStringContainsString('est à jour', $texte);
    }

    public function testVerificationRapportPerime(): void
    {
        [$code, $texte] = $this->verifier(
            $this->fichier($this->clover(['src/a.php' => [1 => 1]])),
            $this->fichier($this->clover(['src/a.php' => [1 => 1, 2 => 0]]))
        );
        $this->assertSame(1, $code);
        $this->assertStringContainsString("n'est pas à jour", $texte);
        $this->assertStringContainsString('src/a.php : 1 ligne(s)', $texte);
        $this->assertStringContainsString('coverage-a-jour', $texte);
    }

    public function testVerificationFichierManquantOuIllisible(): void
    {
        $valide = $this->fichier($this->clover(['src/a.php' => [1 => 1]]));
        $this->assertSame(2, $this->verifier('/inexistant.xml', $valide)[0]);
        $this->assertSame(2, $this->verifier($valide, $this->fichier('pas du xml'))[0]);
    }

    /** Le vrai rapport versionné du dépôt se lit et correspond à lui-même. */
    public function testLeRapportDuDepotEstLisible(): void
    {
        $chemin = dirname(__DIR__) . '/coverage-artifacts/php/coverage.xml';
        $lignes = couverture_lignes((string) file_get_contents($chemin));
        $this->assertArrayHasKey('index.php', $lignes);
        $this->assertSame(0, $this->verifier($chemin, $chemin)[0]);
    }
}
