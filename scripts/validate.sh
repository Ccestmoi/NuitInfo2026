#!/usr/bin/env bash
# ============================================================
# validate.sh — Contrôles de validation du projet (CI + local)
#
# Le même script est lancé :
#   - par le workflow GitHub Actions (.github/workflows/ci-cd.yml)
#     à chaque push, AVANT tout déploiement FTP ;
#   - en local avec : bash scripts/validate.sh
#
# Contrôles effectués :
#   1. Lint syntaxique de tous les fichiers PHP (php -l)
#   2. Aucun fichier sensible / secret committé dans git
#   3. Point d'entrée du site présent (index.php ou index.html)
#   4. composer.json valide (si présent)
# ============================================================
set -euo pipefail

cd "$(dirname "$0")/.."

fail=0

echo "==> 1. Lint PHP (php -l sur chaque fichier .php)"
if command -v php >/dev/null 2>&1; then
  php_files=$(find . -type f -name '*.php' \
    -not -path './.git/*' \
    -not -path './vendor/*' \
    -not -path './node_modules/*' | sort)
  if [[ -z "$php_files" ]]; then
    echo "   Aucun fichier PHP pour l'instant : rien à linter."
  else
    count=0
    while IFS= read -r f; do
      count=$((count + 1))
      if ! php -l "$f" >/dev/null 2>&1; then
        echo "   ERREUR de syntaxe dans $f :"
        php -l "$f" || true
        fail=1
      fi
    done <<< "$php_files"
    echo "   $count fichier(s) PHP vérifié(s)."
  fi
else
  echo "   PHP absent en local : lint sauté ici, il est fait dans la CI (GitHub Actions)."
fi

echo "==> 2. Aucun secret / fichier sensible committé"
if command -v git >/dev/null 2>&1 && git rev-parse --is-inside-work-tree >/dev/null 2>&1; then
  bad=$(git ls-files | grep -E \
    -e '(^|/)\.env([^/]*)?$' \
    -e '\.(pem|key|crt|p12|sql|sqlite3?|db)$' \
    -e '(^|/)(secrets|config\.local|credentials[^/]*)\.php$' || true)
  if [[ -n "$bad" ]]; then
    echo "   ERREUR : fichier(s) sensible(s) présent(s) dans git :"
    echo "$bad" | sed 's/^/     - /'
    echo "   (voir .gitignore — ne jamais committer ces fichiers)"
    fail=1
  else
    echo "   OK."
  fi
else
  echo "   git indisponible : contrôle sauté."
fi

echo "==> 3. Point d'entrée du site"
if [[ -f index.php ]] || [[ -f index.html ]]; then
  echo "   OK : index.php/index.html présent à la racine."
else
  echo "   AVERTISSEMENT : pas encore d'index.php/index.html à la racine"
  echo "   (normal tant que le site n'est pas commencé ; à retirer plus tard si besoin)."
fi

echo "==> 4. composer.json (si présent)"
if [[ -f composer.json ]]; then
  if command -v composer >/dev/null 2>&1; then
    composer validate --strict --no-check-publish || fail=1
  else
    echo "   composer absent en local : contrôle sauté, fait en CI si besoin."
  fi
else
  echo "   Pas de composer.json : rien à valider."
fi

echo ""
echo "==> 5. Tests PHPUnit (si vendor/bin/phpunit installé en local)"
if [[ -x vendor/bin/phpunit ]]; then
  php_modules="$(php -m)"
  if grep -qiE '^(xdebug|pcov)$' <<< "$php_modules"; then
    vendor/bin/phpunit --coverage-clover=coverage.xml || fail=1
  else
    echo "   Aucun driver de couverture (xdebug/pcov) en local : tests lancés sans rapport de couverture."
    vendor/bin/phpunit --no-coverage || fail=1
  fi
else
  echo "   vendor/bin/phpunit absent (composer install en dev) : tests sautés ici, ils tournent dans la CI."
fi

echo ""
if [[ "$fail" -ne 0 ]]; then
  echo "ECHEC : la validation a échoué -> le déploiement FTP est annulé."
  exit 1
fi
echo "OK : toutes les validations passent."