# Défis — La Nuit de l'Info 2026 (20ème édition)

* **Source :** [nuitdelinfo.com/defis](https://www.nuitdelinfo.com/defis)
* **Règle :** 5 défis maximum sélectionnables par équipe.
* **Configuration de l'équipe :** 3 développeurs · 100 % navigateur / hébergement web (PHP/HTML/CSS/JS, zéro installation locale, zéro appel API IA payant en production).

---

## 1. Liste complète des 33 défis

| # | Défi | Partenaire | Thématiques | Ce qu'il faut faire concrètement | Faisabilité (Notre config) |
| :- | :--- | :--- | :--- | :--- | :--- |
| 1 | **All in sur l'expérience utilisateur** | CGI | Ergonomie, accessibilité | Concevoir une interface inclusive : contrastes élevés, navigation 100 % clavier, tailles de police adaptatives, attributs ARIA, parcours fluide. | 🟢 Très haute |
| 2 | **Casse-site** | Capgemini | Fun | Intégrer un mode caché ou une mécanique ludique permettant de « détruire », saboter ou disloquer l'interface du site en JavaScript. | 🟢 Très haute |
| 3 | **Conforme by design** | IUT de Bayonne | Droit du numérique, RGPD, traceurs | Implémenter une vraie gestion du consentement, zéro traceur/cookie tiers abusif, mentions légales et politique de confidentialité propres. | 🟢 Très haute |
| 4 | **Copilote Responsable** | École Polytechnique de Sousse | Intelligence Artificielle | Intégrer un assistant IA éthique, transparent sur ses limites/sources et sobre dans son fonctionnement. | 🟡 Moyenne *(éviter API payante)* |
| 5 | **Ctrl+Alt+Lab** | myDiL Lille | IoT, jumeau numérique, temps réel | Simuler un objet connecté (capteurs virtuels) avec un tableau de bord affichant ses données télémétriques en temps réel (AJAX/polling PHP). | 🟡 Moyenne |
| 6 | **curl-moi ça** | Othila Academy | Terminal, HTTP, backend | Rendre une partie de l'application ou un parcours/jeu utilisable directement via des requêtes `curl` en ligne de commande (détection du `User-Agent`). | 🟡 Moyenne |
| 7 | **Cyber Escape Challenge** | Aman Technologies | Cybersécurité, dev web | Créer un mini escape game orienté cybersécurité (énigmes, inspection de code source, en-têtes HTTP, failles simulées) intégré au site. | 🟡 Moyenne |
| 8 | **Data Detective** | BGH Experts & Conseils | Qualité des données, traçabilité | Vérifier la cohérence des données affichées/saisies, détecter les anomalies et tracer l'origine des calculs ou décisions. | 🟡 Moyenne |
| 9 | **Débranchez le serveur!** | AXOPEN | Peer-2-Peer, éco-conception | Permettre un échange de données directement entre navigateurs clients (WebRTC / P2P) sans solliciter le serveur. | 🔴 Faible *(signalisation bloquée sur mutualisé)* |
| 10 | **Dédale emagresal of ze night** | Lasergame-Evolution | Gamification | Ajouter une mécanique de labyrinthe, de parcours gamifié ou de score/badges dans l'application. | 🟡 Moyenne |
| 11 | **Défi Getlink Eurotunnel** | Getlink - Eurotunnel | Résilience et UX | Garantir que l'application reste fonctionnelle et rassurante en mode dégradé (perte de réseau, mode hors-ligne via `localStorage` / Service Worker). | 🟡 Moyenne |
| 12 | **Des designs pro dans votre appli, sans designer** | Brandak | Identité visuelle, design | Produire une charte graphique soignée, cohérente et professionnelle (typographie, palette, composants UI). | 🟢 Très haute |
| 13 | **Description Produit Caméléon** | Decathlon Digital | Développement et sport | Générer ou adapter dynamiquement des descriptions/fiches selon le profil ou le contexte de l'utilisateur. | 🟢 Très haute |
| 14 | **Développez façon TPS** | Toyota Motor Manufacturing | Sécurité, qualité, kaizen | Appliquer une démarche qualité visible (anti-erreurs / Poka-Yoke sur les formulaires, amélioration continue, code propre et sécurisé). | 🟡 Moyenne |
| 15 | **DocAgent** | Quicky Prime | IA, LLM, RAG, Agentic AI | Concevoir un système multi-agents capable d'éditer, structurer ou enrichir des documents via LLM/RAG. | 🔴 Faible *(hors budget API / infra)* |
| 16 | **Faire revenir une mascotte d'antan** | CESI Arras | Ergonomie du web | Intégrer un compagnon interactif rétro (façon Clippy) qui guide, anime ou commente la navigation de l'utilisateur. | 🟢 Très haute |
| 17 | **Frugal AI Challenge 2026** | Univ. de Nouakchott | IA frugale, multilinguisme, Offline-First | Proposer une assistance légère, multilingue et pensée pour fonctionner avec très peu de bande passante ou hors-ligne. | 🟡 Moyenne |
| 18 | **GreenSkill** | Salvia Développement | Éco-conception | Réduire l'empreinte numérique du site (poids des pages minimal, zéro dépendance lourde, mode sombre/éco, SVG inline). | 🟢 Très haute |
| 19 | **IA qu'à demander 🙋** | Cyberg | IA, interopérabilité, API, MCP | Connecter un LLM à des outils ou données externes via des API structurées ou le protocole MCP (*Model Context Protocol*). | 🔴 Faible *(hors budget API)* |
| 20 | **Info ou intox ?** | A2TS Sousse | Maths, IA, esprit critique | Intégrer un module de vérification/fact-checking mathématique ou logique face aux fausses informations ou hallucinations. | 🟡 Moyenne |
| 21 | **Jour 1 → Dernier jour** | FläktGroup | Ergonomie / Accessibilité | Assurer une courbe d'apprentissage fluide : prise en main immédiate pour un débutant et efficacité/raccourcis pour un expert. | 🟢 Très haute |
| 22 | **Le dRAMe de la pénurie** | DO IT Montpellier | Éco-conception | Optimiser drastiquement la consommation de mémoire vive (RAM) et la légèreté des scripts côté client (Vanilla JS, pas de fuites mémoire). | 🟢 Très haute |
| 23 | **Le pingouin prend la page !** | Kernel Panic Systems | HTML, CSS, JS, Game Design | Développer un mini-jeu web (arcade/plateforme en Canvas JS) mettant en scène un pingouin dans votre page. | 🟢 Très haute |
| 24 | **Litha Coffee Loading** | Litha Espresso Chartres | UX/UI, animation web | Créer une animation de chargement créative autour du café en CSS/SVG qui ne dégrade pas les performances du site. | 🟢 Très haute |
| 25 | **Making-of automatisé** | CAPCOD | IA | Générer automatiquement (à l'aide de vos IA externes) les coulisses, l'historique ou le journal de bord de création du projet. | 🟢 Très haute |
| 26 | **Pitch** | SI4P | Communication | Réaliser une présentation courte, percutante et structurée de votre projet et de sa valeur ajoutée. | 🟢 Très haute |
| 27 | **Prends tes ailes !** | Red Bull | Optimisation mémoire | Maximiser la rapidité d'exécution et minimiser l'empreinte mémoire de l'application web. | 🟢 Très haute |
| 28 | **Programmez en langage D, c'est la vie !** | SMAO#LAB | Langage | Développer tout ou partie du backend/algorithme en langage D. | 🔴 Impossible *(pas de compilateur D sur hébergement mutualisé)* |
| 29 | **Re-bienvenue au PHP** | UFA Schuman Dugny | Conception / développement | Construire le backend de l'application en PHP moderne et propre (architecture structurée, sécurité, typage). | 🟢 Très haute |
| 30 | **TELEVORA – 30 secondes pour convaincre !** | Televora | Multimédia, 3D, storytelling | Produire une vidéo teaser ultra-rythmée de 30 secondes (motion/storytelling) présentant le concept. | 🟢 Très haute |
| 31 | **To IA or not to BE** | Deliwrapp & Co | IA chatbot | Intégrer un chatbot conversationnel pertinent et utile au cœur de l'expérience utilisateur. | 🟡 Moyenne *(possible sans API via arbre de décision/recherche locale)* |
| 32 | **Un café, deux sucres, trois erreurs dans les logs.** | Campus la Futaie | Exploitation | Mettre en place une gestion propre des journaux (logs applicatifs en PHP), détection d'anomalies et tableau de monitoring. | 🟡 Moyenne |
| 33 | **Vous connaissez la loi de Moore ? découvrez EROOM !!** | Numérique Essentiel | Éco-conception | Lutter contre l'obsolescence logicielle en concevant un site ultra-léger capable de tourner sur de vieilles machines et navigateurs. | 🟢 Très haute |

---

## 2. Sélection retenue (Sujet 2026 : Musée des réussites de l'Humanité 2006–2046)

Les **5 défis choisis** (sélection définitive) s'intègrent directement dans le scénario du sujet sans coût d'API ni installation locale :

1. **Re-bienvenue au PHP** *(UFA Schuman Dugny)* — Tout le site développé **uniquement en PHP** : zéro JavaScript, zéro framework, zéro autre langage. Architecture propre, typage strict, sécurité.
2. **Casse-site** *(Capgemini)* — Revisité en **casse-briques « Casse-mémoire 2046 »** : les briques sont des souvenirs/artefacts du musée que la balle détruit. 100 % PHP (état du jeu en session, rendu HTML/CSS, aucun JS).
3. **Défi Getlink Eurotunnel** *(Getlink – Eurotunnel)* — Mode **« Traversée sous la Manche »** : remous (l'écran tremble), passage dans le tunnel (mode sombre), contrôle britannique (interface en anglais), retour côté français (français), pause en famille (quiz bilingue FR/EN hors connexion).
4. **Développez façon TPS** *(Toyota Motor Manufacturing)* — Usine logicielle : repo GitHub public, workflow SonarCloud (3 lignes, template fourni), branche `main` protégée (Quality Gate), secret `SONAR_TOKEN`, **≥ 20 commits** sur la nuit, tests PHPUnit avec rapport de couverture.
5. **Prends tes ailes !** *(Red Bull)* — **≤ 300 Mo de mémoire** lors de la visite du site : PHP allégé (`memory_limit` bas, opcache, streaming des données), assets 100 % auto-hébergés et minifiés, aucun CDN.

Les spécifications détaillées de chaque défi (éléments attendus, critères d'évaluation, intégration concrète) sont dans `README.md`, section « Spécifications détaillées par défi ». Ce README sert de **guidage pour l'IA** et l'équipe pendant la nuit.

---

## 3. Checklist avant validation sur le portail

- [ ] Ouvrir la page détaillée de chacun des 5 défis retenus sur `nuitdelinfo.com/defis` pour vérifier les éventuels prérequis obligatoires (ex. URL spécifique, badge, dépôt Git public, vidéo).
- [ ] Inscrire officiellement l'équipe aux 5 défis sur le tableau de bord avant l'heure limite.
- [ ] Vérifier que le site déployé sur l'hébergement web répond sans erreur PHP ni dépendance manquante.