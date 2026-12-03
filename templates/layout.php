<?php

declare(strict_types=1);

/** @var string $template @var string $page @var string $lang @var string $theme @var string $profil @var string $texte @var string $contraste @var array $salles @var ?array $salle @var int $annee @var array|null $traversee */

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
// Mêmes liens dans la barre (ordinateur) et dans le menu hamburger (téléphone)
$liensNav = liens_html(liens_navigation($page));
$liensReglages = liens_html(liens_reglages($pageCourante, compact('profil', 'texte', 'contraste', 'lang', 'theme')), 'tool');
?>
<!doctype html>
<html lang="<?= e($lang) ?>"<?= $texte === 'grand' ? ' class="grand-texte"' : '' ?>>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e(t('titre')) ?> — <?= e(t('sous_titre')) ?></title>
    <link rel="stylesheet" href="<?= e(asset_versionne('assets/css/style.css')) ?>">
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
        <nav class="site-nav" aria-label="<?= e(t('nav_principale')) ?>"><?= $liensNav ?></nav>
        <div class="site-tools">
            <?php if (!$traverseeActive): ?>
                <a class="tool" href="<?= e($pageCourante) ?>&amp;traversee=start"><?= e(t('traversee_start')) ?></a>
            <?php endif; ?>
            <!-- Menu déroulant sans JS : <details> natif, refermé à chaque rechargement -->
            <details class="reglages">
                <summary><?= e(t('preferences')) ?></summary>
                <div class="reglages-liste" role="group" aria-label="<?= e(t('preferences')) ?>"><?= $liensReglages ?></div>
            </details>
        </div>
        <!-- Menu hamburger (téléphone uniquement) : <details> natif, zéro JS -->
        <details class="menu-mobile">
            <summary><span class="menu-mobile-icone" aria-hidden="true"></span><?= e(t('menu')) ?></summary>
            <div class="menu-mobile-panneau">
                <nav class="menu-mobile-nav" aria-label="<?= e(t('nav_principale')) ?>"><?= $liensNav ?></nav>
                <?php if (!$traverseeActive): ?>
                    <a class="tool menu-mobile-traversee" href="<?= e($pageCourante) ?>&amp;traversee=start"><?= e(t('traversee_start')) ?></a>
                <?php endif; ?>
                <p class="menu-mobile-titre"><?= e(t('preferences')) ?></p>
                <div class="menu-mobile-reglages" role="group" aria-label="<?= e(t('preferences')) ?>"><?= $liensReglages ?></div>
            </div>
        </details>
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
