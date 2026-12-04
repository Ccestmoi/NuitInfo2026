#!/usr/bin/env bash
# ============================================================
# coverage.sh — Génère le rapport de couverture Clover
# (coverage-artifacts/php/coverage.xml) avec des chemins RELATIFS
# (attendus par SonarCloud : sonar.php.coverage.reportPaths).
#
# Emplacement coverage-artifacts/php/coverage.xml :
#   - le workflow du défi Toyota (appeler-tps-challenge.yml, non
#     modifiable) exclut coverage-artifacts/** de l'indexation des
#     sources tout en lisant sonar-project.properties ;
#   - comme la Quality Factory Toyota ne lance pas PHPUnit, ce
#     rapport versionné fournit la couverture PHP à SonarCloud.
#
# Usage local (driver de couverture requis : pcov ou xdebug) :
#   PHP_BIN=/opt/homebrew/opt/php@8.4/bin/php bash scripts/coverage.sh
# ============================================================
set -euo pipefail

cd "$(dirname "$0")/.."

PHP_BIN="${PHP_BIN:-php}"

modules="$("$PHP_BIN" -m)"
if ! grep -qiE '^(xdebug|pcov)$' <<< "$modules"; then
  echo "ERREUR : aucun driver de couverture (pcov/xdebug) pour $PHP_BIN." >&2
  echo "  Installez pcov (pecl install pcov) ou lancez avec un PHP qui l'a." >&2
  exit 1
fi

mkdir -p coverage-artifacts/php

if grep -qi '^pcov$' <<< "$modules"; then
  "$PHP_BIN" -d pcov.enabled=1 -d pcov.directory=. vendor/bin/phpunit --coverage-clover=coverage-artifacts/php/coverage.xml
else
  "$PHP_BIN" vendor/bin/phpunit --coverage-clover=coverage-artifacts/php/coverage.xml
fi

# PCOV/Xdebug émettent des chemins absolus : on les rend relatifs à la
# racine du dépôt pour que SonarCloud les mappe sur les fichiers scannés
# (sonar.sources=.) quel que soit le chemin du runner CI.
sed -i.bak "s|$(pwd)/||g" coverage-artifacts/php/coverage.xml
rm -f coverage-artifacts/php/coverage.xml.bak

echo "coverage-artifacts/php/coverage.xml généré ($(wc -c < coverage-artifacts/php/coverage.xml) octets, chemins relatifs)."
