# Musée des réussites de l'Humanité 2006–2046

Projet de la **Nuit de l'Info 2026** (20ème édition) : un musée en ligne qui retrace les grandes réussites de l'humanité de 2006 à 2046, salle par salle, artefact par artefact.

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

**Intégration dans le musée : « Casse-mémoire 2046 »**

- Mini-jeu de casse-briques où les briques sont des **souvenirs/artefacts du musée de 2046** que la balle détruit un par un (clin d'œil au thème : la mémoire qui se fissure).
- **100 % PHP, zéro JS** : l'état du jeu (grille de briques, position balle/raquette, score, vies) vit dans `$_SESSION` ; chaque action (gauche/droite/lancer) est un lien ou un petit formulaire GET/POST vers `index.php` qui met à jour l'état et réaffiche la grille rendue en HTML/CSS (divs colorées). Le mouvement est animé en CSS.
- Mécaniques : score, vies, niveaux de salles du musée, briques spéciales (bonus « restauration de souvenir »).
- Page dédiée + lien depuis l'accueil du musée.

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

**Éléments attendus (checklist)**

- [ ] Un **repository GitHub public**, actif dès l'inscription jusqu'à la clôture du défi.
- [ ] Le **fichier d'appel du workflow Toyota**, strictement conforme au template fourni (**3 lignes, non modifiable**) → `.github/workflows/`.
- [ ] Une **branche `main` protégée** : le merge est bloqué si le Quality Gate SonarCloud est rouge.
- [ ] Un **token SonarCloud** propre à l'équipe, stocké dans le secret GitHub `SONAR_TOKEN` (créé par le propriétaire du repo).
- [ ] L'**empreinte d'identité** générée à l'inscription, présente dans le fichier d'appel du workflow.
- [ ] **Minimum 20 commits** sur la nuit (trajectoire Kaizen visible).
- [ ] Un projet **testé et scanné** : tests avec rapport de couverture (pour du PHP : **PHPUnit + Clover/LCOV**).

**Mise en place concrète**

- Pousser ce dépôt local vers un repo GitHub public.
- Ajouter `sonar-project.properties` (clé projet, sources `src/`+`index.php`, tests `tests/`, rapport de couverture Clover).
- CI : PHPUnit (`vendor/bin/phpunit --coverage-clover=coverage.xml`) puis scan SonarCloud via le workflow 3 lignes fourni par Toyota.
- Branche `main` protégée avec check SonarCloud obligatoire.
- Convention de commits réguliers et atomiques toute la nuit (≥ 20), petites PR ou commits directs selon la protection choisie.

### 5. Prends tes ailes ! — Red Bull

**Énoncé.** Rendre l'application la plus légère possible : **tout le code doit utiliser au maximum 300 Mo de mémoire lorsque le site est visité**. Sont évaluées les techniques utilisées pour réduire l'utilisation mémoire.

**Techniques à mettre en œuvre (et à documenter)**

- **PHP** : `memory_limit` bas (ex. `32M`) + `opcache` activé ; aucun framework (le nôtre est déjà 100 % PHP natif) ; libération explicite (`unset`) ; **streaming/pagination** des données (jamais de chargement massif en mémoire) ; pas de traitement d'images en mémoire (pas de GD sur de gros fichiers) ; gzip des réponses (`.htaccess`).
- **Front** : assets 100 % auto-hébergés (aucun CDN), CSS minifié, SVG inline, images compressées + `loading="lazy"`, polices système, zéro JS donc zéro librairie JS.
- **Mesure** : en dev, logger `memory_get_peak_usage(true)` par page ; objectif affiché < 300 Mo au total (serveur + navigateur).

---

## Stack technique

- **PHP 8 uniquement** (zéro JS, zéro framework) : front controller, `strict_types`, PDO préparées, sessions, i18n FR/EN par tableaux PHP.
- HTML sémantique + CSS (thèmes clair/sombre, animations `keyframes`) rendus côté serveur.
- Hébergement mutualisé ; aucune dépendance externe en production.

## Structure du dépôt

La **racine du dépôt est le docroot** (`/web/` chez Infomaniak) : le workflow CI/CD envoie la racine telle quelle par FTP à chaque push sur `main` (voir `DEPLOY.md`).

```
├── index.php                # front controller (point d'entrée unique)
├── .htaccess                # blocage de src/, réécriture, gzip, en-têtes, memory_limit 32M
├── assets/css/style.css     # thèmes clair/sombre, animation « remous » (100 % local)
├── src/
│   ├── bootstrap.php        # config, session, helpers (e(), t(), render())
│   ├── i18n.php             # chaînes FR/EN (défi Eurotunnel)
│   └── data.php             # salles et artefacts du musée
├── templates/               # vues PHP (layout, accueil, musee, 404)
├── config.example.php       # modèle de configuration (config.local.php ignoré par git)
├── .github/workflows/
│   └── ci-cd.yml            # validate (lint PHP + contrôles) puis deploy FTP Infomaniak
├── scripts/validate.sh      # contrôles rejouables en local
├── tests/                   # tests PHPUnit + couverture (à ajouter avec le défi Toyota)
├── DEFIS.md                 # défis et sélection retenue
├── DEPLOY.md                # procédure de déploiement et secrets FTP
├── SujetNuitInfo2026.pdf    # sujet officiel
└── README.md
```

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
