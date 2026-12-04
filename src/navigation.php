<?php

declare(strict_types=1);

/**
 * Liens de navigation et des réglages d'affichage, définis une seule fois :
 * le layout les affiche dans la barre (ordinateur) et dans le menu
 * hamburger (téléphone, <details> natif, zéro JS).
 */

/** Liens du menu principal, avec le lien de la page courante marqué actif. */
function liens_navigation(string $page): array
{
    $liens = [
        ['href' => '?page=accueil', 'cle' => 'nav_accueil', 'pages' => ['accueil']],
        ['href' => '?page=musee', 'cle' => 'nav_musee', 'pages' => ['musee', 'salle']],
        ['href' => '?page=accueil#defis', 'cle' => 'nav_defis', 'pages' => []],
        ['href' => '?page=quiz', 'cle' => 'nav_quiz', 'pages' => ['quiz']],
        ['href' => '?page=casse', 'cle' => 'nav_casse', 'pages' => ['casse']],
    ];
    return array_map(static fn (array $lien): array => [
        'href' => $lien['href'],
        'texte' => t($lien['cle']),
        'actif' => in_array($page, $lien['pages'], true),
    ], $liens);
}

/**
 * Liens des réglages d'affichage : chacun bascule une préférence visiteur
 * en restant sur la page courante.
 *
 * @param array{profil: string, texte: string, contraste: string, lang: string, theme: string} $prefs
 */
function liens_reglages(string $pageCourante, array $prefs): array
{
    $autreProfil = $prefs['profil'] === 'enfant' ? 'adulte' : 'enfant';
    $autreTexte = $prefs['texte'] === 'grand' ? 'normal' : 'grand';
    $autreContraste = $prefs['contraste'] === 'fort' ? 'normal' : 'fort';
    $autreLang = $prefs['lang'] === 'fr' ? 'en' : 'fr';
    $autreTheme = $prefs['theme'] === 'sombre' ? 'clair' : 'sombre';

    return [
        ['href' => "$pageCourante&profil=$autreProfil", 'texte' => t($autreProfil === 'enfant' ? 'profil_enfant' : 'profil_adulte')],
        ['href' => "$pageCourante&texte=$autreTexte", 'texte' => t($autreTexte === 'grand' ? 'texte_grand' : 'texte_normal')],
        ['href' => "$pageCourante&contraste=$autreContraste", 'texte' => t($autreContraste === 'fort' ? 'contraste_fort' : 'contraste_normal')],
        // Le libellé de langue est écrit dans l'autre langue : on le signale aux lecteurs d'écran
        ['href' => "$pageCourante&lang=$autreLang", 'texte' => t('lang_switch'), 'lang' => $autreLang],
        ['href' => "$pageCourante&theme=$autreTheme", 'texte' => t($autreTheme === 'sombre' ? 'theme_sombre' : 'theme_clair')],
    ];
}

/** HTML échappé d'une liste de liens (classe commune, lien actif, attribut lang). */
function liens_html(array $liens, string $classe = ''): string
{
    $html = '';
    foreach ($liens as $lien) {
        $classes = trim($classe . (($lien['actif'] ?? false) ? ' active' : ''));
        $html .= '<a href="' . e($lien['href']) . '"'
            . ($classes !== '' ? ' class="' . e($classes) . '"' : '')
            . (($lien['actif'] ?? false) ? ' aria-current="page"' : '')
            . (isset($lien['lang']) ? ' lang="' . e($lien['lang']) . '"' : '')
            . '>' . e($lien['texte']) . '</a>';
    }
    return $html;
}

/**
 * Chemin d'un fichier statique suivi de sa date de modification
 * (style.css?v=…) : après chaque déploiement, le navigateur télécharge la
 * nouvelle version au lieu de garder une ancienne copie en cache.
 */
function asset_versionne(string $chemin): string
{
    $fichier = dirname(__DIR__) . '/' . $chemin;
    return is_file($fichier) ? $chemin . '?v=' . filemtime($fichier) : $chemin;
}
