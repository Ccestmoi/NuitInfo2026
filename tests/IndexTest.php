<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

/**
 * Exécute le vrai point d'entrée index.php comme une requête HTTP :
 * routage, préférences en session, salle, Casse-mémoire (action + redirection).
 */
final class IndexTest extends TestCase
{
    protected function setUp(): void
    {
        $_SESSION = [];
        $_SERVER['REQUEST_METHOD'] = 'GET';
    }

    protected function tearDown(): void
    {
        $_GET = [];
        $_POST = [];
        $_SESSION = [];
        $_SERVER['REQUEST_METHOD'] = 'GET';
        unset($GLOBALS['LANGUE']);
        http_response_code(200);
    }

    /** Lance index.php avec ces paramètres GET et renvoie le HTML produit. */
    private function requete(array $get): string
    {
        $_GET = $get;
        ob_start();
        try {
            require dirname(__DIR__) . '/index.php';
        } finally {
            $html = (string) ob_get_clean();
        }
        return $html;
    }

    public function testChaquePageRepond(): void
    {
        foreach (['accueil', 'musee', 'quiz', 'casse'] as $page) {
            $html = $this->requete(['page' => $page]);
            $this->assertStringContainsString('</html>', $html, $page);
            $this->assertNotSame(404, http_response_code(), $page);
        }
        $this->assertStringContainsString('</html>', $this->requete([]));
    }

    public function testSalleParAnnee(): void
    {
        $this->assertStringContainsString('<h1>', $this->requete(['page' => 'salle', 'id' => '2016']));
        $this->assertSame(200, http_response_code());
    }

    public function testPageOuSalleInconnueRenvoie404(): void
    {
        foreach ([['page' => 'inconnue'], ['page' => 'salle', 'id' => '1999'], ['page' => 'salle', 'id' => 'abc'], ['page' => 'salle']] as $get) {
            http_response_code(200);
            $this->requete($get);
            $this->assertSame(404, http_response_code(), json_encode($get));
        }
    }

    public function testPreferencesGardeesEnSession(): void
    {
        $this->requete(['page' => 'musee', 'lang' => 'en', 'profil' => 'enfant', 'contraste' => 'fort']);
        $this->assertSame(['en', 'enfant', 'fort'], [$_SESSION['lang'], $_SESSION['profil'], $_SESSION['contraste']]);

        $html = $this->requete(['page' => 'musee']);
        $this->assertStringContainsString('<html lang="en"', $html);
        $this->assertStringContainsString('enfant contraste', $html);
    }

    public function testActionCasseMemoireJoueLeTourSansAfficherDePage(): void
    {
        $this->requete(['page' => 'casse']);
        $this->assertSame('lancer', $_SESSION['casse']['etat']);

        // L'action redirige (303 vers ?page=casse#jeu) : aucune page n'est rendue
        $this->assertSame('', $this->requete(['page' => 'casse', 'action' => 'lancer', 'dir' => '1']));
        $this->assertSame('decision', $_SESSION['casse']['etat']);
        $this->assertNotSame([], $_SESSION['casse']['trajet']);

        // Page suivante : trajet animé une fois, puis effacé de la session
        $this->assertStringContainsString('@keyframes casse-trajet', $this->requete(['page' => 'casse']));
        $this->assertSame([], $_SESSION['casse']['trajet']);
    }

    public function testModeEnfantDonneUneRaquetteDeCinqCases(): void
    {
        $this->requete(['page' => 'casse', 'profil' => 'enfant']);
        $this->assertSame(5, $_SESSION['casse']['largeur']);
    }

    public function testTraverseeDemarreeEtArretee(): void
    {
        $this->requete(['page' => 'accueil', 'traversee' => 'start']);
        $this->assertArrayHasKey('traversee', $_SESSION);
        $this->requete(['page' => 'accueil', 'traversee' => 'stop']);
        $this->assertArrayNotHasKey('traversee', $_SESSION);
    }

    public function testQuizRecommence(): void
    {
        $this->assertStringContainsString('</html>', $this->requete(['page' => 'quiz', 'quiz' => 'reset']));
    }

    public function testQuizPostFeedbackEtResultats(): void
    {
        $questions = quiz_questions();
        $token = csrf_token();

        // Mauvaise réponse sur la première question -> affiche l'écran de feedback
        $_SERVER['REQUEST_METHOD'] = 'POST';
        $_POST = ['csrf' => $token, 'reponse' => (string) (($questions[0]['bonne'] + 1) % 4)];
        $htmlFeedback = $this->requete(['page' => 'quiz']);
        $this->assertStringContainsString('quiz-feedback', $htmlFeedback);

        // Suite + bonnes réponses sur toutes les questions restantes -> écran résultats
        $_SERVER['REQUEST_METHOD'] = 'GET';
        $_POST = [];
        $this->requete(['page' => 'quiz', 'quiz' => 'suite']);
        for ($i = 1, $n = count($questions); $i < $n; $i++) {
            $_SERVER['REQUEST_METHOD'] = 'POST';
            $_POST = ['csrf' => $token, 'reponse' => (string) $questions[$i]['bonne']];
            $this->requete(['page' => 'quiz']);
            $_SERVER['REQUEST_METHOD'] = 'GET';
            $_POST = [];
            $this->requete(['page' => 'quiz', 'quiz' => 'suite']);
        }

        $htmlResultats = $this->requete(['page' => 'quiz']);
        $this->assertStringContainsString('quiz-resultats', $htmlResultats);
        $this->assertStringContainsString('passe-musee', $htmlResultats);
    }
}
