# AGENTS.md — Musée des réussites de l'Humanité 2006–2046 (Nuit de l'Info 2026)

Le README.md est la **spécification faisant autorité** (rédaction des 5 défis retenus). Ce fichier ne résume que les règles opérationnelles qu'un agent risque de transgresser.

## Règle d'or : 100 % PHP, zéro JavaScript

- Aucun JS, aucun framework, aucun Service Worker, aucun CDN, aucune requête externe. Interactions = liens/formulaires GET/POST + `$_SESSION` ; effets visuels (tremblement, mode sombre) = classes CSS + `keyframes` déclenchées par l'état PHP.
- `declare(strict_types=1);` en première ligne de **chaque** fichier PHP.
- Toujours échapper les sorties avec `e()` (`htmlspecialchars`), token CSRF (`csrf_token()`/`csrf_verifier()`) sur tout POST.

## Architecture et point d'entrée

- La **racine du dépôt est le docroot** (`/web/` chez Infomaniak). Point d'entrée unique : `index.php` à la racine, routage par `?page=accueil|musee|salle|quiz` (liste blanche) + `?id=<année>` (entier validé) pour la salle.
- Préférences visiteur via `preference()` (session) : `lang`, `theme`, `profil` (adulte/enfant), `texte` (normal/grand), `contraste` (normal/fort). Textes FR/EN avec `t()` (interface) et `champ()` (données) : ils suivent `langue()`, donc la langue forcée par la traversée.
- `src/` : logique (`bootstrap.php` = config/session/helpers, `i18n.php`, `data.php`, `audioguide.php`, `traversee.php`, `quiz.php`) ; `templates/` : vues rendues via `render()` dans `templates/layout.php` ; `assets/css/style.css` : 100 % local.
- **Pas d'autoload Composer à l'exécution** : `vendor/` n'est PAS déployé. `src/bootstrap.php` fait de simples `require` — ne rien baser sur `vendor/autoload.php` dans le code du site.

## Mémoire (défi Red Bull ≤ 300 Mo)

- `memory_limit = 32M` est posé dans `.user.ini` — ne JAMAIS mettre de `php_value`/`php_flag` dans `.htaccess` (erreur 500 si PHP n'est pas en mod_php). Assets locaux uniquement, pas de traitement d'images en mémoire, pas de chargement massif de données.

## Validation et déploiement

- Avant tout commit significatif : `bash scripts/validate.sh` (lint `php -l` de tous les PHP, détection de secrets committés, point d'entrée, `composer validate`). En local sans PHP, le lint est sauté mais tourne dans la CI.
- Push sur `main` → CI : job `validate` puis déploiement FTP automatique vers Infomaniak (exclut `vendor/`, `.github/`, `scripts/`, `*.md`, `.env*`). Les PR ne déploient pas. Voir `DEPLOY.md`.
- **Ne jamais committer** `config.local.php`, `.env*`, clés, `*.pem`/`*.key`, `*.sql` — `validate.sh` échoue sinon. La config locale se crée en copiant `config.example.php`.
- `.htaccess` bloque déjà l'accès web à `src/`, `templates/`, `tests/`, `scripts/`, `.github/` et aux dotfiles.

## Audioguide

- Fichiers `assets/audio/salle-<année>-<fr|en>-<adulte|enfant>.m4a` pré-générés sur macOS par `php scripts/audioguide.php` (voix `say`, zéro API). À relancer et committer après toute modification des textes de `src/data.php`.

## Tests

- PHPUnit est en `require-dev` (`composer.json`) mais le dossier `tests/` n'existe pas encore : `composer install` en local (dev uniquement), puis `vendor/bin/phpunit`.

## Conventions

- Projet et code en **français** (commentaires, templates, commits). Commits atomiques et réguliers (défi Toyota : ≥ 20 commits).
- Défi Eurotunnel : la traversée vit entièrement en session (`src/traversee.php`, constantes `TRAVERSEE_DUREE`/`TRAVERSEE_PALIER`) — ne pas y réintroduire de JS.
