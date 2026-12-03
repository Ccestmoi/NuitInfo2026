<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class TraverseeTest extends TestCase
{
    protected function setUp(): void
    {
        $_SESSION = [];
        $_GET = [];
    }

    /* ---------- traversée (session PHP, inchangé) ---------- */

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

    /* ---------- déclenchement manuel (démonstration jury) ---------- */

    public function testDeclenchementManuelForceEvenement(): void
    {
        traversee_declencher('tunnel');
        $etat = traversee_etat();
        $this->assertNotNull($etat);
        $this->assertSame('tunnel', $etat['cle']);
        $this->assertSame(1, $etat['etape']);
        $this->assertFalse($etat['terminee']);
        // le manuel a priorité sur le chrono
        $_SESSION['traversee']['debut'] = time() - (4 * TRAVERSEE_PALIER);
        $this->assertSame('tunnel', traversee_etat()['cle']);
    }

    public function testDeclenchementManuelRefuseCleInvalide(): void
    {
        traversee_declencher('pirate');
        $this->assertNull(traversee_etat());
    }

    public function testDeclenchementManuelControleForceAnglais(): void
    {
        traversee_declencher('controle');
        $this->assertSame('en', traversee_langue_forcee(traversee_etat()));
        traversee_declencher('retour');
        $this->assertSame('fr', traversee_langue_forcee(traversee_etat()));
        traversee_stop();
        $this->assertNull(traversee_etat());
    }

    public function testNomsCourtDesEtapes(): void
    {
        $this->assertSame(
            ['remous' => 'bar_pill_remous', 'tunnel' => 'bar_pill_tunnel', 'controle' => 'bar_pill_controle', 'retour' => 'bar_pill_retour', 'pause' => 'bar_pill_pause'],
            TRAVERSEE_NOMS
        );
        foreach (TRAVERSEE_NOMS as $cleI18n) {
            $this->assertArrayHasKey($cleI18n, $GLOBALS['I18N']['fr']);
            $this->assertArrayHasKey($cleI18n, $GLOBALS['I18N']['en']);
        }
    }

    /* ---------- « Défi Famille sous la Manche » 100 % PHP (src/jeu.php) ---------- */

    public function testJeuQuestionsBilinguesEtWellFormed(): void
    {
        $this->assertCount(3, JEU_QUESTIONS, 'Le Défi Famille compte 3 questions');
        foreach (JEU_QUESTIONS as $q) {
            $this->assertNotSame('', trim($q['q_fr']));
            $this->assertNotSame('', trim($q['q_en']));
            $this->assertCount(3, $q['r_fr'], '3 réponses par question (FR)');
            $this->assertCount(3, $q['r_en'], '3 réponses par question (EN)');
            $this->assertGreaterThanOrEqual(0, $q['bonne']);
            $this->assertLessThan(3, $q['bonne']);
        }
    }

    public function testJeuEtatInitial(): void
    {
        $jeu = jeu_etat();
        $this->assertSame(0, $jeu['index']);
        $this->assertSame(0, $jeu['score']);
        $this->assertNull($jeu['dernier']);
        $this->assertFalse(jeu_termine($jeu));
    }

    public function testJeuRepondreAvanceScoreEtFeedback(): void
    {
        // Q1 : bonne réponse
        $r = jeu_repondre(JEU_QUESTIONS[0]['bonne']);
        $this->assertTrue($r['bonne']);
        $this->assertFalse($r['termine']);
        $jeu = jeu_etat();
        $this->assertSame(1, $jeu['index']);
        $this->assertSame(1, $jeu['score']);
        $this->assertSame(['q' => 0, 'choix' => JEU_QUESTIONS[0]['bonne'], 'bonne' => true], $jeu['dernier']);
        // Q2 : mauvaise réponse (feedback « Presque ! »)
        $mauvais = (JEU_QUESTIONS[1]['bonne'] + 1) % 3;
        $r = jeu_repondre($mauvais);
        $this->assertFalse($r['bonne']);
        $this->assertSame(1, jeu_etat()['score'], 'Le score n’augmente pas sur une erreur');
        $this->assertFalse(jeu_etat()['dernier']['bonne']);
        // Q3 : bonne réponse -> défi terminé
        $r = jeu_repondre(JEU_QUESTIONS[2]['bonne']);
        $this->assertTrue($r['bonne']);
        $this->assertTrue($r['termine']);
        $this->assertTrue(jeu_termine());
        $this->assertSame(2, jeu_etat()['score']);
    }

    public function testJeuRepondreHorsLimitesSansEffet(): void
    {
        foreach ([9, -1] as $choix) {
            $r = jeu_repondre($choix);
            $this->assertSame(-1, $r['choix']);
            $this->assertSame(0, jeu_etat()['index'], 'Un choix hors 0|1|2 ne change rien');
        }
    }

    public function testJeuTermineResteTermineEtReset(): void
    {
        foreach (JEU_QUESTIONS as $q) {
            jeu_repondre($q['bonne']);
        }
        $this->assertTrue(jeu_termine());
        $this->assertSame(3, jeu_etat()['index']);
        $this->assertSame(3, jeu_etat()['score']);
        // répondre après la fin : sans effet, reste terminé
        $r = jeu_repondre(0);
        $this->assertTrue($r['termine']);
        $this->assertSame(3, jeu_etat()['index']);
        // « Rejouer »
        jeu_reset();
        $this->assertFalse(isset($_SESSION['jeu']), 'jeu_reset vide la session');
        $jeu = jeu_etat();
        $this->assertSame(0, $jeu['index']);
        $this->assertSame(0, $jeu['score']);
        $this->assertFalse(jeu_termine($jeu));
    }

    /* ---------- invariant zéro JavaScript / zéro Service Worker ---------- */

    public function testAucunFichierJsNiSwDansLeProjet(): void
    {
        $racine = dirname(__DIR__);
        $iterateur = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($racine, FilesystemIterator::SKIP_DOTS));
        $js = [];
        foreach ($iterateur as $fichier) {
            $chemin = $fichier->getPathname();
            if (str_contains($chemin, '/.git/') || str_contains($chemin, '/vendor/') || str_contains($chemin, '/.tools/')) {
                continue;
            }
            if ($fichier->isFile() && str_ends_with($chemin, '.js')) {
                $js[] = $chemin;
            }
        }
        $this->assertSame([], $js, 'Aucun fichier .js ne doit exister : ' . implode(', ', $js));
        $this->assertFileDoesNotExist($racine . '/sw.js');
        $this->assertDirectoryDoesNotExist($racine . '/assets/js');
    }

    public function testAucunScriptNiHandlerJsDansLesSources(): void
    {
        $racine = dirname(__DIR__);
        $fichiers = array_merge(
            glob($racine . '/*.php') ?: [],
            glob($racine . '/templates/*.php') ?: [],
            glob($racine . '/src/*.php') ?: [],
            [$racine . '/.htaccess']
        );
        foreach ($fichiers as $f) {
            $contenu = (string) file_get_contents($f);
            $this->assertStringNotContainsString('<script', $contenu, "Balise <script> interdite dans $f");
            $this->assertStringNotContainsString('serviceWorker', $contenu, "Service Worker interdit dans $f");
            $this->assertStringNotContainsString('sw.js', $contenu, "sw.js interdit dans $f");
            $this->assertStringNotContainsString('data-i18n', $contenu, "Hook JS data-i18n à purger dans $f");
            $this->assertStringNotContainsString('TRAVERSEE_BOOT', $contenu, "Boot JSON JS à purger dans $f");
            $this->assertDoesNotMatchRegularExpression('/\son(click|load|change|submit|keydown|keyup|input|error|mouseover)\\s*=/i', $contenu, "Handler on*= interdit dans $f");
        }
    }

    public function testLayoutBarreUnifieeEtSansJs(): void
    {
        $layout = (string) file_get_contents(dirname(__DIR__) . '/templates/layout.php');
        $this->assertStringContainsString('traversee-bar', $layout, 'La barre de traversée unifiée doit exister');
        $this->assertStringContainsString('traversee-events', $layout, 'Les 5 pastilles de déclenchement doivent exister');
        $this->assertStringContainsString('traversee-pill', $layout);
        $this->assertStringContainsString('panneaux', $layout, 'Un seul panneau actif à la fois, carte centrée');
        $this->assertStringContainsString('jeu-defi', $layout, 'Le Défi Famille est rendu directement dans le panneau pause');
        $this->assertStringContainsString('scene-tunnel.php', $layout, 'La scène tunnel est incluse quand l’étape est active');
        $this->assertStringContainsString('degrade', $layout, 'La bascule bas débit doit exister');
        $this->assertStringNotContainsString('traversee-banniere', $layout, 'L’ancienne bannière dupliquée doit être supprimée');
        $this->assertStringNotContainsString('jeu-passeport', $layout, 'L’ancien passeport bingo doit être supprimé');
    }

    public function testHtaccessPropreEtAvecCacheStatique(): void
    {
        $ht = (string) file_get_contents(dirname(__DIR__) . '/.htaccess');
        // règles AGENTS.md conservées
        $this->assertStringContainsString('RedirectMatch 403', $ht);
        $this->assertStringContainsString('AddType audio/mp4 .m4a', $ht);
        $this->assertStringContainsString('X-Content-Type-Options', $ht);
        $this->assertStringContainsString('AddOutputFilterByType DEFLATE', $ht);
        // plus de JS / SW
        $this->assertStringNotContainsString('sw.js', $ht);
        $this->assertStringNotContainsString('AddType application/javascript', $ht);
        $this->assertStringNotContainsString('Service-Worker-Allowed', $ht);
        $this->assertStringNotContainsString('php_value', $ht);
        $this->assertStringNotContainsString('php_flag', $ht);
        // cache HTTP des assets statiques (mode bas débit)
        $this->assertStringContainsString('Cache-Control', $ht);
        $this->assertStringContainsString('.m4a', $ht);
    }

    public function testI18nClesEurotunnelFrEn(): void
    {
        foreach (['fr', 'en'] as $lang) {
            foreach (['traversee_titre', 'traversee_start', 'traversee_stop',
                      'bar_pill_remous', 'bar_pill_tunnel', 'bar_pill_controle', 'bar_pill_pause', 'bar_pill_retour',
                      'bar_reset', 'bar_degrade_on', 'bar_degrade_off', 'bar_degrade_actif', 'bar_fin',
                      'tile_uk_titre', 'tile_uk_sous', 'tile_uk_texte', 'tile_uk_cta', 'tile_uk_stamp',
                      'tile_fr_titre', 'tile_fr_sous', 'tile_fr_texte', 'tile_fr_cta', 'tile_fr_stamp',
                      'scene_titre', 'scene_continuer', 'scene_aria',
                      'jeu_titre', 'jeu_sous', 'jeu_question', 'jeu_bravo', 'jeu_presque',
                      'jeu_termine', 'jeu_score', 'jeu_rejouer', 'jeu_crew'] as $cle) {
                $this->assertArrayHasKey($cle, $GLOBALS['I18N'][$lang], "Clé $cle manquante en $lang");
                $this->assertNotSame('', trim($GLOBALS['I18N'][$lang][$cle]), "Clé $cle vide en $lang");
            }
        }
        // parité FR/EN globale (toutes les clés, pas seulement Eurotunnel)
        $fr = array_keys($GLOBALS['I18N']['fr']);
        $en = array_keys($GLOBALS['I18N']['en']);
        sort($fr);
        sort($en);
        $this->assertSame($fr, $en, 'Parité FR/EN exacte sur toutes les clés i18n');
    }

    public function testReadmeSectionJuryEurotunnelAJour(): void
    {
        $readme = (string) file_get_contents(dirname(__DIR__) . '/README.md');
        $this->assertStringContainsString('## Défi Getlink – Eurotunnel : Mission sous la Manche', $readme);
        $this->assertStringContainsString('zéro JavaScript', $readme);
        $this->assertStringContainsString('WCAG AA', $readme);
        $this->assertStringContainsString('prefers-reduced-motion', $readme);
        $this->assertStringContainsString('signal tunnel', $readme);
        $this->assertStringContainsString('Cache-Control', $readme);
        $this->assertStringContainsString('$_SESSION', $readme);
        // le mini-jeu décrit est le « Défi Famille » à 3 questions
        $this->assertStringContainsString('Défi Famille sous la Manche', $readme);
        $this->assertStringContainsString('3 questions', $readme);
        $this->assertStringNotContainsString('6 tampons', $readme);
        // le README ne doit plus décrire de Service Worker pour ce défi
        $this->assertStringNotContainsString('sw.js', $readme);
        $this->assertStringNotContainsString('Service Worker auto-hébergé (`sw.js`', $readme);
    }

    public function testSceneTunnelPresenteEtSansJs(): void
    {
        $scene = (string) file_get_contents(dirname(__DIR__) . '/templates/scene-tunnel.php');
        $this->assertStringContainsString('<svg', $scene);
        $this->assertStringContainsString('g-train', $scene);
        $this->assertStringContainsString('soleil', $scene);
        $this->assertStringContainsString('lune', $scene);
        $this->assertStringNotContainsString('<script', $scene);
    }
}
