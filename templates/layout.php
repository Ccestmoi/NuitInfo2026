<?php

declare(strict_types=1);

/** @var string $template @var string $page @var string $lang @var string $theme @var string $profil @var string $texte @var string $contraste @var array $salles @var ?array $salle @var int $annee @var array|null $traversee */

$autreLang = $lang === 'fr' ? 'en' : 'fr';
$autreTheme = $theme === 'sombre' ? 'clair' : 'sombre';
$autreProfil = $profil === 'enfant' ? 'adulte' : 'enfant';
$autreTexte = $texte === 'grand' ? 'normal' : 'grand';
$autreContraste = $contraste === 'fort' ? 'normal' : 'fort';

// Défi Eurotunnel : les événements de traversée ajoutent leurs classes (remous, tunnel = sombre)
$traverseeActive = isset($traversee) && $traversee !== null && !$traversee['terminee'];
$classesBody = implode(' ', array_unique(array_filter([
    $theme === 'sombre' ? 'dark' : '',
    $profil === 'enfant' ? 'enfant' : '',
    $contraste === 'fort' ? 'contraste' : '',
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
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Cpath d='M2 2h28v20a8 8 0 0 1-8 8H2z' fill='%231d4e89'/%3E%3Ccircle cx='16' cy='16' r='8.5' fill='none' stroke='%23ffffff' stroke-width='2.4'/%3E%3Ccircle cx='16' cy='16' r='3.2' fill='%23ffffff'/%3E%3C/svg%3E">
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
            <svg width="30" height="30" viewBox="0 0 32 32" aria-hidden="true"><path d="M2 2h28v20a8 8 0 0 1-8 8H2z" fill="currentColor" opacity="0.14"/><circle cx="16" cy="16" r="8.5" fill="none" stroke="currentColor" stroke-width="2.4"/><circle cx="16" cy="16" r="3.2" fill="currentColor"/></svg>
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
            <?php if (!$traverseeActive): ?>
                <a class="tool" href="<?= e($pageCourante) ?>&amp;traversee=start"><?= e(t('traversee_start')) ?></a>
            <?php endif; ?>
            <!-- Menu déroulant sans JS : <details> natif, refermé à chaque rechargement -->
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

    <?php if ($traverseeActive): ?>
        <div class="traversee-banniere" role="status">
            <strong><?= e(t('traversee_titre')) ?></strong>
            <span><?= e(t('evt_' . $traversee['cle'])) ?></span>
            <em><?= e(t('traversee_en_cours')) ?></em>
            <?php if ($traversee['cle'] === 'pause'): ?>
                <a class="tool" href="?page=quiz"><?= e(t('nav_quiz')) ?></a>
            <?php endif; ?>
            <a class="tool" href="<?= e($pageCourante) ?>&amp;traversee=stop"><?= e(t('traversee_stop')) ?></a>
        </div>
    <?php elseif (isset($traversee) && $traversee !== null && $traversee['terminee']): ?>
        <div class="traversee-banniere fin" role="status">
            <strong><?= e(t('traversee_titre')) ?></strong>
            <span><?= e(t('evt_fin')) ?></span>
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
