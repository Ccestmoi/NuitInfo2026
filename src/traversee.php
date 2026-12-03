<?php

declare(strict_types=1);

/**
 * Défi Getlink Eurotunnel — « Traversée sous la Manche ».
 *
 * Toute la logique est en PHP + session (zéro JavaScript) :
 * la traversée dure TRAVERSEE_DUREE secondes (simulation accélérée de
 * ~35 min) et enchaîne 5 événements : remous, tunnel, contrôle britannique,
 * retour côté français, pause en famille (quiz hors connexion).
 */

/** Durée simulée de la traversée en secondes. */
const TRAVERSEE_DUREE = 100;

/** Durée d'un palier d'événement en secondes. */
const TRAVERSEE_PALIER = 20;

/** Liste ordonnée des étapes de la traversée. */
const TRAVERSEE_ETAPES = ['remous', 'tunnel', 'controle', 'retour', 'pause'];

/**
 * Événements exposés au moteur JS (assets/js/traversee.js), dans l'ordre
 * de la traversée. « at » = fraction de la timeline (0..1), « cle » = clé de
 * session PHP (TRAVERSEE_ETAPES), « lang » = langue forcée par l'événement.
 */
const TRAVERSEE_EVENEMENTS = [
    ['id' => 'remous',       'cle' => 'remous',   'lang' => null, 'at' => 0.0],
    ['id' => 'tunnel',       'cle' => 'tunnel',   'lang' => null, 'at' => 0.2],
    ['id' => 'uk-control',   'cle' => 'controle', 'lang' => 'en', 'at' => 0.4],
    ['id' => 'family-pause', 'cle' => 'pause',    'lang' => null, 'at' => 0.6],
    ['id' => 'fr-return',    'cle' => 'retour',   'lang' => 'fr', 'at' => 0.8],
];

/** Durée de la timeline JS « 35 min en 60 s » (ms), côté client. */
const TRAVERSEE_DUREE_MS = 60000;

/** Événements de la traversée exposés au client (ordre garanti). */
function traversee_evenements(): array
{
    return TRAVERSEE_EVENEMENTS;
}

/** Identifiant JS d'un événement à partir de sa clé de session (ex. 'controle' → 'uk-control'). */
function traversee_id_depuis_cle(string $cle): ?string
{
    foreach (TRAVERSEE_EVENEMENTS as $evenement) {
        if ($evenement['cle'] === $cle) {
            return $evenement['id'];
        }
    }
    return null;
}

/**
 * Sous-ensemble des chaînes i18n embarqué dans le layout pour le pont de
 * traduction client (hors connexion FR ↔ EN), synchronisé avec i18n.php :
 * navigation, traversée, cockpit, toasts, waypoints, préférences et bascules.
 */
function traversee_i18n_pour_client(): array
{
    $clesExactes = [
        'titre', 'sous_titre', 'tagline', 'intro', 'cta_musee', 'aller_contenu', 'preferences', 'pied', 'lang_switch',
        'musee_titre', 'musee_intro', 'musee_cta_titre', 'musee_cta_desc', 'retour_musee', 'retour_accueil',
        'salle', 'salle_artefacts', 'salle_precedente', 'salle_suivante', 'en_savoir_plus',
        'audioguide', 'audioguide_transcription', 'erreur_404',
        'quiz_titre', 'quiz_question', 'quiz_valider', 'quiz_score', 'quiz_rejouer', 'quiz_revoir',
        'quiz_fait', 'quiz_votre_reponse', 'quiz_bonne_reponse', 'quiz_suivant', 'quiz_voir_resultats',
        'quiz_bonne', 'quiz_mauvaise', 'quiz_resultats_titre', 'voir_musee', 'defi_cta',
        'casse_titre', 'defis_titre',
    ];
    $prefixes = ['nav_', 'evt_', 'traversee_', 'cockpit_', 'toast_', 'wp_', 'profil_', 'texte_', 'contraste_', 'theme_', 'bandeau_', 'cinema_', 'border_', 'defi_', 'jeu_'];
    $out = [];
    foreach ($GLOBALS['I18N'] as $lang => $table) {
        foreach ($table as $cle => $valeur) {
            $ok = in_array($cle, $clesExactes, true);
            if (!$ok) {
                foreach ($prefixes as $prefixe) {
                    if (str_starts_with($cle, $prefixe)) {
                        $ok = true;
                        break;
                    }
                }
            }
            if ($ok) {
                $out[$lang][$cle] = $valeur;
            }
        }
    }
    return $out;
}

/** Démarre une nouvelle traversée. */
function traversee_start(): void
{
    $_SESSION['traversee'] = ['debut' => time()];
}

/** Termine la traversée en cours. */
function traversee_stop(): void
{
    unset($_SESSION['traversee']);
}

/**
 * État courant de la traversée : null si aucune, sinon
 * ['debut' => int, 'etape' => int, 'cle' => string, 'terminee' => bool].
 */
function traversee_etat(): ?array
{
    if (!isset($_SESSION['traversee']['debut'])) {
        return null;
    }
    $ecoule = time() - (int) $_SESSION['traversee']['debut'];
    if ($ecoule >= TRAVERSEE_DUREE) {
        traversee_stop();
        return ['debut' => 0, 'etape' => -1, 'cle' => 'fin', 'terminee' => true];
    }
    $etape = intdiv($ecoule, TRAVERSEE_PALIER);
    $cle = TRAVERSEE_ETAPES[$etape] ?? 'pause';
    return [
        'debut' => (int) $_SESSION['traversee']['debut'],
        'etape' => $etape,
        'cle' => $cle,
        'terminee' => false,
    ];
}

/**
 * Langue forcée par la traversée (contrôle britannique = anglais,
 * retour côté français = français), null si l'étape ne force rien.
 */
function traversee_langue_forcee(?array $traversee): ?string
{
    if ($traversee === null || $traversee['terminee']) {
        return null;
    }
    return match ($traversee['cle']) {
        'controle' => 'en',
        'retour' => 'fr',
        default => null,
    };
}
