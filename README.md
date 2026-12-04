# Musée des réussites de l'Humanité 2006–2046

Projet de la **Nuit de l'Info 2026** (20ème édition) : un musée en ligne qui retrace les grandes réussites de l'humanité de 2006 à 2046, salle par salle, artefact par artefact.

- **Site en ligne : https://nuit-info.gwenole.ch/**
- **Dépôt GitHub : https://github.com/Ccestmoi/NuitInfo2026**
- Sujet officiel : `SujetNuitInfo2026.pdf`
- Liste des 33 défis et sélection retenue : `DEFIS.md`
- Ce README contient les **spécifications détaillées des 5 défis choisis** : c'est le document de guidage pour l'équipe et pour l'IA pendant la nuit.

## Équipe et configuration

- **3 développeurs**
- **100 % navigateur** : zéro installation locale, tout se fait dans le navigateur et sur l'hébergement web mutualisé
- **Zéro appel API IA payant en production**

## Règle d'or : 100 % PHP

Le défi « Re-bienvenue au PHP » impose de développer le sujet national **uniquement en PHP** :

- **Aucun JavaScript**, aucun framework, aucun autre langage côté serveur ou client.
- Toute la logique (routage, jeu, quiz, traversée, i18n) est en PHP ; les états sont gardés en `$_SESSION`.
- Le HTML et le CSS sont générés/rendus côté serveur par PHP.
- Les effets visuels (tremblement d'écran, mode sombre, animations) sont faits **en CSS uniquement** (classes + `keyframes`), déclenchés par des états PHP.

## Les 5 défis choisis

| Défi | Partenaire | En une ligne |
| :--- | :--- | :--- |
| **Re-bienvenue au PHP** | UFA Schuman Dugny | Tout le site en PHP uniquement — zéro JS, zéro framework. |
| **Casse-site** | Capgemini | Un **casse-briques** « Casse-mémoire 2046 » dont les briques sont des souvenirs du musée. |
| **Défi Getlink Eurotunnel** | Getlink – Eurotunnel | Mode « **Traversée sous la Manche** » : l'app reste utilisable en connexion coupée/dégradée et réagit à 5 événements. |
| **Développez façon TPS** | Toyota Motor Manufacturing | **Usine logicielle** : CI SonarCloud, `main` protégée, ≥ 20 commits, tests + couverture. |
| **Prends tes ailes !** | Red Bull | **≤ 300 Mo de mémoire** consommée quand le site est visité. |

---

## Spécifications détaillées par défi (guidage IA)

> Toute implémentation doit suivre ces spécifications à la lettre. Les « Éléments attendus » et « Critères » sont ceux des fiches officielles des partenaires.

### 1. Re-bienvenue au PHP — UFA Schuman Dugny

**Énoncé.** Exit le JS, les frameworks et tout autre langage : développer le sujet national uniquement en PHP. PHP est multi-plateforme et s'interface avec tous les SGBD.

**À réaliser concrètement**

- Front controller unique `index.php` à la racine du dépôt, `declare(strict_types=1)` sur chaque fichier PHP.
- Architecture en couches : `src/` (bootstrap, i18n, données), `templates/` (vues), `assets/` (CSS, 100 % local).
- Sécurité : requêtes préparées PDO, échappement systématique des sorties (`htmlspecialchars`), protection CSRF sur les formulaires, sessions sécurisées.
- Gestion du musée : salles, artefacts 2006–2046, contributions des visiteurs.

### 2. Casse-site (version casse-briques) — Capgemini

**Énoncé.** Revisiter le célèbre casse-briques : les briques représentent des éléments du site, des données, ou ce que l'on veut. Fidélité aux codes du genre ou détournement complet, les deux sont permis. **Aucun contenu inapproprié ou offensant.** Présentation de 5 minutes devant au moins 2 examinateurs. Règle unique : « nous voulons casser quelque chose ».

**Éléments attendus.** Une solution déjà hébergée et intégrée au défi national. Jugé sur l'inventivité de la visualisation, le fonctionnement avec la source choisie et l'amusement global.

**Notre réalisation : « Casse-mémoire 2046 »** (`?page=casse`, lien dans le menu et sur l'accueil)

Les souvenirs du futur se fissurent : **chaque brique est une salle du musée**, avec son icône. Chaque brique cassée affiche « 💥 Souvenir effacé : *titre de la salle* (année) ». On casse la mémoire de 2007 à 2046… pendant que le musée, lui, la conserve.

**L'idée clé : un jeu de réflexes devenu un jeu d'anticipation.** Sans JavaScript, la balle ne peut pas bouger en continu : PHP ne s'exécute qu'au chargement d'une page. Nous avons donc conçu un **casse-briques au tour par tour** :

1. On place la raquette et on lance la balle à gauche ou à droite.
2. **PHP calcule tout le trajet de la balle d'un coup** : rebonds sur les murs, le plafond et les briques, briques cassées.
3. Le trajet est **animé en CSS**. PHP génère une animation `@keyframes` à partir des cases parcourues, et les briques se brisent au moment exact où la balle les touche.
4. La balle **s'arrête à mi-hauteur en redescendant**. Le joueur choisit la colonne de sa raquette, **3 colonnes au maximum par tour**, en anticipant les rebonds sur les murs. Raté = −1 vie.

**Règles**
- Terrain de 9 × 13 cases. **4 niveaux** de 2007 à 2046, avec une rangée de briques par salle (3 salles par niveau, 2 pour le dernier).
- 3 vies, 10 points par brique. Une brique **💎 « restauration de souvenir »** par niveau rend une vie (5 au maximum) et rapporte 50 points.
- Touchée sur un bord, la raquette renvoie la balle de ce côté. C'est ce qui permet de viser.

**Pour tous les publics**
- **Mode enfant** : une raquette de 5 cases au lieu de 3, et un marqueur qui montre où la balle va tomber.
- Français et anglais, contraste élevé, et animations désactivées si le système le demande (`prefers-reduced-motion`).
- **Sur téléphone**, tout le jeu tient sur un écran, et après chaque coup la page s'ouvre directement sur le jeu (ancre `#jeu`).

**Les détails qui font que ça marche**
- **Anti-boucle « aimant »** : une balle qui ne se déplace qu'en diagonale peut tourner indéfiniment sans toucher les dernières briques. Nos tests automatiques ont trouvé ce cas. Après 2 tours sans rien casser, les souvenirs restants « attirent » la balle : PHP essaie les 4 rebonds possibles et garde celui qui casse une brique le plus tôt.
- **Pas de triche avec F5** : chaque action redirige vers la page du jeu (code HTTP 303). Recharger la page ne rejoue donc pas le tour.
- **Une seule requête par coup**, et une partie de moins de 1 Ko en session (voir le défi Red Bull).
- **26 tests PHPUnit** dédiés, dont **un joueur automatique** qui joue des parties complètes, en mode adulte et enfant, avec plusieurs stratégies, et vérifie que **toute partie se termine**. D'autres tests affichent la page avec chaque événement possible.

Le code est dans `src/casse.php` pour la logique et `templates/casse.php` pour l'affichage, avec les tests dans `tests/CasseTest.php`.

### 3. Défi Getlink Eurotunnel — « Traversée sous la Manche »

**Énoncé.** La traversée sous la Manche dure ~35 minutes et la connexion peut être instable. Ajouter un mode « Traversée sous la Manche » : pendant quelques minutes, l'utilisateur continue à utiliser la solution malgré une connexion coupée ou fortement dégradée, et l'app réagit à des événements de traversée.

**Les 5 événements à implémenter** (déclenchés côté serveur, par chrono ou à chaque chargement pendant la traversée) :

| Événement | Réaction de l'interface |
| :--- | :--- |
| 🌊 Remous sous la Manche | L'écran tremble légèrement (classe CSS + animation `keyframes`, ex. `shake`) |
| 🌑 Passage dans le tunnel | Passage en **mode sombre** (classe `dark` sur `<body>`, thème CSS sombre) |
| 🇬🇧 Contrôle britannique | L'interface passe **en anglais** (tableaux de traduction `src/i18n.php`, langue en session) |
| 🇫🇷 Retour côté français | Retour **en français** |
| 🎲 Pause en famille | Proposition d'une **activité hors connexion** : quiz bilingue FR/EN 100 % serveur (PHP), jouable même avec une connexion très lente |

**Éléments attendus.** Fonctionnement en mode hors connexion ou fortement dégradé ; maintien des fonctionnalités essentielles du projet principal ; réaction de l'interface aux événements ; messages clairs et compréhension immédiate des changements d'état ; intégration cohérente avec le sujet ; expérience familiale et bilingue FR/EN.

**Critères d'évaluation.** Originalité et aspect ludique ; qualité du mode hors connexion/dégradé ; intérêt de l'activité familiale ; clarté des messages ; rapidité de compréhension ; intégration au projet principal.

**Intégration dans le musée**

- Bouton « Démarrer la traversée » sur l'accueil → flag `$_SESSION['traversee']` + heure de départ.
- Pendant la traversée : bannières explicites (« 🌊 Remous sous la Manche — le musée reste avec vous », etc.), le musée reste entièrement utilisable.
- **Contrainte 100 % PHP** : zéro JavaScript, zéro Service Worker (ce serait du JS). Le mode dégradé est donc : contenu **100 % auto-hébergé** (aucun CDN, aucune requête externe, assets locaux, polices système, cache HTTP `Cache-Control` sur les assets statiques via `.htaccess`) + toutes les pages essentielles rendues côté serveur avec données locales + quiz jouable en allers-retours serveur très légers + **mode « signal tunnel / bas débit »** en PHP (`?degrade=faible`) qui masque les éléments lourds (décor animé, audioguides audio). Voir la section jury ci-dessous.
- Fin de traversée → retour au mode normal avec message de bienvenue côté français.

## Défi Getlink – Eurotunnel : Mission sous la Manche

*Présentation courte, destinée au jury, des choix d'ergonomie, d'accessibilité et de gestion du mode dégradé. 100 % PHP + HTML + CSS/SVG, zéro JavaScript, zéro Service Worker, zéro dépendance externe (conforme à AGENTS.md).*

### Ergonomie & expérience familiale

- **Navigation « app-like »** : `@view-transition { navigation: auto; }` en tête de `style.css` — les clics (pastilles, réponses du jeu, CTA) font un **cross-fade natif** entre les pages, zéro JS.
- **Barre de traversée unique et unifiée** (`.traversee-bar`, dans le flux sous l'en-tête — jamais de recouvrement du contenu ni du pied de page) : état courant de la traversée, mode automatique « ~35 min » piloté en session PHP, **déclencheurs manuels des 5 événements** (`?traversee=remous|tunnel|controle|retour|pause`) pour la démonstration jury, réinitialisation, et bascule **« Mode signal tunnel (bas débit) »**.
- **Modale théâtrale centrée** pour `tunnel`, `controle`, `retour` et `pause` (fond sombre flouté `backdrop-filter: blur(8px)`, entrée `scale(0.94)→1` en `@keyframes`) avec **fermeture instantanée sans rechargement** grâce à une case à cocher CSS (`#traversee-fermer:checked + .traversee-modale`) reliée à un `<label>` croix ✕ et au fond cliquable — zéro JS.
- **Cinématiques pures CSS + SVG inline** (déclenchées par `@keyframes` au chargement, zéro JS) : à l'événement `tunnel`, scène moderniste Soleil → Lune (coucher géométrique, croissant, étoiles, fenêtres qui s'allument en ambre) en 16/9 avec le train **LeShuttle plongeant dans le portail du tunnel** et traits de lumière rythmant le trajet sous la Manche, plus « Passer la scène » (fermeture instantanée) / « Continuer → » et `body.dark` ; à `remous`, **overlay de vagues géométriques** fixe en bas du viewport, non bloquant (`pointer-events: none`), qui fond tout seul après ~3,8 s, plus une légère houle de la barre ; à `controle` / `retour`, grande **tuile-poster de contrôle frontalier** (ruban UK/FR, hublot, **tampon passeport qui s'abat en CSS** `scale(2.1)→1`) avec CTA serveur qui bascule la langue FR ↔ EN en session PHP.
- **« Défi Famille sous la Manche » 100 % serveur** (`src/jeu.php`, état en `$_SESSION`) : à l'événement « pause en famille », la modale affiche **3 questions rapides une par une** (bilingues FR/EN, par ex. « La Manche » → *English Channel*, 35 min, Calais ↔ Folkestone) avec **3 grosses pastilles-réponses tactiles** par lien GET whitelisté (`?jeu_rep=0|1|2`) : feedback « Bravo ! » / « Presque ! » qui poppe en CSS, puis carte finale avec le **score (ex. 🏆 3/3 — Équipage prêt pour la Manche !)** et un bouton « Rejouer » (`?jeu=reset`). L'état de la traversée et du jeu persistent en session : la modale reste ouverte tant que l'événement est actif, sur toutes les pages.

### Accessibilité

- Contraste **WCAG AA** sur les thèmes clair et sombre (variables CSS dédiées + thème contraste élevé).
- **Navigation 100 % clavier** et 100 % liens/formulaires : `Tab`, Entrée/Espace sur les liens et `<details>` natifs, `:focus-visible` net, lien d'évitement, aucun piège de focus (aucun JS).
- **Fermer la fenêtre de la traversée au clavier** : Tab jusqu'à la case « Fermer » (le cadre de focus s'affiche sur la croix ✕), puis Espace. C'est la case à cocher elle-même, nommée pour les lecteurs d'écran, qui ferme la fenêtre : un `<label>` n'est pas activable au clavier sans JavaScript (`tests/AccessibiliteTest.php`).
- Attributs **`role="status"`** sur l'état de traversée (remous) et le feedback du Défi Famille (« Bravo ! » / « Presque ! »).
- **`prefers-reduced-motion`** strictement respecté : scène du tunnel affichée en **affiche statique** (état nuit), tampon instantané, plus de tremblement ni d'ondulation.
- **Interface bilingue FR/EN** immédiate par rechargement serveur (`?lang=fr|en`, tables `src/i18n.php`, langue aussi forcée par la traversée : contrôle britannique → anglais, retour → français).

### Gestion du mode hors connexion / dégradé

- **Zéro requête externe, 100 % auto-hébergé** : aucun CDN, aucune police externe, SVG inline, assets locaux uniquement. Le site fonctionne **entièrement sans aucune connexion externe** dès le premier chargement (aucun cache navigateur requis), et le quiz de la traversée reste jouable en allers-retours serveur ultra-légers.
- **Pages ultra-légères** (défi Red Bull) + **`Cache-Control: public, max-age=86400`** posé par `.htaccess` sur les assets statiques (CSS, SVG, images, `.m4a`) pour limiter les re-téléchargements en connexion instable.
- **Mode « signal tunnel / bas débit »** (`?degrade=faible`, session PHP) : bandeau d'information, décor animé/fond masqués, audioguides audio retirés des salles (la transcription textuelle suffit), animations neutralisées — le musée reste rapide, lisible et pleinement utilisable.
- **Traversée 100 % en `$_SESSION`** (`src/traversee.php`) : les 5 événements sont déclenchés par chrono serveur ou manuellement, la langue est forcée côté serveur, et l'état du mini-jeu familial (`src/jeu.php`) persiste entre toutes les pages.

### 4. Développez façon TPS — Toyota Motor Manufacturing

**Énoncé.** Construire son usine logicielle façon Toyota Production System : Quality Gate vert, tests, couverture, commits réguliers, trajectoire d'amélioration continue (Kaizen). La chaîne CI scanne qualité, sécurité, dépendances ; leaderboard mis à jour toutes les 15 minutes.

**Conditions d'éligibilité : toutes remplies**

- [x] Repository GitHub **public** (`Ccestmoi/NuitInfo2026`).
- [x] **Fichier d'appel Toyota** (`.github/workflows/appeler-tps-challenge.yml`) **inchangé depuis l'inscription**, avec l'empreinte d'identité. La Quality Factory le confirme à chaque scan : « Fichier d'appel conforme ✔ ».
- [x] **Branche `main` protégée** : tout passe par une pull request, fusionnable seulement quand ses vérifications sont vertes.
- [x] **Token SonarCloud** propre à l'équipe, dans le secret `SONAR_TOKEN`.
- [x] **Aucune exclusion de fichiers ajoutée** dans SonarCloud. La seule ligne, `sonar.coverage.exclusions=tests/**`, reprend exactement l'exclusion que la Quality Factory impose elle-même.
- [x] **Bien plus de 20 commits** : 138 commits sur `main` depuis midi, via 30 pull requests (au 4 décembre, 5 h).

**Résultat** au classement du 4 décembre à 0 h 56 : **1ʳᵉ place, 93,92 points**. Le détail : qualité 60/60 (Quality Gate vert, maintenabilité A, sécurité A, couverture 79,6 %, dépendances sans vulnérabilité), pente 20/20, résilience 5/10, Heijunka 8,92/10. Il n'y a **aucune dette technique** : 0 code smell.

**Ce que nous avons appris sur le barème pendant la nuit**
- **Le malus « régression » (−5)** compare les deux derniers calculs du classement. Une heure qui commence avec un seul commit fait baisser l'Heijunka, et suffit à le déclencher. Depuis 3 h, chaque heure s'ouvre donc par un lot de vrais commits.
- **La résilience baisse quand l'équipe travaille.** Le calcul ne lit que les 100 dernières exécutions de GitHub Actions, tous workflows confondus. Notre propre CI (validation, déploiement, pull requests) pousse nos anciens runs Toyota hors de cette fenêtre, et leurs redressements ne sont plus comptés : la résilience est passée de 5 à 2,5 sans aucun nouveau run rouge. Nous l'avons signalé aux organisateurs ([issue #139](https://github.com/Haingue/nuitdelinfo2026/issues/139)), sans rien supprimer ni modifier pour influencer le score.
- Score au classement de 4 h 19 : 91,86 points (13ᵉ sur 57), avec une couverture de 96,1 %.

#### Notre usine logicielle

Chaque modification suit la même chaîne. Aucune ne va directement sur `main`.

```
branche → pull request → CI « Validation du code »        → SonarCloud (PR)       → fusion → déploiement
                          lint PHP, secrets, 102 tests,      Quality Gate :                     + scan de la
                          couverture, garde-fou              ≥ 80 % de couverture               Quality Factory
                                                              sur le nouveau code                Toyota
```

**Jidoka : la ligne s'arrête au premier défaut**
- `scripts/validate.sh` refuse un fichier PHP invalide ou un secret commité (`.env`, clés, `config.local.php`…).
- **102 tests PHPUnit**, répartis dans 12 fichiers, tournent sur chaque pull request. `IndexTest` exécute le vrai `index.php` comme une requête HTTP, et `PagesTest` affiche chaque page dans le vrai layout. Un joueur automatique joue des parties complètes de Casse-mémoire.
- Le Quality Gate SonarCloud est **bloquant** : une PR qui le fait passer au rouge ne peut pas être fusionnée.
- Notre seul rouge de la nuit (19 h 46 → 20 h 56, « Security Rating on New Code ») a été corrigé à la source : cookie de session `secure`, et actions GitHub épinglées par empreinte SHA.

**Poka-yoke : empêcher le défaut d'entrer**
- La Quality Factory ne lance pas PHPUnit. Elle lit **le rapport de couverture versionné** `coverage-artifacts/php/coverage.xml`. Si quelqu'un oubliait de le régénérer après une modification de PHP, le nouveau code serait compté comme non testé, et le Quality Gate passerait au rouge.
- **Notre garde-fou** (`scripts/verifier-couverture.php`, logique dans `src/couverture.php`, testée à 100 %) compare, sur chaque PR, ce rapport versionné avec un rapport frais. S'ils diffèrent, la PR est bloquée, et le rapport à jour est joint au run, prêt à être téléchargé.
- Le fichier d'appel Toyota est protégé par une règle écrite dans `AGENTS.md`, que lisent les assistants IA de l'équipe.

**Kaizen : progresser à chaque itération**
- **La couverture est passée de 0 % à 79,6 % pendant la nuit.** Nous avons d'abord fourni le rapport PHP à la Quality Factory. Puis nous avons découvert que `pcov` ne mesurait que `src/` : les templates et `index.php` étaient comptés à 0 % même quand les tests les exécutaient. Nous l'avons corrigé avec `pcov.directory=.`, et nous avons rendu `index.php` testable.
- **Chaque bug trouvé en production a reçu son test de non-régression.** Par exemple, la page blanche du Casse-mémoire est désormais couverte par un test qui affiche la page avec chaque type d'événement.
- **Les tests trouvent de vrais bugs avant les visiteurs** : le joueur automatique a révélé une boucle infinie possible dans le Casse-mémoire, corrigée avant la mise en ligne.

**Heijunka : un rythme régulier**
- Nous faisons de petites pull requests, une par sujet, fusionnées dès qu'elles sont vertes, tout au long de la nuit plutôt qu'en rafale finale.
- Prévu en fin de nuit : gel du code (documentation uniquement), pour éviter un dernier scan en régression ou un Quality Gate rouge à la livraison.

### 5. Prends tes ailes ! — Red Bull

**Énoncé.** Rendre l'application la plus légère possible : **tout le code doit utiliser au maximum 300 Mo de mémoire lorsque le site est visité**. Sont évaluées les techniques utilisées pour réduire l'utilisation mémoire.

**Résultat : environ 115 Mo au total pendant la visite, dont moins de 1 Mo pour PHP. L'objectif est de 300 Mo.**

#### Mesures (4 décembre 2026, site en ligne `nuit-info.gwenole.ch`)

| Page | Mémoire PHP (pic) | HTML transféré (gzip) | Onglet Chrome |
| :--- | ---: | ---: | ---: |
| Accueil | 0,71 Mo | 2,7 Ko | 109 Mo |
| Le musée | 0,71 Mo | 2,4 Ko | 116 Mo |
| Une salle (2038) | 0,71 Mo | 2,1 Ko | 108 Mo |
| Quiz | 0,74 Mo | 1,7 Ko | 109 Mo |
| Casse-mémoire | 0,79 Mo | 2,5 Ko | 114 Mo |
| *Onglet vide (`about:blank`), pour comparer* | — | — | *92 Mo* |

- **Serveur** : `memory_get_peak_usage()` mesuré en exécutant le vrai `index.php` page par page (PHP 8.3). La mémoire réservée par PHP au système (`memory_get_peak_usage(true)`) est de **2 Mo** pour chaque page.
- **Navigateur** : mémoire résidente du processus de l'onglet dans Chrome *headless* (macOS, fenêtre 390 × 844). Un onglet vide consomme déjà 92 Mo ; **le site n'ajoute donc qu'environ 16 à 24 Mo**. Ce chiffre surestime un peu la réalité, car la mémoire résidente inclut des bibliothèques partagées avec les autres processus.
- **Feuille de style** : 39,7 Ko, soit **9,6 Ko transférés** une fois compressée. Elle est téléchargée une seule fois puis gardée en cache.
- **Casse-mémoire** : 30 tours de jeu simulés gardent un pic de **0,67 Mo**. La partie stockée en session pèse **0,9 Ko**.

#### Nouvelles mesures (4 décembre, 4 h 15), après l'arrivée de la traversée et du Casse-mémoire

| Page | Mémoire PHP (pic) | HTML transféré (gzip) | Onglet Chrome |
| :--- | ---: | ---: | ---: |
| Accueil, musée, salle, quiz | 0,81 Mo | 1,9 à 2,9 Ko | — |
| Casse-mémoire | 0,85 Mo | 2,6 Ko | 139 Mo |
| Traversée, étape « tunnel » (cinématique SVG) | 0,81 Mo | 5,1 Ko | 122 Mo |
| *Onglet vide, pour comparer* | — | — | *93 Mo* |

La page la plus riche (la cinématique du tunnel, entièrement en SVG et CSS) reste sous **5,1 Ko transférés**. La feuille de style a grossi avec la traversée (15,2 Ko compressés), mais elle n'est téléchargée qu'une fois grâce au cache. Le total reste **très loin des 300 Mo**.

#### Ce qui garde le site léger

**Côté serveur (PHP)**
- **`memory_limit = 32M`** dans `.user.ini`. C'est un plafond environ 9 fois plus bas que l'objectif du défi : une page qui consommerait trop serait arrêtée tout de suite au lieu de grossir. On utilise `.user.ini`, et non `php_value` dans `.htaccess`, qui provoque une erreur 500 hors mod_php.
- **Aucun framework et aucune dépendance à l'exécution.** On fait de simples `require` de quelques fichiers de `src/`, et `vendor/` (PHPUnit) n'est pas déployé. PHP ne charge que le code de la page demandée.
- **Données en tableaux PHP statiques** (11 salles, 21 artefacts). Il n'y a pas de base de données, pas de connexion à ouvrir, et rien de lourd à charger en mémoire.
- **Aucun traitement d'image ou de son pendant la visite.** Les fichiers audio sont générés une fois pour toutes, avant le déploiement (`scripts/audioguide.php`). Le serveur ne fait que les envoyer.
- **Sessions minuscules.** La partie de Casse-mémoire pèse moins de 1 Ko. Le trajet de la balle n'est gardé que le temps d'une seule animation, puis effacé.
- **Réponses compressées en gzip** (`mod_deflate` dans `.htaccess`). Le HTML est réduit d'environ 70 % (par exemple 10,8 Ko → 2,7 Ko pour l'accueil).

**Côté navigateur**
- **Zéro JavaScript** (défi PHP) : aucun fichier `.js`, aucune balise `<script>`. Le navigateur n'a donc aucun moteur JS à faire travailler, aucune librairie à charger et aucune fuite mémoire JS possible.
- **2 requêtes par page** : le HTML et la feuille de style. L'icône est intégrée dans la page (URI `data:`). Il n'y a aucune ressource externe : pas de CDN, pas de Google Fonts, pas de traceur.
- **Aucune image bitmap** (aucune balise `<img>`). Les illustrations sont en **SVG intégré** et les icônes sont des emojis. Ce ne sont que du texte, donc rien à décoder en mémoire.
- **Polices système** : aucun `@font-face`, donc aucune police à télécharger ni à garder en mémoire.
- **Audioguide en `preload="none"`** : les 44 fichiers (6,2 Mo au total, 144 Ko en moyenne) ne sont **jamais téléchargés tant qu'on n'appuie pas sur lecture**, et seul celui de la salle affichée peut l'être. Ils sont encodés en AAC mono 32 kb/s.
- **Animations en CSS** (`@keyframes`) : le trajet de la balle du Casse-mémoire, le tremblement de la traversée et les briques qui se brisent sont gérés par le moteur de rendu, sans aucun script.
- **Casse-mémoire au tour par tour** : **une seule requête par coup**. PHP calcule tout le trajet de la balle d'un coup, et le CSS l'anime. Nous avons écarté un rafraîchissement automatique toutes les 0,3 s (`<meta refresh>`), qui aurait fait recharger la page des centaines de fois par partie.
- **CSS versionné** (`style.css?v=<date>`) : le navigateur réutilise sa copie en cache d'une page à l'autre, et ne la retélécharge qu'après un déploiement.

#### Pistes non retenues, et pourquoi
- **Minifier le CSS** : on gagnerait quelques Ko seulement, puisque gzip ramène déjà le fichier à 9,6 Ko. Nous avons préféré garder un CSS lisible, que toute l'équipe peut modifier pendant la nuit.
- **OPcache** : il dépend de la configuration de l'hébergeur, et nous ne l'avons pas vérifié chez Infomaniak. Les chiffres ci-dessus ne comptent pas dessus.
- **En-têtes de cache** : maintenant en place. `.htaccess` envoie `Cache-Control: public, max-age=86400` sur le CSS, les images et l'audio. Comme le CSS est versionné (`?v=`), on pourrait allonger cette durée ; nous gardons un jour par prudence.

---

## Accessibilité et publics

Le sujet demande un musée « **ouvert à toutes et tous, accessible au plus grand nombre** ». Tout ce qui suit fonctionne **sans JavaScript**, avec des liens, des formulaires, des sessions PHP et du CSS. Les réglages sont regroupés dans le menu **⚙️ Réglages d'affichage**, et ils restent sur la page affichée.

### Enfants et adultes
- **Mode enfant** : grandes icônes, phrases courtes et simples, texte plus gros, cartes arrondies. Au Casse-mémoire, la raquette est plus large et un marqueur montre où la balle va tomber.
- **Mode adulte** : sous chaque artefact, un bloc « En savoir plus » donne des détails, des dates et des noms. Il s'ouvre avec `<details>`, sans script.
- **Chaque artefact est écrit deux fois**, en version enfant et en version adulte, et dans les deux langues.

### Écouter plutôt que lire : l'audioguide 🎧
- Chaque salle a son **audioguide**, en français et en anglais, en version enfant et en version adulte. Cela fait **44 fichiers**, lus avec la balise HTML `<audio>`.
- **Le texte lu est celui affiché sur la page** : il sert de **transcription** pour les personnes sourdes ou malentendantes.
- Les voix sont **générées à l'avance**, avec la synthèse vocale **Voxtral** (Mistral) : Manon en français, Sheila en anglais. Le site, lui, n'appelle **aucune API** : il sert des fichiers audio statiques, et rien n'est téléchargé tant qu'on n'appuie pas sur lecture.

### Voir confortablement
- **Texte agrandi** : tout le site grandit de 25 %, puisque toutes les tailles sont exprimées en `rem`.
- **Contraste élevé** : fond noir, texte blanc, liens jaunes toujours soulignés, bordures épaisses. Ce réglage l'emporte sur le thème clair ou sombre, et le Casse-mémoire le suit aussi.
- **Mode sombre**, et **mouvement réduit** : si le système le demande (`prefers-reduced-motion`), les animations décoratives et celles du jeu sont coupées. Pendant la traversée, le tremblement de la page et les cinématiques s'arrêtent aussi, et les cartes de la traversée restent lisibles en contraste élevé.
- **Sur téléphone**, un menu hamburger permet de garder un en-tête sur une seule ligne. Le jeu tient sur un seul écran.

### Clavier, lecteurs d'écran et langues
- Le premier appui sur Tab fait apparaître un **lien « Aller au contenu »**. Ensuite, le **focus clavier reste toujours bien visible**, et tout se fait avec des liens et des boutons natifs, sans élément cliquable « maison ».
- **Pour les lecteurs d'écran** : la page courante est marquée avec `aria-current="page"`, les menus et les groupes ont des libellés ARIA traduits, et le score du jeu comme la bannière de traversée sont annoncés avec `role="status"`. Les icônes décoratives sont masquées aux lecteurs d'écran.
- **Le site existe en français et en anglais.** L'attribut `lang` de la page suit la langue choisie, et le lien « English » / « Français » porte sa propre langue, pour être prononcé correctement.
- **Le contenu parle aussi d'accessibilité** : la salle 2027, « Le traducteur universel », présente la traduction de la langue des signes.

## Stack technique

- **PHP 8 uniquement** (zéro JS, zéro framework) : front controller, `strict_types`, PDO préparées, sessions, i18n FR/EN par tableaux PHP.
- HTML sémantique + CSS (thèmes clair/sombre, animations `keyframes`) rendus côté serveur.
- Hébergement mutualisé ; aucune dépendance externe en production.

## Structure du dépôt

La **racine du dépôt est le docroot** (`/web/` chez Infomaniak) : le workflow CI/CD envoie la racine telle quelle par FTP à chaque push sur `main` (voir `DEPLOY.md`).

```
├── index.php                # front controller : routage, préférences, redirection du Casse-mémoire
├── .htaccess                # blocage de src/ et templates/, réécriture, gzip, type MIME audio
├── .user.ini                # memory_limit = 32M (défi Red Bull)
├── assets/
│   ├── css/style.css        # design, thèmes clair/sombre/contraste, téléphone (100 % local)
│   └── audio/               # 44 audioguides .m4a (salle × FR/EN × enfant/adulte)
├── src/
│   ├── bootstrap.php        # config, session, helpers (e(), t(), champ(), preference(), render())
│   ├── i18n.php             # chaînes de l'interface FR/EN
│   ├── data.php             # 11 salles et 21 artefacts (textes enfant/adulte, FR/EN)
│   ├── navigation.php       # liens du menu et des réglages, CSS versionné
│   ├── audioguide.php       # texte lu et fichier audio de chaque salle
│   ├── casse.php            # Casse-mémoire 2046 (défi Capgemini)
│   ├── traversee.php        # traversée sous la Manche : 5 étapes, mode dégradé (défi Eurotunnel)
│   ├── jeu.php              # Défi Famille sous la Manche : 3 questions, 100 % session
│   ├── quiz.php             # quiz bilingue de la traversée
│   └── couverture.php       # garde-fou CI (jamais chargé par le site)
├── templates/               # vues : layout, accueil, musee, salle, casse, quiz, scene-tunnel, 404
├── config.example.php       # modèle de configuration (config.local.php ignoré par git)
├── .github/workflows/
│   ├── ci-cd.yml            # notre CI : validation + tests + garde-fou, SonarCloud (PR), déploiement FTP
│   └── appeler-tps-challenge.yml  # fichier d'appel Toyota — NE JAMAIS MODIFIER
├── scripts/
│   ├── validate.sh          # lint PHP, secrets commités, point d'entrée
│   ├── coverage.sh          # rapport de couverture Clover (PHP 8.3 + pcov)
│   ├── verifier-couverture.php  # garde-fou : rapport versionné à jour ?
│   └── audioguide.php       # régénère un audioguide si son texte change (voix macOS `say`, en secours)
├── coverage-artifacts/php/coverage.xml  # couverture lue par la Quality Factory Toyota
├── tests/                   # 100+ tests PHPUnit (dont IndexTest : le vrai index.php)
├── phpunit.xml, sonar-project.properties, composer.json
├── AGENTS.md                # règles pour les assistants IA de l'équipe
├── DEFIS.md                 # défis et sélection retenue
├── DEPLOY.md                # procédure de déploiement et secrets FTP
├── SujetNuitInfo2026.pdf    # sujet officiel
└── README.md
```

## Comment tester (pour le jury)

Le site est en ligne : **https://nuit-info.gwenole.ch/**. Les réglages (langue, mode enfant, contraste…) restent mémorisés pendant la visite. Pour revenir en arrière, il suffit d'utiliser le menu **⚙️ Réglages d'affichage**.

### Le musée en 2 minutes
- [Accueil](https://nuit-info.gwenole.ch/?page=accueil), puis [Le musée](https://nuit-info.gwenole.ch/?page=musee) : 11 salles, de 2007 à 2046.
- [Une salle du futur : 2027, le traducteur universel](https://nuit-info.gwenole.ch/?page=salle&id=2027) : ses artefacts, « En savoir plus », et l'audioguide 🎧.
- [La même salle en mode enfant](https://nuit-info.gwenole.ch/?page=salle&id=2027&profil=enfant) : grandes icônes, phrases simples, audioguide enfant.
- [Une salle en anglais](https://nuit-info.gwenole.ch/?page=salle&id=2016&lang=en) : interface, contenus et audioguide.

### Les défis en action
- **Capgemini** : [le Casse-mémoire 2046](https://nuit-info.gwenole.ch/?page=casse). Placez la raquette, lancez la balle, puis anticipez les rebonds : tout le trajet est calculé en PHP et animé en CSS. En mode enfant, un marqueur montre où la balle va tomber.
- **Getlink Eurotunnel** : [démarrer la traversée sous la Manche](https://nuit-info.gwenole.ch/?page=accueil&traversee=start). Les étapes s'enchaînent : remous (l'écran tremble), tunnel (mode sombre), contrôle britannique (tout passe en anglais), retour côté français, puis pause en famille avec le [quiz](https://nuit-info.gwenole.ch/?page=quiz). Pour aller directement à une étape : [tunnel](https://nuit-info.gwenole.ch/?page=accueil&traversee=tunnel), [contrôle britannique](https://nuit-info.gwenole.ch/?page=accueil&traversee=controle), [pause en famille](https://nuit-info.gwenole.ch/?page=accueil&traversee=pause). Le [mode « signal tunnel »](https://nuit-info.gwenole.ch/?page=accueil&degrade=faible) simule une connexion faible. Pour finir, [terminer la traversée](https://nuit-info.gwenole.ch/?page=accueil&traversee=reset).
- **Re-bienvenue au PHP** : tout ce qui précède fonctionne **sans JavaScript**. Vous pouvez le désactiver dans votre navigateur : rien ne change.

### Accessibilité
- [Contraste élevé](https://nuit-info.gwenole.ch/?page=accueil&contraste=fort) et [texte agrandi](https://nuit-info.gwenole.ch/?page=accueil&texte=grand).
- **Au clavier** : appuyez sur Tab dès l'arrivée pour voir le lien « Aller au contenu », puis naviguez partout avec Tab et Entrée.
- **Sur téléphone** : le menu ☰, et le Casse-mémoire qui tient sur un seul écran.

### Qualité et mesures
- **Toyota** : [le classement en direct](https://haingue.github.io/nuitdelinfo2026/) (équipe « PROS ») et les vérifications de chaque pull request dans l'onglet *Actions* du dépôt.
- **Red Bull** : les mesures de mémoire sont dans la section « Prends tes ailes ! » ci-dessus.

## Mise en route

Aucune installation locale : on édite, on commit, on push sur `main` → le workflow CI/CD valide le code (lint PHP, secrets) puis le déploie par FTP sur l'hébergement Infomaniak (voir `DEPLOY.md`).

1. Côté serveur, copier `config.example.php` en `config.local.php` avec les vrais identifiants. `config.local.php` est ignoré par git et exclu du déploiement FTP.
2. Le docroot de l'hébergement pointe sur la racine du dépôt (`/web/`) : `index.php` à la racine est la page d'accueil.
3. Pousser sur `main` et ouvrir le site : l'accueil du musée s'affiche.

## Conventions de code

- PHP 8 strict, typage fort, gestion d'erreurs explicite, un seul point d'entrée (`index.php` à la racine).
- **Zéro JavaScript** (défi PHP) : interactions par liens/formulaires GET/POST + `$_SESSION`, effets visuels en CSS.
- Requêtes SQL préparées, sorties échappées, CSRF sur les formulaires — qualité TPS.
- Assets locaux uniquement, pages légères — défi Red Bull (≤ 300 Mo).
- Zéro secret dans le dépôt : `.env`, `config.local.php`, clés et mots de passe ignorés par git.
- Commits atomiques et réguliers toute la nuit (≥ 20) — défi Toyota.

## Liens utiles

- [nuitdelinfo.com](https://www.nuitdelinfo.com) — règlement et portail d'inscription
- [nuitdelinfo.com/defis](https://www.nuitdelinfo.com/defis) — les 33 défis officiels
