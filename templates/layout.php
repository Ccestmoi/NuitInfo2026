<?php

declare(strict_types=1);

/** @var string $template @var string $page @var string $lang @var string $theme @var string $profil @var string $texte @var string $contraste @var string $degrade @var array $salles @var ?array $salle @var int $annee @var array|null $traversee @var array $jeu */

$autreLang = $lang === 'fr' ? 'en' : 'fr';
$autreTheme = $theme === 'sombre' ? 'clair' : 'sombre';
$autreProfil = $profil === 'enfant' ? 'adulte' : 'enfant';
$autreTexte = $texte === 'grand' ? 'normal' : 'grand';
$autreContraste = $contraste === 'fort' ? 'normal' : 'fort';

// Défi Eurotunnel : les événements de traversée ajoutent leurs classes (remous, tunnel = sombre)
// (le lien $pageCourante ci-dessous conserve la salle affichée, comme le ?i= de main)
$traverseeActive = isset($traversee) && $traversee !== null && !$traversee['terminee'];
$classesBody = implode(' ', array_unique(array_filter([
    $theme === 'sombre' ? 'dark' : '',
    $profil === 'enfant' ? 'enfant' : '',
    $contraste === 'fort' ? 'contraste' : '',
    $degrade === 'faible' ? 'degrade' : '',
    $traverseeActive && $traversee['cle'] === 'remous' ? 'remous' : '',
    $traverseeActive && $traversee['cle'] === 'tunnel' ? 'dark' : '',
])));

// Lien vers la page courante (garde la salle affichée quand on change de langue/thème)
$pageCourante = '?page=' . $page . ($salle !== null ? '&id=' . $salle['annee'] : '');
?>
<!doctype html>
<html lang="<?= e($lang) ?>"<?= $texte === 'grand' ? ' class="grand-texte"' : '' ?>>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e(t('titre')) ?> — <?= e(t('sous_titre')) ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='6' fill='%232b6cb0'/%3E%3Ctext x='16' y='22' font-size='16' text-anchor='middle' fill='white'%3EM%3C/text%3E%3C/svg%3E">
</head>
<body class="<?= e($classesBody) ?>">
    <a class="lien-evitement" href="#contenu"><?= e(t('aller_contenu')) ?></a>
    <div class="fond" aria-hidden="true">
        <span class="fond-soleil"></span>
        <span class="fond-bande b1"></span>
        <span class="fond-bande b2"></span>
        <span class="fond-bande b3"></span>
    </div>
    <header class="site-header">
        <a class="brand" href="?page=accueil">
            <svg width="28" height="28" viewBox="0 0 32 32" aria-hidden="true"><rect width="32" height="32" rx="6" fill="currentColor" opacity="0.15"/><text x="16" y="22" font-size="16" text-anchor="middle" fill="currentColor">M</text></svg>
            <span><?= e(t('titre')) ?></span>
        </a>
        <nav class="site-nav" aria-label="<?= e(t('nav_principale')) ?>">
            <a href="?page=accueil" class="<?= $page === 'accueil' ? 'active' : '' ?>"><?= e(t('nav_accueil')) ?></a>
            <a href="?page=musee" class="<?= in_array($page, ['musee', 'salle'], true) ? 'active' : '' ?>"><?= e(t('nav_musee')) ?></a>
            <a href="?page=accueil#defis"><?= e(t('nav_defis')) ?></a>
            <a href="?page=quiz" class="<?= $page === 'quiz' ? 'active' : '' ?>"><?= e(t('nav_quiz')) ?></a>
            <a href="?page=casse" class="<?= $page === 'casse' ? 'active' : '' ?>"><?= e(t('nav_casse')) ?></a>
        </nav>
        <div class="site-tools">
            <!-- Menu déroulant natif <details>, zéro JS (profil/texte/contraste/lang/theme) -->
            <details class="reglages">
                <summary><?= e(t('preferences')) ?></summary>
                <div class="reglages-liste" role="group" aria-label="<?= e(t('preferences')) ?>">
                    <a class="tool" href="<?= e($pageCourante) ?>&amp;profil=<?= e($autreProfil) ?>"><?= e($autreProfil === 'enfant' ? t('profil_enfant') : t('profil_adulte')) ?></a>
                    <a class="tool" href="<?= e($pageCourante) ?>&amp;texte=<?= e($autreTexte) ?>"><?= e($autreTexte === 'grand' ? t('texte_grand') : t('texte_normal')) ?></a>
                    <a class="tool" href="<?= e($pageCourante) ?>&amp;contraste=<?= e($autreContraste) ?>"><?= e($autreContraste === 'fort' ? t('contraste_fort') : t('contraste_normal')) ?></a>
                    <a class="tool" href="<?= e($pageCourante) ?>&amp;lang=<?= e($autreLang) ?>" lang="<?= e($autreLang) ?>"><?= e(t('lang_switch')) ?></a>
                    <a class="tool" href="<?= e($pageCourante) ?>&amp;theme=<?= e($autreTheme) ?>"><?= e($autreTheme === 'sombre' ? t('theme_sombre') : t('theme_clair')) ?></a>
                </div>
            </details>
        </div>
    </header>

    <?php if ($degrade === 'faible'): ?>
        <div class="bar-degrade" role="status"><?= e(t('bar_degrade_actif')) ?></div>
    <?php endif; ?>

    <!-- Barre Eurotunnel minimaliste : ligne statut + CTA, puis pastilles si active -->
    <section class="traversee-bar<?= $traverseeActive ? ' actif' : '' ?>" aria-label="<?= e(t('traversee_titre')) ?>">
        <div class="traversee-bar-ligne">
            <strong class="traversee-bar-titre"><span class="hublot" aria-hidden="true"></span>🚄 <?= e(t('traversee_titre')) ?></strong>
            <?php if ($traverseeActive): ?>
                <span class="traversee-pill etat"><?= e(t(TRAVERSEE_NOMS[$traversee['cle']])) ?></span>
            <?php elseif (isset($traversee) && $traversee !== null): ?>
                <span class="traversee-pill etat fin"><?= e(t('bar_fin')) ?></span>
            <?php endif; ?>
            <span class="traversee-bar-actions">
                <?php if (!$traverseeActive): ?>
                    <a class="tool cta" href="<?= e($pageCourante) ?>&amp;traversee=start"><?= e(t('traversee_start')) ?></a>
                <?php else: ?>
                    <a class="tool cta" href="<?= e($pageCourante) ?>&amp;traversee=stop"><?= e(t('traversee_stop')) ?></a>
                    <a class="tool" href="<?= e($pageCourante) ?>&amp;traversee=reset"><?= e(t('bar_reset')) ?></a>
                <?php endif; ?>
                <a class="tool" href="<?= e($pageCourante) ?>&amp;degrade=<?= $degrade === 'faible' ? 'normal' : 'faible' ?>"><?= e($degrade === 'faible' ? t('bar_degrade_off') : t('bar_degrade_on')) ?></a>
            </span>
        </div>
        <?php if ($traverseeActive): ?>
            <nav class="traversee-events" aria-label="<?= e(t('traversee_titre')) ?>">
                <?php foreach (TRAVERSEE_ETAPES as $i => $etape): ?>
                    <a class="traversee-pill<?= $traversee['cle'] === $etape ? ' active' : '' ?>" href="<?= e($pageCourante) ?>&amp;traversee=<?= e($etape) ?>"><?= $i + 1 ?>. <?= e(t(TRAVERSEE_NOMS[$etape])) ?></a>
                <?php endforeach; ?>
            </nav>
        <?php endif; ?>
    </section>

    <?php if ($traverseeActive && $traversee['cle'] === 'remous'): ?>
        <!-- Remous : overlay de vagues géométriques fixe en bas, non bloquant, fondu auto ~3,8 s -->
        <div class="vagues-fond" aria-hidden="true">
            <svg class="vague v1" viewBox="0 0 1200 90" preserveAspectRatio="none"><path d="M0 48 Q 75 22 150 48 T 300 48 T 450 48 T 600 48 T 750 48 T 900 48 T 1050 48 T 1200 48 V 90 H 0 Z"/></svg>
            <svg class="vague v2" viewBox="0 0 1200 90" preserveAspectRatio="none"><path d="M0 64 Q 100 38 200 64 T 400 64 T 600 64 T 800 64 T 1000 64 T 1200 64 V 90 H 0 Z"/></svg>
        </div>
    <?php endif; ?>

    <?php if ($traverseeActive && $traversee['cle'] !== 'remous'): ?>
        <!-- Modale théâtrale centrée. Fermeture INSTANTANÉE sans rechargement :
             case à cocher CSS + <label for> (zéro JavaScript). -->
        <input type="checkbox" id="traversee-fermer" class="visuellement-cache">
        <div class="traversee-modale">
            <label for="traversee-fermer" class="modale-fond" aria-hidden="true"></label>
            <div class="panneau modale-carte<?= $traversee['cle'] === 'tunnel' ? ' panneau-scene' : '' ?>" role="dialog" aria-label="<?= e(t(TRAVERSEE_NOMS[$traversee['cle']])) ?>">
                <label for="traversee-fermer" class="modale-croix" role="button" tabindex="0" aria-label="<?= e(t('modale_fermer')) ?>">✕</label>

                <?php if ($traversee['cle'] === 'tunnel'): ?>
                    <?php require __DIR__ . '/scene-tunnel.php'; ?>
                <?php endif; ?>

                <?php if ($traversee['cle'] === 'controle'): ?>
                    <div class="tile-frontiere uk">
                        <div class="tile-bandeau uk" aria-hidden="true"></div>
                        <span class="tile-hublot" aria-hidden="true"><svg viewBox="0 0 32 32" width="30" height="30"><circle cx="16" cy="16" r="11" fill="none" stroke="currentColor" stroke-width="2.5"/><circle cx="16" cy="16" r="4.5" fill="currentColor"/></svg></span>
                        <h2><?= e(t('tile_uk_titre')) ?></h2>
                        <p class="tile-sous"><?= e(t('tile_uk_sous')) ?></p>
                        <p class="tile-texte"><?= e(t('tile_uk_texte')) ?></p>
                        <p class="tile-action"><a class="btn" href="<?= e($pageCourante) ?>&amp;lang=en"><?= e(t('tile_uk_cta')) ?></a></p>
                        <span class="tile-tampon" aria-hidden="true"><?= e(t('tile_uk_stamp')) ?></span>
                    </div>
                <?php endif; ?>

                <?php if ($traversee['cle'] === 'retour'): ?>
                    <div class="tile-frontiere fr">
                        <div class="tile-bandeau fr" aria-hidden="true"></div>
                        <span class="tile-hublot" aria-hidden="true"><svg viewBox="0 0 32 32" width="30" height="30"><circle cx="16" cy="16" r="11" fill="none" stroke="currentColor" stroke-width="2.5"/><circle cx="16" cy="16" r="4.5" fill="currentColor"/></svg></span>
                        <h2><?= e(t('tile_fr_titre')) ?></h2>
                        <p class="tile-sous"><?= e(t('tile_fr_sous')) ?></p>
                        <p class="tile-texte"><?= e(t('tile_fr_texte')) ?></p>
                        <p class="tile-action"><a class="btn" href="<?= e($pageCourante) ?>&amp;lang=fr"><?= e(t('tile_fr_cta')) ?></a></p>
                        <span class="tile-tampon" aria-hidden="true"><?= e(t('tile_fr_stamp')) ?></span>
                    </div>
                <?php endif; ?>

                <?php if ($traversee['cle'] === 'pause'): ?>
                    <div class="jeu-defi">
                        <h2>🎲 <?= e(t('jeu_titre')) ?></h2>
                        <p class="jeu-sous"><?= e(t('jeu_sous')) ?></p>
                        <?php if (jeu_termine($jeu)): ?>
                            <div class="jeu-fin">
                                <p class="jeu-score">🏆 <?= e(t('jeu_score')) ?> : <?= (int) $jeu['score'] ?>/<?= count(JEU_QUESTIONS) ?></p>
                                <p class="jeu-crew"><?= e($jeu['score'] === count(JEU_QUESTIONS) ? t('jeu_crew') : t('jeu_termine')) ?></p>
                                <p><a class="btn" href="<?= e($pageCourante) ?>&amp;jeu=reset"><?= e(t('jeu_rejouer')) ?></a></p>
                            </div>
                        <?php else: ?>
                            <?php
                            $qJeu = JEU_QUESTIONS[$jeu['index']];
                            $cleQ = $lang === 'en' ? 'q_en' : 'q_fr';
                            $cleR = $lang === 'en' ? 'r_en' : 'r_fr';
                            ?>
                            <?php if ($jeu['dernier'] !== null): ?>
                                <p class="jeu-feedback <?= $jeu['dernier']['bonne'] ? 'ok' : 'ko' ?>" role="status">
                                    <?= e(t($jeu['dernier']['bonne'] ? 'jeu_bravo' : 'jeu_presque')) ?>
                                </p>
                            <?php endif; ?>
                            <p class="jeu-num"><?= e(t('jeu_question')) ?> <?= (int) ($jeu['index'] + 1) ?>/<?= count(JEU_QUESTIONS) ?></p>
                            <h3 class="jeu-q"><?= e($qJeu[$cleQ]) ?></h3>
                            <div class="jeu-reponses">
                                <?php foreach ($qJeu[$cleR] as $i => $rep): ?>
                                    <a class="jeu-rep" href="<?= e($pageCourante) ?>&amp;jeu_rep=<?= $i ?>"><?= e($rep) ?></a>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>

    <main id="contenu" tabindex="-1">
        <?php require __DIR__ . '/' . $template . '.php'; ?>
    </main>

    <footer class="site-footer">
        <p><?= e(t('pied')) ?> · <?= $annee ?></p>
    </footer>
</body>
</html>
