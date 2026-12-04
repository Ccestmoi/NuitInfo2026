# Démo — Musée des réussites de l'Humanité 2006–2046

Script des présentations au jury, et liste de contrôle avant de passer. Site en ligne : https://nuit-info.gwenole.ch/

## Capgemini — Casse-mémoire 2046 (5 minutes)

**Ouvrir avant de commencer** : https://nuit-info.gwenole.ch/?page=casse (sur ordinateur, et un téléphone à portée de main).

1. **L'idée (30 s)** : « Le sujet, c'est un musée dont les souvenirs du futur s'effacent. Nous avons donc fait casser… la mémoire : chaque brique est une salle du musée, de 2007 à 2046. »
2. **La contrainte qui a tout changé (45 s)** : « Nous avons aussi choisi le défi PHP : zéro JavaScript. Une balle ne peut pas bouger en continu sans script. Nous avons transformé le casse-briques en **jeu d'anticipation au tour par tour**. »
3. **Jouer un tour (1 min 30)** : placer la raquette (cliquer une colonne), lancer à gauche. Montrer :
   - le trajet **calculé en PHP** puis **animé en CSS** ;
   - les briques qui se brisent au bon moment et le message « 💥 Souvenir effacé : … » ;
   - la balle qui s'arrête à mi-hauteur : on choisit sa colonne (3 au maximum), en anticipant les rebonds sur les murs. Les lignes du terrain aident à compter.
4. **Pour tous les publics (45 s)** : ⚙️ Réglages → Mode enfant : raquette plus large et marqueur du point de chute. Montrer ensuite le téléphone : tout le jeu tient sur un écran.
5. **Les coulisses (1 min)** : une brique 💎 rend une vie ; l'**« aimant »** anti-boucle (nos tests automatiques ont trouvé une partie qui tournait à l'infini) ; F5 ne rejoue pas le tour ; **26 tests**, dont un joueur automatique qui joue des parties complètes.
6. **Conclusion (30 s)** : « Un jeu de réflexes devenu un jeu de réflexion, accessible aux enfants, sans une ligne de JavaScript. »

**Si une question porte sur le code** : `src/casse.php` (logique), `templates/casse.php` (affichage), `tests/CasseTest.php`.

## Getlink Eurotunnel — Mission sous la Manche

**Ouvrir** : https://nuit-info.gwenole.ch/?page=accueil

1. **Démarrer la traversée** (bouton de l'en-tête). Le musée reste entièrement utilisable pendant tout le trajet.
2. **Les 5 événements**, que l'on peut appeler directement pour la démo :
   - [remous](https://nuit-info.gwenole.ch/?page=accueil&traversee=remous) : l'écran tremble ;
   - [tunnel](https://nuit-info.gwenole.ch/?page=accueil&traversee=tunnel) : mode sombre et scène du train qui plonge sous la Manche ;
   - [contrôle britannique](https://nuit-info.gwenole.ch/?page=accueil&traversee=controle) : toute l'interface passe en anglais, contenus et audioguide compris ;
   - [retour côté français](https://nuit-info.gwenole.ch/?page=accueil&traversee=retour) : retour en français ;
   - [pause en famille](https://nuit-info.gwenole.ch/?page=accueil&traversee=pause) : le Défi Famille, 3 questions, jouable hors connexion.
3. **Connexion faible** : [mode « signal tunnel »](https://nuit-info.gwenole.ch/?page=accueil&degrade=faible), qui retire les éléments lourds (décor animé, audio).
4. **Accessibilité** : fermer la fenêtre au clavier, sans souris : Tab jusqu’à « Fermer » (le cadre de focus apparaît sur la croix ✕), puis Espace.
5. [Terminer la traversée](https://nuit-info.gwenole.ch/?page=accueil&traversee=reset) avant la démo suivante.

## Re-bienvenue au PHP

- **Le point fort** : tout le site, le jeu, la traversée et le quiz fonctionnent **sans JavaScript**. Désactiver JavaScript dans le navigateur devant le jury : rien ne change.
- **Des tests le garantissent** : aucun fichier `.js`, aucune balise `<script>`, aucun Service Worker (`tests/TraverseeTest.php`).
- **Architecture** : un seul point d'entrée (`index.php`, routage en liste blanche), `declare(strict_types=1)` partout, sorties échappées, CSRF sur les formulaires, sessions sécurisées.

## Toyota et Red Bull (si le jury demande)

- **Toyota** : montrer [le classement](https://haingue.github.io/nuitdelinfo2026/), puis une pull request sur GitHub avec ses vérifications (validation, tests, garde-fou de couverture, SonarCloud). L'argument : **le garde-fou de couverture**, notre poka-yoke, et la couverture passée de 0 à plus de 79 % pendant la nuit.
- **Red Bull** : moins de 1 Mo de mémoire PHP par page, et environ 2 requêtes par page. Les mesures sont dans le README, section « Prends tes ailes ! ».

## Liste de contrôle avant de passer

- [ ] Le site répond : accueil, musée, une salle, Casse-mémoire, quiz.
- [ ] Une **nouvelle partie** de Casse-mémoire est lancée (bouton « Nouvelle partie »).
- [ ] La traversée est **terminée** (pas d'écran qui tremble au mauvais moment).
- [ ] Réglages remis à zéro : adulte, français, contraste normal.
- [ ] Le son de l'ordinateur est allumé (pour l'audioguide).
- [ ] Un téléphone chargé, avec le site ouvert.
- [ ] Le dernier commit sur `main` est vert (onglet *Actions*).

## Questions probables du jury, et nos réponses

- **« Pourquoi un casse-briques au tour par tour ? »** Parce que nous avons aussi relevé le défi PHP : sans JavaScript, la balle ne peut pas bouger en continu. Plutôt que de tricher avec un rafraîchissement automatique (des centaines de requêtes par partie), nous avons fait un jeu d'anticipation : une requête par coup.
- **« Comment la balle est-elle animée sans JavaScript ? »** PHP calcule tout le trajet et génère une animation CSS `@keyframes` à partir des cases parcourues ; chaque brique se brise avec un délai calculé pour tomber au bon moment.
- **« Et si la partie tourne en rond ? »** Nos tests automatiques ont trouvé ce cas : une balle en diagonale peut boucler sans toucher les dernières briques. Après 2 tours sans casse, les souvenirs restants « attirent » la balle (PHP teste les 4 rebonds possibles et garde celui qui casse une brique).
- **« Comment le site marche-t-il hors connexion ? »** Tout est auto-hébergé, sans ressource externe, et les pages sont très légères. Le mode « signal tunnel » retire en plus les éléments lourds. Il n'y a pas de Service Worker, car ce serait du JavaScript.
- **« Comment avez-vous testé ? »** Plus de 120 tests PHPUnit, dont un qui exécute le vrai `index.php` et un qui affiche chaque page dans le vrai layout. La CI les lance sur chaque pull request, avec SonarCloud et un garde-fou sur le rapport de couverture.
- **« Qu'est-ce qui rend le site accessible ? »** Les modes enfant et adulte, l'audioguide (le texte affiché sert de transcription), le contraste élevé, le texte agrandi, le mouvement réduit, et la navigation au clavier avec un lien d'évitement.

## Plan B si le réseau ou le site tombe pendant la démo

1. **Basculer sur le partage de connexion du téléphone** : le site est très léger, une connexion 4G suffit largement.
2. **Lancer le site en local** depuis le dépôt : `php -S localhost:8000`, puis ouvrir http://localhost:8000. Attention : en `http://`, le cookie de session sécurisé n'est pas conservé ; les pages s'affichent, mais une partie de Casse-mémoire repart de zéro à chaque coup. Prévoir de le montrer plutôt avec des captures d'écran.
3. **Captures d'écran prêtes à l'avance** : préparez-en une par écran clé (salle en mode enfant, partie de Casse-mémoire en cours, carte « contrôle britannique », jeu en famille) dans un dossier sur l'ordinateur de démo.
4. **Montrer le code et les tests** : le README (sections des défis), `docs/demo.md`, l'onglet *Actions* de GitHub (les vérifications vertes) et le classement Toyota restent accessibles même si le site ne l'est pas.
