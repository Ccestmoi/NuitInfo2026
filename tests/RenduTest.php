<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

/**
 * Rend chaque page du site (layout + templates) avec les mêmes variables
 * qu'index.php : couvre le rendu HTML et les branches des vues.
 */
final class RenduTest extends TestCase
{
    protected function setUp(): void
    {
        $_SESSION = [];
        $_GET = [];
        $_POST = [];
        unset($GLOBALS['LANGUE']);
    }

    /** Variables passées à render(), identiques à celles d'index.php. */
    private function vars(string $page, array $vars = []): array
    {
        return $vars + [
            'template' => $page,
            'page' => $page,
            'lang' => 'fr',
            'theme' => 'clair',
            'profil' => 'adulte',
            'texte' => 'normal',
            'contraste' => 'normal',
            'salles' => salles(),
            'salle' => null,
            'traversee' => traversee_etat(),
            'degrade' => 'normal',
            'jeu' => jeu_etat(),
            'quizEtat' => quiz_etat(),
            'quizQuestions' => quiz_questions(),
            'quizResultat' => null,
            'casse' => null,
            'annee' => (int) date('Y'),
        ];
    }

    private function rendre(string $page, array $vars = []): string
    {
        ob_start();
        render($page, $this->vars($page, $vars));
        return (string) ob_get_clean();
    }

    public function testAccueilAdulte(): void
    {
        $html = $this->rendre('accueil');
        $this->assertStringContainsString('<h1>', $html);
        $this->assertStringContainsString('?page=musee', $html);
        $this->assertStringContainsString('traversee=start', $html);
    }

    public function testAccueilEnfantSombreContraste(): void
    {
        $html = $this->rendre('accueil', ['profil' => 'enfant', 'theme' => 'sombre', 'contraste' => 'fort', 'texte' => 'grand']);
        $this->assertStringContainsString('class="dark enfant contraste"', $html);
        $this->assertStringContainsString('grand-texte', $html);
    }

    public function testAccueilAvecTraverseeActive(): void
    {
        // remous = overlay de vagues ; tunnel/pause = modale centrée
        foreach (['remous' => 0, 'tunnel' => TRAVERSEE_PALIER + 5, 'pause' => 4 * TRAVERSEE_PALIER + 5] as $cle => $offset) {
            $_SESSION['traversee'] = ['debut' => time() - $offset];
            $html = $this->rendre('accueil');
            $this->assertStringContainsString('traversee-bar', $html, "étape $cle");
            $this->assertStringContainsString('traversee=stop', $html, "étape $cle");
            if ($cle === 'remous') {
                $this->assertStringContainsString('vagues-fond', $html, "étape $cle");
            } else {
                $this->assertStringContainsString('traversee-modale', $html, "étape $cle");
                $this->assertStringContainsString('id="traversee-fermer"', $html, "étape $cle");
            }
        }
        // Étape pause : la modale embarque le Défi Famille
        $_SESSION['traversee'] = ['debut' => time() - (4 * TRAVERSEE_PALIER + 5)];
        $this->assertStringContainsString('jeu-defi', $this->rendre('accueil'));
    }

    public function testAccueilAvecTraverseeTerminee(): void
    {
        $_SESSION['traversee'] = ['debut' => time() - TRAVERSEE_DUREE];
        $html = $this->rendre('accueil');
        $this->assertStringContainsString('traversee-bar', $html);
        $this->assertStringContainsString('etat fin', $html, 'Pastille « traversée terminée »');
        $this->assertStringNotContainsString('traversee-modale', $html, 'Plus de modale une fois terminée');
    }

    public function testMuseeAdulteEtEnfant(): void
    {
        $adulte = $this->rendre('musee');
        $this->assertStringContainsString('timeline', $adulte);
        $this->assertStringNotContainsString('class="icone"', $adulte);
        $enfant = $this->rendre('musee', ['profil' => 'enfant']);
        $this->assertStringContainsString('class="icone"', $enfant);
    }

    public function testSalleAdulteEtEnfant(): void
    {
        $salles = salles();
        $salle = $salles[0];
        $adulte = $this->rendre('salle', ['salle' => $salle]);
        $this->assertStringContainsString((string) $salle['annee'], $adulte);
        $this->assertStringContainsString('?page=musee', $adulte);
        $enfant = $this->rendre('salle', ['salle' => $salle, 'profil' => 'enfant']);
        $this->assertStringContainsString('audio', $enfant);
    }

    public function testSalleAnglais(): void
    {
        $_SESSION['lang'] = 'en';
        $salles = salles();
        $html = $this->rendre('salle', ['salle' => $salles[0], 'lang' => 'en']);
        $this->assertStringContainsString('lang="en"', $html);
    }

    public function testQuizEnCours(): void
    {
        $html = $this->rendre('quiz');
        $this->assertStringContainsString('quiz-section', $html);
        $this->assertStringContainsString('csrf', $html);
    }

    public function testQuizFeedbackPuisTermine(): void
    {
        quiz_reset();
        $questions = quiz_questions();
        // Feedback de la première question (bonne réponse)
        $resultat = quiz_repondre($questions[0]['bonne']);
        $this->assertNotNull($resultat);
        $html = $this->rendre('quiz', ['quizResultat' => $resultat]);
        $this->assertStringContainsString('quiz-section', $html);
        // Répond à tout pour atteindre l'écran des résultats
        foreach ($questions as $index => $q) {
            if ($index > 0) {
                quiz_repondre($q['bonne']);
            }
            quiz_suite();
        }
        $this->assertTrue(quiz_etat()['termine']);
        $html = $this->rendre('quiz');
        $this->assertStringContainsString('quiz-section', $html);
        $this->assertStringContainsString('100', $html); // précision 4/4
    }

    public function testQuizAnglais(): void
    {
        $_SESSION['lang'] = 'en';
        $html = $this->rendre('quiz', ['lang' => 'en']);
        $this->assertStringContainsString($questions = quiz_questions()[0]['q_en'], $html);
    }

    public function testCasseNouvellePartieEtAvecTrajet(): void
    {
        $nouvelle = $this->rendre('casse', ['casse' => casse_nouvelle_partie(3)]);
        $this->assertStringContainsString('casse', $nouvelle);
        $avecTrajet = casse_lancer(casse_nouvelle_partie(3), 1);
        $this->assertGreaterThan(1, count($avecTrajet['trajet']));
        $html = $this->rendre('casse', ['casse' => $avecTrajet, 'profil' => 'enfant']);
        $this->assertStringContainsString('casse', $html);
    }

    public function testPage404(): void
    {
        $html = $this->rendre('404');
        $this->assertStringContainsString('404', $html);
        $this->assertStringContainsString('?page=accueil', $html);
    }

    /** La fenêtre de la traversée se ferme au clavier : la case « Fermer » a un nom accessible. */
    public function testLaFenetreDeTraverseeSeFermeAuClavier(): void
    {
        $_SESSION['traversee'] = ['debut' => time() - (TRAVERSEE_PALIER + 5)];
        $html = $this->rendre('accueil');
        $this->assertMatchesRegularExpression('#<input type="checkbox" id="traversee-fermer"[^>]*aria-label="[^"]+"#', $html);
        $this->assertMatchesRegularExpression('#<label for="traversee-fermer" class="modale-croix" aria-hidden="true">#', $html);
    }
}
