<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class BootstrapTest extends TestCase
{
    protected function setUp(): void
    {
        $_SESSION = [];
        $_POST = [];
    }

    public function testEchappeLeHtml(): void
    {
        $this->assertSame('&lt;script&gt;&quot;x&quot;&lt;/script&gt;', e('<script>"x"</script>'));
        $this->assertSame('&amp;', e('&'));
        $this->assertSame('abc', e('abc'));
    }

    public function testTraductionFrancaisParDefaut(): void
    {
        $this->assertSame('Accueil', t('nav_accueil'));
    }

    public function testTraductionAnglaisViaSession(): void
    {
        $_SESSION['lang'] = 'en';
        $this->assertSame('Home', t('nav_accueil'));
    }

    public function testTraductionRepliFrancaisSiLangueInconnue(): void
    {
        $_SESSION['lang'] = 'de';
        $this->assertSame('Accueil', t('nav_accueil'));
    }

    public function testTraductionCleInconnueRetourneLaCle(): void
    {
        $this->assertSame('cle_qui_nexiste_pas', t('cle_qui_nexiste_pas'));
    }

    public function testCsrfTokenStableEtAleatoire(): void
    {
        $token = csrf_token();
        $this->assertSame(64, strlen($token));
        $this->assertSame($token, csrf_token());
        $this->assertMatchesRegularExpression('/^[0-9a-f]{64}$/', $token);
    }

    public function testCsrfVerifierAccepteLeBonToken(): void
    {
        $_POST['csrf'] = csrf_token();
        $this->assertTrue(csrf_verifier());
    }

    public function testCsrfVerifierRejetteMauvaisTokenOuAbsent(): void
    {
        $this->assertFalse(csrf_verifier());
        $_POST['csrf'] = 'faux-token';
        $this->assertFalse(csrf_verifier());
    }

    public function testChampLitLangueCouranteAvecRepliFrancais(): void
    {
        $item = ['titre_fr' => 'Bonjour', 'titre_en' => 'Hello', 'seul_fr' => 'Uniquement FR'];
        $this->assertSame('Bonjour', champ($item, 'titre'));
        $_SESSION['lang'] = 'en';
        $this->assertSame('Hello', champ($item, 'titre'));
        $this->assertSame('Uniquement FR', champ($item, 'seul'));
        $this->assertSame('', champ($item, 'inexistant'));
    }

    public function testPreferenceListeBlancheEtSession(): void
    {
        $_GET = [];
        $this->assertSame('clair', preference('theme', ['clair', 'sombre']));

        $_GET['theme'] = 'invalide';
        $this->assertSame('clair', preference('theme', ['clair', 'sombre']));
        $this->assertArrayNotHasKey('theme', $_SESSION);

        $_GET['theme'] = 'sombre';
        $this->assertSame('sombre', preference('theme', ['clair', 'sombre']));
        $this->assertSame('sombre', $_SESSION['theme']);
        $_GET = [];
    }
}
