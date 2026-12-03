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

    public function testEvenementsJsCoherentsAvecLaSession(): void
    {
        $evenements = traversee_evenements();
        $this->assertSame(
            ['remous', 'tunnel', 'uk-control', 'family-pause', 'fr-return'],
            array_column($evenements, 'id')
        );
        // mêmes clés de session que TRAVERSEE_ETAPES (l'ordre JS suit la
        // séquence demandée : pause en famille avant le retour en France)
        $cles = array_column($evenements, 'cle');
        sort($cles);
        $attendues = TRAVERSEE_ETAPES;
        sort($attendues);
        $this->assertSame($attendues, $cles);
        // « at » croissant, dans [0, 1]
        $precedent = -1.0;
        foreach ($evenements as $e) {
            $this->assertGreaterThanOrEqual(0.0, $e['at']);
            $this->assertLessThan(1.0, $e['at']);
            $this->assertGreaterThanOrEqual($precedent, $e['at']);
            $precedent = $e['at'];
        }
        // langues forcées : contrôle britannique -> en, retour -> fr
        $this->assertSame('en', $evenements[2]['lang']);
        $this->assertSame('fr', $evenements[4]['lang']);
        $this->assertSame(60000, TRAVERSEE_DUREE_MS);
    }

    public function testIdDepuisCle(): void
    {
        $this->assertSame('uk-control', traversee_id_depuis_cle('controle'));
        $this->assertSame('family-pause', traversee_id_depuis_cle('pause'));
        $this->assertSame('fr-return', traversee_id_depuis_cle('retour'));
        $this->assertSame('remous', traversee_id_depuis_cle('remous'));
        $this->assertSame('tunnel', traversee_id_depuis_cle('tunnel'));
        $this->assertNull(traversee_id_depuis_cle('fin'));
    }

    public function testI18nClientContientCockpitEtEvenementsFrEn(): void
    {
        $data = traversee_i18n_pour_client();
        $this->assertArrayHasKey('fr', $data);
        $this->assertArrayHasKey('en', $data);
        $clesRequises = [
            'cockpit_titre', 'cockpit_start', 'cockpit_pause', 'cockpit_reset',
            'cockpit_demo', 'cockpit_hors_connexion', 'cockpit_en_ligne', 'cockpit_hors_ligne',
            'wp_calais', 'wp_manche', 'wp_folkestone', 'wp_retour',
            'evt_nom_remous', 'evt_nom_tunnel', 'evt_nom_uk', 'evt_nom_pause', 'evt_nom_retour',
            'evt_remous', 'evt_tunnel', 'evt_controle', 'evt_retour', 'evt_pause', 'evt_fin',
            'toast_hors_ligne', 'toast_en_ligne', 'toast_demarrage',
            'bandeau_hors_connexion', 'traversee_titre', 'lang_switch',
        ];
        foreach (['fr', 'en'] as $lang) {
            foreach ($clesRequises as $cle) {
                $this->assertArrayHasKey($cle, $data[$lang], "Clé $cle manquante en $lang");
                $this->assertNotEmpty($data[$lang][$cle]);
            }
        }
        // parité FR/EN sur les familles ajoutées pour le cockpit
        foreach (['cockpit_', 'toast_', 'wp_', 'evt_nom_', 'bandeau_'] as $prefixe) {
            $clesFr = array_filter(array_keys($data['fr']), fn (string $c) => str_starts_with($c, $prefixe));
            $clesEn = array_filter(array_keys($data['en']), fn (string $c) => str_starts_with($c, $prefixe));
            sort($clesFr);
            sort($clesEn);
            $this->assertSame(array_values($clesFr), array_values($clesEn), "Parité FR/EN rompue pour $prefixe");
        }
    }

    public function testServiceWorkerPresentEtPrecacheSansAudio(): void
    {
        $sw = file_get_contents(dirname(__DIR__) . '/sw.js');
        $this->assertNotFalse($sw);
        // app shell + routes clés pré-cachés (moteur + cinématiques + jeu)
        foreach (['/', '/?page=musee', '/?page=quiz', '/?page=casse', '/?page=accueil&lang=en', '/assets/css/style.css', '/assets/js/traversee.js', '/assets/js/traversee-cinema.js', '/assets/js/traversee-jeu.js'] as $url) {
            $this->assertStringContainsString($url, $sw);
        }
        // version de cache incrémentée à chaque évolution du shell (v3 = mini-jeu familial)
        $this->assertStringContainsString("var CACHE = 'musee-manche-v3';", $sw);
        // les 44 fichiers audio ne doivent PAS être dans le pre-cache (SHELL)
        $this->assertMatchesRegularExpression('/var SHELL = \[(.*?)\];/s', $sw);
        preg_match('/var SHELL = \[(.*?)\];/s', $sw, $m);
        $this->assertStringNotContainsString('audio', $m[1]);
        $this->assertStringNotContainsString('.m4a', $m[1]);
        // mais le cache paresseux des .m4a existe dans le gestionnaire fetch
        $this->assertStringContainsString('.m4a', $sw);
        $this->assertStringContainsString("req.mode === 'navigate'", $sw);
        $this->assertStringContainsString('caches.match', $sw);
    }

    public function testLayoutExposeLeMoteurEtEnregistreLeSw(): void
    {
        $layout = file_get_contents(dirname(__DIR__) . '/templates/layout.php');
        $this->assertNotFalse($layout);
        $this->assertStringContainsString('navigator.serviceWorker.register', $layout);
        $this->assertStringContainsString('sw.js', $layout);
        $this->assertStringContainsString('window.TRAVERSEE_BOOT', $layout);
        $this->assertStringContainsString('window.TRAVERSEE_I18N', $layout);
        $this->assertStringContainsString('traversee_i18n_pour_client()', $layout);
        $this->assertStringContainsString('data-i18n', $layout);
        // moteur d'abord, puis la cinématique, puis le mini-jeu (defer conserve l'ordre)
        $posMoteur = strpos($layout, 'assets/js/traversee.js');
        $posCinema = strpos($layout, 'assets/js/traversee-cinema.js');
        $posJeu = strpos($layout, 'assets/js/traversee-jeu.js');
        $this->assertNotFalse($posMoteur);
        $this->assertNotFalse($posCinema);
        $this->assertNotFalse($posJeu);
        $this->assertLessThan($posCinema, $posMoteur, 'traversee.js doit être chargé avant traversee-cinema.js');
        $this->assertLessThan($posJeu, $posCinema, 'traversee-cinema.js doit être chargé avant traversee-jeu.js');
    }

    public function testI18nClientInclutCinemaEtBorderFrEn(): void
    {
        $data = traversee_i18n_pour_client();
        $clesRequises = [
            'cinema_titre', 'cinema_passer', 'cinema_aria_film', 'cinema_aria_vagues',
            'cinema_annonce_tunnel', 'cinema_annonce_remous', 'cinema_annonce_controle',
            'cinema_annonce_retour', 'cinema_annonce_tampon', 'cinema_annonce_langue',
            'border_titre_uk', 'border_sous_titre_uk', 'border_texte_uk', 'border_cta_uk',
            'border_auto', 'border_stamp_uk', 'border_accueil_uk',
            'border_titre_fr', 'border_sous_titre_fr', 'border_texte_fr', 'border_cta_fr',
            'border_stamp_fr', 'border_accueil_fr',
        ];
        foreach (['fr', 'en'] as $lang) {
            foreach ($clesRequises as $cle) {
                $this->assertArrayHasKey($cle, $data[$lang], "Clé $cle manquante en $lang");
                $this->assertNotEmpty($data[$lang][$cle]);
            }
        }
        // parité FR/EN sur toutes les familles cinématiques
        foreach (['cinema_', 'border_'] as $prefixe) {
            $clesFr = array_values(array_filter(array_keys($data['fr']), fn (string $c) => str_starts_with($c, $prefixe)));
            $clesEn = array_values(array_filter(array_keys($data['en']), fn (string $c) => str_starts_with($c, $prefixe)));
            sort($clesFr);
            sort($clesEn);
            $this->assertSame($clesFr, $clesEn, "Parité FR/EN rompue pour $prefixe");
        }
        // les accroches data-i18n des templates utilisent des clés embarquées
        $this->assertArrayHasKey('musee_titre', $data['fr']);
        $this->assertArrayHasKey('quiz_titre', $data['en']);
        $this->assertArrayHasKey('defi_eurotunnel', $data['fr']);
        $this->assertArrayHasKey('salle_artefacts', $data['en']);
    }

    public function testTemplatesOntDesAccrochesI18n(): void
    {
        foreach (['accueil', 'musee', 'quiz', 'salle', 'layout'] as $tpl) {
            $contenu = file_get_contents(dirname(__DIR__) . '/templates/' . $tpl . '.php');
            $this->assertNotFalse($contenu);
            $this->assertStringContainsString('data-i18n', $contenu, "$tpl.php doit porter des accroches data-i18n");
        }
    }

    public function testCinemaJsExisteEtAccrocheLeMoteur(): void
    {
        $js = file_get_contents(dirname(__DIR__) . '/assets/js/traversee-cinema.js');
        $this->assertNotFalse($js);
        $this->assertStringContainsString('window.TraverseeEngine', $js);
        $this->assertStringContainsString("Engine.on('traversee:event'", $js);
        $this->assertStringContainsString('window.TraverseeCinema', $js);
        $this->assertStringContainsString('claims', $js);
        $this->assertStringContainsString('Escape', $js);
        $this->assertStringContainsString('prefers-reduced-motion', $js);
        // les 4 séquences
        foreach (['jouerFilm', 'montrerVagues', 'ouvrirTile', 'confirmerTile'] as $fn) {
            $this->assertStringContainsString($fn, $js);
        }
    }

    public function testJeuJsExisteEtExposeSonApi(): void
    {
        $js = file_get_contents(dirname(__DIR__) . '/assets/js/traversee-jeu.js');
        $this->assertNotFalse($js);
        $this->assertStringContainsString('window.TraverseeJeu', $js);
        $this->assertStringContainsString('traversee:jeu:v1', $js);
        $this->assertStringContainsString('localStorage', $js);
        // API extensible requise
        foreach (['open', 'close', 'toggle', 'reset', 'getProgress', 'registerActivity'] as $fn) {
            $this->assertStringContainsString($fn, $js);
        }
        // les 6 missions + le défi bilingue + les hooks moteur
        foreach (['remous', 'tunnel', 'uk', 'explorer', 'offline', 'bilingue'] as $id) {
            $this->assertStringContainsString("'" . $id . "'", $js);
        }
        $this->assertStringContainsString("Engine.on('traversee:event'", $js);
        $this->assertStringContainsString("Engine.on('traversee:offline'", $js);
        $this->assertStringContainsString("family-pause", $js);
        $this->assertStringContainsString('prefers-reduced-motion', $js);
    }

    public function testI18nClientInclutJeuFrEn(): void
    {
        $data = traversee_i18n_pour_client();
        $clesJeu = [
            'jeu_titre', 'jeu_sous_titre', 'jeu_badge', 'jeu_fermer',
            'jeu_m1', 'jeu_m2', 'jeu_m3', 'jeu_m4', 'jeu_m5', 'jeu_m6',
            'jeu_verrouille', 'jeu_debloque', 'jeu_toast',
            'jeu_match_titre', 'jeu_match_ok', 'jeu_match_ko', 'jeu_match_restant',
            'jeu_gagne_titre', 'jeu_gagne_texte', 'jeu_rejouer',
            'jeu_aria_ouvert', 'jeu_aria_tampon', 'jeu_aria_gagne',
        ];
        foreach (['fr', 'en'] as $lang) {
            foreach ($clesJeu as $cle) {
                $this->assertArrayHasKey($cle, $data[$lang], "Clé $cle manquante en $lang");
                $this->assertNotEmpty($data[$lang][$cle]);
            }
        }
        // parité FR/EN complète sur la famille jeu_
        $clesFr = array_values(array_filter(array_keys($data['fr']), fn (string $c) => str_starts_with($c, 'jeu_')));
        $clesEn = array_values(array_filter(array_keys($data['en']), fn (string $c) => str_starts_with($c, 'jeu_')));
        sort($clesFr);
        sort($clesEn);
        $this->assertSame($clesFr, $clesEn, 'Parité FR/EN rompue pour jeu_');
        $this->assertCount(23, $clesFr);
    }

    public function testReadmeContientLaSectionJuryEurotunnel(): void
    {
        $readme = file_get_contents(dirname(__DIR__) . '/README.md');
        $this->assertNotFalse($readme);
        $this->assertStringContainsString('## Défi Getlink – Eurotunnel : Mission sous la Manche', $readme);
        // ergonomie + accessibilité + mode dégradé documentés
        $this->assertStringContainsString('Ergonomie', $readme);
        $this->assertStringContainsString('Accessibilité', $readme);
        $this->assertStringContainsString('WCAG AA', $readme);
        $this->assertStringContainsString('aria-live', $readme);
        $this->assertStringContainsString('prefers-reduced-motion', $readme);
        $this->assertStringContainsString('mode hors connexion', $readme);
        $this->assertStringContainsString('Service Worker', $readme);
        $this->assertStringContainsString('13 fichiers', $readme);
        // le vieux bullet « pas de Service Worker » ne doit plus exister
        $this->assertStringNotContainsString('pas de Service Worker (ce serait du JS)', $readme);
    }

    public function testHtaccessSertLeSwEnJavascriptAvecScopeRacine(): void
    {
        $ht = file_get_contents(dirname(__DIR__) . '/.htaccess');
        $this->assertNotFalse($ht);
        $this->assertStringContainsString('AddType application/javascript .js', $ht);
        $this->assertStringContainsString('Service-Worker-Allowed "/"', $ht);
        $this->assertStringContainsString('sw.js', $ht);
    }
}
