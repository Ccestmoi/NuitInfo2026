<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

/**
 * Chaque page du site se rend sans erreur dans le vrai layout, avec les
 * mêmes variables qu'index.php (une page blanche en production = une erreur
 * PHP masquée : ce test l'attrape avant le déploiement).
 */
final class PagesTest extends TestCase
{
    protected function tearDown(): void
    {
        unset($_SESSION['traversee'], $GLOBALS['LANGUE']);
    }

    private function rendre(string $page, array $vars = []): string
    {
        $salle = $page === 'salle' ? salle(2016) : null;
        ob_start();
        try {
            render($page, $vars + [
                'template' => $page,
                'page' => $page,
                'lang' => 'fr',
                'theme' => 'clair',
                'profil' => 'adulte',
                'texte' => 'normal',
                'contraste' => 'normal',
                'salles' => salles(),
                'salle' => $salle,
                'traversee' => null,
                'quizEtat' => quiz_etat(),
                'quizQuestions' => quiz_questions(),
                'quizResultat' => null,
                'casse' => $page === 'casse' ? casse_nouvelle_partie(3) : null,
                'annee' => 2026,
            ]);
        } finally {
            $html = (string) ob_get_clean();
        }
        return $html;
    }

    /** Seulement l'en-tête (la page d'accueil a ses propres boutons Casse-mémoire et traversée). */
    private function entete(string $html): string
    {
        preg_match('#<header class="site-header">.*?</header>#s', $html, $m);
        return $m[0] ?? '';
    }

    public function testChaquePageSAfficheAvecLesDeuxMenus(): void
    {
        foreach (['accueil', 'musee', 'salle', 'quiz', 'casse', '404'] as $page) {
            foreach (['adulte', 'enfant'] as $profil) {
                $html = $this->rendre($page, ['profil' => $profil]);
                $this->assertStringContainsString('</html>', $html, "$page / $profil");
                $this->assertStringContainsString('class="site-nav"', $html);
                $this->assertStringContainsString('class="menu-mobile"', $html);
                $this->assertSame(2, substr_count($this->entete($html), 'href="?page=casse"'), "$page : lien Casse-mémoire dans les deux menus");
            }
        }
    }

    public function testLienDeLaPageCouranteMarqueDansLesDeuxMenus(): void
    {
        $html = $this->rendre('salle');
        $this->assertSame(2, substr_count($html, 'href="?page=musee" class="active" aria-current="page"'));
        // Les réglages restent sur la salle affichée
        $this->assertStringContainsString('href="?page=salle&amp;id=2016&amp;profil=enfant"', $html);
    }

    public function testCssVersionnePourEviterLeCache(): void
    {
        $this->assertMatchesRegularExpression('#<link rel="stylesheet" href="assets/css/style\.css\?v=\d+">#', $this->rendre('accueil'));
    }

    public function testTraverseeEnCoursRetireLeBoutonDemarrerDesDeuxMenus(): void
    {
        $this->assertSame(2, substr_count($this->entete($this->rendre('accueil')), 'traversee=start'));

        $_SESSION['traversee'] = ['debut' => time() - 5];
        $html = $this->rendre('accueil', ['traversee' => traversee_etat()]);
        $this->assertSame(0, substr_count($this->entete($html), 'traversee=start'));
        $this->assertStringContainsString('traversee-banniere', $html);
    }

    public function testPageEnAnglais(): void
    {
        $GLOBALS['LANGUE'] = 'en';
        $html = $this->rendre('musee', ['lang' => 'en']);
        $this->assertStringContainsString('<html lang="en"', $html);
        $this->assertStringContainsString('Memory-breaker', $html);
        $this->assertStringContainsString('lang="fr">Français</a>', $html);
    }
}
