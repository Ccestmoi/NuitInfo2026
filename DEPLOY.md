# Déploiement automatique vers Infomaniak (FTP)

Schéma : `git push` sur `main` → GitHub Actions → job **validate** (lint PHP + contrôles) → si OK, job **deploy** qui envoie les fichiers par **FTP/FTPS** vers l'hébergement Infomaniak. Aucune action manuelle.

```
push / PR ──> validate ──OK──> deploy FTP ──> site en ligne
                │
                └── échec ──> aucun déploiement, le push est marqué en rouge
```

## 1. Secrets à créer sur GitHub (une seule fois)

Dans le dépôt GitHub : **Settings → Secrets and variables → Actions → New repository secret**, créer :

| Secret | Exemple de valeur | Où trouver ça chez Infomaniak |
| :--- | :--- | :--- |
| `FTP_SERVER` | `abcd.infomaniak.com` | Manager → Hébergement web → votre hébergement → **FTP / SSH** (champ « serveur FTP ») |
| `FTP_USERNAME` | `abcd_user1` | Idem : créer un **compte FTP dédié** (login généré au moment de la création) |
| `FTP_PASSWORD` | `********` | Idem : mot de passe du compte FTP (à définir à la création) |
| `FTP_PORT` | `21` | Idem (21 = FTP/FTPS standard) |
| `FTP_DIR` | `/web/` | Dossier racine web du site vu par FTP — en général `/web/` pour le site principal (slash final obligatoire) |

> Ne jamais mettre ces identifiants dans un fichier du dépôt : ils sont exclus du déploiement et interdits au commit (contrôle dans `scripts/validate.sh` + `.gitignore`).

## 2. Protocole utilisé

Le workflow (`.github/workflows/ci-cd.yml`) utilise `protocol: ftps` : FTPS explicite sur le port 21, ce qu'Infomaniak recommande. Si votre compte FTP refuse TLS, passez simplement `protocol: ftp` dans le workflow.

## 3. Ce qui est envoyé (et ce qui est exclu)

Tout le dépôt est envoyé, **sauf** : `.git/`, `.github/`, `scripts/`, les `*.md`, le PDF du sujet, `.gitignore`, `node_modules/`, `vendor/`, les logs et fichiers `.env*`.

Le déploiement **n'écrase pas tout le dossier distant** (`dangerous-clean-slate` désactivé) : il met à jour/ajoute les fichiers modifiés. Pour vider le dossier distant avant un envoi, activer temporairement `dangerous-clean-slate: true`.

## 4. Test à blanc avant le vrai déploiement

Dans `.github/workflows/ci-cd.yml`, ajouter temporairement `dry-run: true` sous le `with:` de l'action FTP : le run affichera ce qui serait envoyé sans rien toucher. Retirer ensuite.

## 5. Quand ça se déclenche

- `push` sur `main` (ou `master`) → validation **puis** déploiement FTP.
- Pull request vers `main` → validation seule, aucun déploiement.
- Si la validation échoue (erreur de syntaxe PHP, secret committé…) → le déploiement est **annulé** et le commit apparaît en rouge dans l'onglet Actions.

## 6. Lancer la validation en local (optionnel)

```bash
bash scripts/validate.sh
```

Nécessite PHP pour le lint (`php -l`) ; sans PHP en local, le lint est sauté ici mais reste actif dans la CI.
