<?php

declare(strict_types=1);

/** @var string $template @var string $page @var string $lang @var string $theme @var string $profil @var string $texte @var string $contraste @var array $salles @var ?array $salle @var int $annee */

$autreLang = $lang === 'fr' ? 'en' : 'fr';
$autreTheme = $theme === 'sombre' ? 'clair' : 'sombre';
$autreProfil = $profil === 'enfant' ? 'adulte' : 'enfant';
$autreTexte = $texte === 'grand' ? 'normal' : 'grand';
$autreContraste = $contraste === 'fort' ? 'normal' : 'fort';
$classesBody = implode(' ', array_filter([
    $theme === 'sombre' ? 'dark' : '',
    $profil === 'enfant' ? 'enfant' : '',
    $contraste === 'fort' ? 'contraste' : '',
]));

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
    <header class="site-header">
        <a class="brand" href="?page=accueil">
            <svg width="28" height="28" viewBox="0 0 32 32" aria-hidden="true"><rect width="32" height="32" rx="6" fill="currentColor" opacity="0.15"/><text x="16" y="22" font-size="16" text-anchor="middle" fill="currentColor">M</text></svg>
            <span><?= e(t('titre')) ?></span>
        </a>
        <nav class="site-nav" aria-label="<?= e(t('nav_principale')) ?>">
            <a href="?page=accueil" class="<?= $page === 'accueil' ? 'active' : '' ?>"><?= e(t('nav_accueil')) ?></a>
            <a href="?page=musee" class="<?= in_array($page, ['musee', 'salle'], true) ? 'active' : '' ?>"><?= e(t('nav_musee')) ?></a>
            <a href="?page=accueil#defis"><?= e(t('nav_defis')) ?></a>
        </nav>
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
    </header>

    <main id="contenu" tabindex="-1">
        <?php require __DIR__ . '/' . $template . '.php'; ?>
    </main>

    <footer class="site-footer">
        <p><?= e(t('pied')) ?> · <?= $annee ?></p>
    </footer>
</body>
</html>
