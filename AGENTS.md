# AGENTS.md — Musée des réussites de l'Humanité 2006–2046 (Nuit de l'Info 2026)

Le README.md est la **spécification faisant autorité** (rédaction des 5 défis retenus). Ce fichier ne résume que les règles opérationnelles qu'un agent risque de transgresser.

## Règle d'or : 100 % PHP, zéro JavaScript

- Aucun JS, aucun framework, aucun Service Worker, aucun CDN, aucune requête externe. Interactions = liens/formulaires GET/POST + `$_SESSION` ; effets visuels (tremblement, mode sombre) = classes CSS + `keyframes` déclenchées par l'état PHP.
- `declare(strict_types=1);` en première ligne de **chaque** fichier PHP.
- Toujours échapper les sorties avec `e()` (`htmlspecialchars`), token CSRF (`csrf_token()`/`csrf_verifier()`) sur tout POST.

## Architecture et point d'entrée

- La **racine du dépôt est le docroot** (`/web/` chez Infomaniak). Point d'entrée unique : `index.php` à la racine, routage par `?page=accueil|musee|salle|quiz|casse` (liste blanche) + `?id=<année>` (entier validé) pour la salle.
- Préférences visiteur via `preference()` (session) : `lang`, `theme`, `profil` (adulte/enfant), `texte` (normal/grand), `contraste` (normal/fort). Textes FR/EN avec `t()` (interface) et `champ()` (données) : ils suivent `langue()`, donc la langue forcée par la traversée.
- `src/` : logique (`bootstrap.php` = config/session/helpers, `i18n.php`, `data.php`, `audioguide.php`, `traversee.php`, `quiz.php`, `casse.php`, `navigation.php`) ; `templates/` : vues rendues via `render()` dans `templates/layout.php` ; `assets/css/style.css` : 100 % local. `src/couverture.php` sert uniquement à la CI (jamais chargé par le site).
- **Pas d'autoload Composer à l'exécution** : `vendor/` n'est PAS déployé. `src/bootstrap.php` fait de simples `require` — ne rien baser sur `vendor/autoload.php` dans le code du site.
- **Navigation** : les liens du menu et des réglages sont définis **une seule fois** dans `src/navigation.php` (`liens_navigation()`, `liens_reglages()`) et affichés deux fois par le layout (barre sur ordinateur, menu hamburger `<details>` sur téléphone). Ajouter une page = l'ajouter là, pas dans le HTML.
- **CSS versionné** : le layout charge `asset_versionne('assets/css/style.css')` (`?v=<date>`) ; ne pas remettre un lien CSS en dur.
- **Logique dans `src/`, templates minces** : toute logique nouvelle va dans une fonction de `src/` avec ses tests ; les templates et `index.php` se contentent d'appeler (voir « Défi Toyota » : la couverture du nouveau code doit rester ≥ 80 %).

## Casse-mémoire (défi Capgemini)

- Logique `src/casse.php`, vue `templates/casse.php`, tests `tests/CasseTest.php`. Tour par tour : PHP calcule tout le trajet, le template génère des `@keyframes` ; pas de rafraîchissement automatique (`<meta refresh>`), pas de JS.
- Chaque action redirige (303) vers `?page=casse#jeu` puis `return` (pas `exit`, voir « Tests »).
- **Tout nouveau type d'événement** doit être géré dans `casse_messages()` (un `match` sans cas a déjà produit une page blanche en production). `casse_partie_session()` remplace une partie en session invalide.
- Mise en page ordinateur (≥ 900 px) en grille CSS à 2 colonnes, sans changer le template ; le terrain est dimensionné d'après la hauteur de l'en-tête collant (`--casse-entete`).

## Mémoire (défi Red Bull ≤ 300 Mo)

- `memory_limit = 32M` est posé dans `.user.ini` — ne JAMAIS mettre de `php_value`/`php_flag` dans `.htaccess` (erreur 500 si PHP n'est pas en mod_php). Assets locaux uniquement, pas de traitement d'images en mémoire, pas de chargement massif de données.

## Validation et déploiement

- Avant tout commit significatif : `bash scripts/validate.sh` (lint `php -l` de tous les PHP, détection de secrets committés, point d'entrée, `composer validate`). En local sans PHP, le lint est sauté mais tourne dans la CI.
- Push sur `main` → CI : job `validate` puis déploiement FTP automatique vers Infomaniak (exclut `vendor/`, `.github/`, `scripts/`, `*.md`, `.env*`). Les PR ne déploient pas. Voir `DEPLOY.md`.
- **Ne jamais committer** `config.local.php`, `.env*`, clés, `*.pem`/`*.key`, `*.sql` — `validate.sh` échoue sinon. La config locale se crée en copiant `config.example.php`.
- `.htaccess` bloque déjà l'accès web à `src/`, `templates/`, `tests/`, `scripts/`, `.github/` et aux dotfiles.

## Audioguide

- Fichiers `assets/audio/salle-<année>-<fr|en>-<adulte|enfant>.m4a` (AAC mono 32 kb/s), voix **Voxtral** (Mistral) générées à l'avance : Manon (FR), Sheila (EN). Le site ne fait aucun appel d'API : il sert ces fichiers statiques.
- `php scripts/audioguide.php` (macOS, voix `say`) ne régénère que les salles dont le texte a changé (empreintes dans `scripts/audioguide-empreintes.json`). **Ne pas lancer `--tout`** : cela remplacerait les 44 voix Voxtral par des voix macOS. Si un texte de `src/data.php` change, régénérer cette salle avec Voxtral pour garder des voix homogènes.

## Tests

- PHPUnit (`require-dev`) : `composer install` en local (dev uniquement), puis `vendor/bin/phpunit`. Plus de 100 tests dans `tests/`, lancés par la CI sur chaque PR et chaque push.
- `tests/IndexTest.php` exécute le **vrai `index.php`** : il doit garder `require_once` pour le bootstrap et **`return` (jamais `exit`)** après une redirection, sinon PHPUnit s'arrête. `tests/PagesTest.php` rend chaque page dans le vrai layout.
- `templates/` et `index.php` font partie de la couverture (`phpunit.xml` + `pcov.directory=.` dans la CI).

## Défi Toyota : usine logicielle (ne pas perdre de points)

- **`.github/workflows/appeler-tps-challenge.yml` ne doit JAMAIS être modifié** (fichier généré à l'inscription : toute modification = disqualification). Notre CI est `.github/workflows/ci-cd.yml`, elle peut évoluer.
- **`main` est protégée** : on passe toujours par une PR, fusionnable quand ses checks sont verts (dont `Validation du code` et `SonarCloud Code Analysis`). Quality Gate de la PR : **≥ 80 % de couverture sur le nouveau code**.
- **Aucune exclusion de fichiers à ajouter dans SonarCloud** (règle d'éligibilité). `sonar.coverage.exclusions=tests/**` reprend exactement l'exclusion imposée par la Quality Factory Toyota.
- La Quality Factory **ne lance pas PHPUnit** : elle lit le rapport **versionné** `coverage-artifacts/php/coverage.xml`. **Toute PR qui modifie du PHP mesuré (`src/`, `templates/`, `index.php`) doit inclure ce rapport régénéré**, avec PHP 8.3 + pcov : `bash scripts/coverage.sh`. Le **garde-fou** de la CI (`scripts/verifier-couverture.php`) bloque la PR sinon ; le rapport à jour est alors joint au run (artefact `coverage-a-jour`) : le télécharger et le committer.
- Score (`scoring/scoring.py` des organisateurs) : un Quality Gate rouge au dernier scan = −10, un dernier scan en régression = −5. Ne jamais provoquer d'échec volontaire pour gagner des points de résilience. Commits petits et réguliers toute la nuit (Heijunka).

## Conventions

- Projet et code en **français** (commentaires, templates, commits). Commits atomiques et réguliers (défi Toyota : ≥ 20 commits).
- Défi Eurotunnel : la traversée vit entièrement en session (`src/traversee.php`, constantes `TRAVERSEE_DUREE`/`TRAVERSEE_PALIER`) — ne pas y réintroduire de JS.

## Accessibilité (zéro JavaScript)

- **Jamais de « faux bouton »** : un `<label>` (ou un `<div>`) avec `role="button"` / `tabindex` est atteignable au clavier, mais Entrée/Espace n'y font rien sans script. Les contrôles clavier sont de vrais liens `<a>`, boutons de formulaire ou champs (`tests/AccessibiliteTest.php` le vérifie).
- **Fenêtres fermables sans JS** : c'est la case à cocher (`#traversee-fermer`) qui reçoit le focus, avec un `aria-label` ; les `<label for>` restent de simples zones cliquables à la souris (`aria-hidden` pour la croix).

## Rythme des commits et score Toyota (fin de nuit)

- Le malus « régression » (−5) tombe dès qu'un calcul du classement est inférieur au précédent. Une **heure qui commence par 1 ou 2 commits** fait baisser l'Heijunka : ouvrir chaque heure par une PR de 5 ou 6 vrais commits écrits dans l'heure, et ne fusionner les PR isolées qu'ensuite (un merge crée lui-même un commit daté de l'heure).
- **Ne jamais supprimer de runs GitHub Actions** pour influencer le calcul de la résilience (fenêtre de 100 runs : voir l'issue #139 des organisateurs).
